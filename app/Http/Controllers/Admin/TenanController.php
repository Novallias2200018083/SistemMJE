<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class TenanController extends Controller
{
    private function getTenantCategories(): array
    {
        return array_keys(config('event.categories'));
    }
    
    // Metode helper untuk mendapatkan tanggal event
    private function getEventDates(): array
    {
        return config('event.dates');
    }

    public function index(Request $request)
    {
        $categoriesConfig = config('event.categories');
        $totalTenants = Tenant::count();
        $totalSales = (float) Sale::sum('amount');
        $totalTargetSales = (float) Tenant::sum(DB::raw('COALESCE(target_day_1,0) + COALESCE(target_day_2,0) + COALESCE(target_day_3,0)'));
        $activeTenantsCount = Sale::distinct('tenant_id')->count('tenant_id');

        $categories = Tenant::query()->whereNotNull('category')->distinct()->pluck('category');
        $categoryDistribution = Tenant::query()->whereNotNull('category')->pluck('category')->countBy();

        $categorySales = Sale::join('tenants', 'sales.tenant_id', '=', 'tenants.id')
            ->select('tenants.category', DB::raw('SUM(sales.amount) as total_sales'))
            ->groupBy('tenants.category')
            ->pluck('total_sales', 'tenants.category');

        $tenansQuery = Tenant::query()
            ->with('user')
            ->withSum('sales', 'amount')
            ->withCount('sales')
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->where('tenant_name', 'like', "%{$search}%")
                        ->orWhere('phone_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->orderByDesc('sales_sum_amount');

        $tenans = $tenansQuery->paginate(10)->withQueryString();

        return view('admin.tenan.index', compact(
            'tenans',
            'totalTenants',
            'totalSales',
            'totalTargetSales',
            'activeTenantsCount',
            'categories',
            'categoriesConfig',
            'categoryDistribution',
            'categorySales'
        ));
    }

    public function create()
    {
        $categories = $this->getTenantCategories();
        return view('admin.tenan.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $categories = $this->getTenantCategories();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tenant_name' => 'required|string|max:255|unique:tenants,tenant_name',
            'category' => ['required', 'string', Rule::in($categories)],
            'phone_number' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'target_day_1' => 'nullable|integer|min:0',
            'target_day_2' => 'nullable|integer|min:0',
            'target_day_3' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'tenant',
            ]);
            Role::firstOrCreate(['name' => 'tenant', 'guard_name' => 'web']);
            $user->assignRole('tenant');

            $user->tenant()->create([
                'tenant_name' => $validated['tenant_name'],
                'category' => $validated['category'],
                'phone_number' => $validated['phone_number'],
                'target_day_1' => $validated['target_day_1'] ?? 0,
                'target_day_2' => $validated['target_day_2'] ?? 0,
                'target_day_3' => $validated['target_day_3'] ?? 0,
            ]);
        });

        return redirect()->route('admin.tenan.index')->with('success', 'Akun Tenan baru berhasil dibuat!');
    }

    /**
     * Display the specified tenant's details and statistics.
     */
    public function show(Tenant $tenan, Request $request)
    {
        $tenan->load('user');

        $eventDates = $this->getEventDates();
        $eventStartDate = Carbon::parse(reset($eventDates))->startOfDay();
        $eventEndDate = Carbon::parse(end($eventDates))->endOfDay();
        $totalEventDays = count($eventDates);

        // 1. Logika untuk Pencarian, Filter, dan Sortir pada Riwayat Transaksi
        $query = $tenan->sales()
            ->with('details')
            ->whereBetween('sale_date', [$eventStartDate, $eventEndDate]);

        // Filter berdasarkan hari (validasi agar hanya 1, 2, 3 atau 'all')
        $selectedDay = $request->input('day', 'all');
        if ($selectedDay !== 'all' && isset($eventDates[(int) $selectedDay])) {
            $selectedDay = (int) $selectedDay;
            $query->whereDate('sale_date', $eventDates[$selectedDay]);
        } else {
            $selectedDay = 'all';
        }

        // Pencarian berdasarkan nama produk
        if ($request->filled('search')) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('product_name', 'like', '%' . $request->search . '%');
            });
        }

        // Sortir
        $sort = $request->input('sort', 'newest');
        switch ($sort) {
            case 'oldest':
                $query->oldest('sale_date')->oldest('id');
                break;
            case 'highest_amount':
                $query->orderByDesc('amount');
                break;
            case 'lowest_amount':
                $query->orderBy('amount');
                break;
            default: // newest
                $query->latest('sale_date')->latest('id');
                break;
        }

        // PERBAIKAN: Gunakan paginate() untuk daftar transaksi agar links() bisa bekerja
        $allSalesForListing = $query->paginate(10)->withQueryString();


        // 2. Logika untuk Statistik Dashboard (Tanpa Filter Riwayat Transaksi)
        $statsQuery = $tenan->sales()->whereBetween('sale_date', [$eventStartDate, $eventEndDate]);
        $totalSales = $statsQuery->sum('amount');
        $totalTransactions = $statsQuery->count();

        $dailyStats = $tenan->sales()
            ->whereBetween('sale_date', [$eventStartDate, $eventEndDate])
            ->selectRaw('DATE(sale_date) as date, SUM(amount) as total, COUNT(*) as transactions')
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $salesPerDay = collect($eventDates)->map(function ($date, $dayNumber) use ($tenan, $dailyStats) {
            $stat = $dailyStats->get($date);
            $dailyTarget = $tenan->{'target_day_' . $dayNumber} ?? 0;
            return [
                'day_number' => $dayNumber,
                'day_name' => Carbon::parse($date)->isoFormat('dddd'),
                'total' => $stat->total ?? 0,
                'target' => $dailyTarget,
                'transactions' => $stat->transactions ?? 0,
            ];
        });

        $totalTarget = $salesPerDay->sum('target');
        $bestDay = $salesPerDay->sortByDesc('total')->first() ?? ['day_number' => null];
        $averageSalesPerDay = $totalEventDays > 0 ? $totalSales / $totalEventDays : 0;
        
        $overallRankData = Sale::whereBetween('sale_date', [$eventStartDate, $eventEndDate])
                                ->groupBy('tenant_id')
                                ->selectRaw('tenant_id, SUM(amount) as total_sales')
                                ->orderByDesc('total_sales')
                                ->get();
        $overallPosition = $overallRankData->search(fn($item) => $item->tenant_id === $tenan->id);
        $overallRank = $overallPosition !== false ? $overallPosition + 1 : '-';
        $totalAllTenants = $overallRankData->count();

        $categoryRankData = Sale::join('tenants', 'sales.tenant_id', '=', 'tenants.id')
                                ->where('tenants.category', $tenan->category)
                                ->whereBetween('sale_date', [$eventStartDate, $eventEndDate])
                                ->groupBy('tenant_id')
                                ->selectRaw('tenant_id, SUM(amount) as total_sales')
                                ->orderByDesc('total_sales')
                                ->get();
        $categoryPosition = $categoryRankData->search(fn($item) => $item->tenant_id === $tenan->id);
        $categoryRank = $categoryPosition !== false ? $categoryPosition + 1 : '-';
        $totalInCategory = $categoryRankData->count();

        $targetAchievementPercentage = $totalTarget > 0 ? ($totalSales / $totalTarget) * 100 : 0;

        return view('admin.tenan.show', [
            'tenant' => $tenan,
            'totalSales' => $totalSales,
            'totalTransactions' => $totalTransactions,
            'salesPerDay' => $salesPerDay,
            'averageSalesPerDay' => $averageSalesPerDay,
            'bestDay' => $bestDay,
            'totalTarget' => $totalTarget,
            'targetAchievementPercentage' => number_format($targetAchievementPercentage, 1),
            'overallRank' => $overallRank,
            'totalAllTenants' => $totalAllTenants,
            'categoryRank' => $categoryRank,
            'totalInCategory' => $totalInCategory,
            'allSalesForListing' => $allSalesForListing,
            'selectedDay' => $selectedDay,
            'sort' => $sort,
            'search' => $request->input('search'),
        ]);
    }

    public function edit(Tenant $tenan)
    {
        $tenan->load('user');
        $categories = $this->getTenantCategories();
        return view('admin.tenan.edit', compact('tenan', 'categories'));
    }

    public function update(Request $request, Tenant $tenan)
    {
        $categories = $this->getTenantCategories();
        $user = $tenan->user;
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'tenant_name' => ['required', 'string', 'max:255', Rule::unique('tenants')->ignore($tenan->id)],
            'category' => ['required', 'string', Rule::in($categories)],
            'phone_number' => 'required|string|max:20',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'target_day_1' => 'nullable|integer|min:0',
            'target_day_2' => 'nullable|integer|min:0',
            'target_day_3' => 'nullable|integer|min:0',
        ]);

        DB::transaction(function () use ($validated, $tenan) {
            $tenan->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            if (!empty($validated['password'])) {
                $tenan->user->update(['password' => Hash::make($validated['password'])]);
            }

            $tenan->update([
                'tenant_name' => $validated['tenant_name'],
                'category' => $validated['category'],
                'phone_number' => $validated['phone_number'],
                'target_day_1' => $validated['target_day_1'] ?? 0,
                'target_day_2' => $validated['target_day_2'] ?? 0,
                'target_day_3' => $validated['target_day_3'] ?? 0,
            ]);
        });

        return redirect()->route('admin.tenan.index')->with('success', "Data tenan {$tenan->tenant_name} berhasil diperbarui!");
    }

    public function destroy(Tenant $tenan)
    {
        DB::transaction(function () use ($tenan) {
            $user = $tenan->user;

            $tenan->sales()->each(function ($sale) {
                if ($sale->image) {
                    Storage::disk('public')->delete($sale->image);
                }
                $sale->details()->delete();
                $sale->delete();
            });

            $tenan->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('admin.tenan.index')->with('success', 'Tenan berhasil dihapus beserta semua datanya.');
    }
}