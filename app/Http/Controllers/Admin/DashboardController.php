<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendee;
use App\Models\Attendance;
use App\Models\Event;
use App\Models\HeroBanner;
use App\Models\LotteryWinner;
use App\Models\News;
use App\Models\Sale;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $eventDates = config('event.dates');
        $categoriesConfig = config('event.categories');
        $categories = array_keys($categoriesConfig);

        // 1. Tentukan hari yang dipilih dari URL, default 'all'
        $selectedDay = in_array((int) $request->input('day'), array_keys($eventDates)) ? (int) $request->input('day') : 'all';
        $selectedDateFilter = ($selectedDay !== 'all') ? Carbon::parse($eventDates[$selectedDay]) : null;

        // --- Statistik Utama (Dinamis berdasarkan hari yang dipilih) ---
        $totalAttendees = Attendee::count();
        $newAttendeesToday = Attendee::whereDate('created_at', Carbon::today('Asia/Jakarta'))->count();

        // Total Kehadiran
        $totalAttendanceQuery = Attendance::query();
        if ($selectedDateFilter) {
            $totalAttendanceQuery->whereDate('created_at', $selectedDateFilter);
        }
        $totalAttendance = $totalAttendanceQuery->count();

        // Total Penjualan & Transaksi
        $totalSalesQuery = Sale::query();
        if ($selectedDateFilter) {
            $totalSalesQuery->whereDate('sale_date', $selectedDateFilter);
        }
        $totalSales = (float) $totalSalesQuery->sum('amount');
        $totalTransactions = (clone $totalSalesQuery)->count();
        $avgTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;

        // Target Penjualan & Pencapaian
        $targetDay1 = (float) Tenant::sum('target_day_1');
        $targetDay2 = (float) Tenant::sum('target_day_2');
        $targetDay3 = (float) Tenant::sum('target_day_3');
        $dailyTargets = [
            1 => $targetDay1,
            2 => $targetDay2,
            3 => $targetDay3,
        ];
        $totalTargetSales = $selectedDay === 'all'
            ? ($targetDay1 + $targetDay2 + $targetDay3)
            : ($dailyTargets[$selectedDay] ?? 0);
        $targetAchievementRate = $totalTargetSales > 0 ? ($totalSales / $totalTargetSales) * 100 : 0;

        // Total Tenan & Tenan Aktif Penjualan
        $totalTenants = Tenant::count();
        $activeTenantsCount = (clone $totalSalesQuery)->distinct('tenant_id')->count('tenant_id');

        // Tingkat Kehadiran
        $attendanceRate = $totalAttendees > 0 ? min(100, ($totalAttendance / $totalAttendees) * 100) : 0;

        // Ringkasan Modul Lain
        $totalEvents = Event::count();
        $totalNews = News::count();
        $activeBanners = HeroBanner::where('is_active', true)->count();
        $claimedWinners = LotteryWinner::where('is_claimed', true)->count();

        // --- Kehadiran Harian & Penjualan Harian (Semua hari event) ---
        $dailyAttendance = collect();
        $dailySales = collect();
        $dailyChartLabels = [];
        $dailyChartSales = [];
        $dailyChartTargets = [];
        $dailyChartAttendance = [];

        foreach ($eventDates as $dayNum => $dateString) {
            $date = Carbon::parse($dateString);
            $attCount = Attendance::whereDate('created_at', $date)->count();
            $saleSum = (float) Sale::whereDate('sale_date', $date)->sum('amount');

            $label = 'Hari ' . $dayNum;
            $dailyAttendance->put($label, $attCount);
            $dailySales->put($label, $saleSum);

            $dailyChartLabels[] = $label . ' (' . $date->translatedFormat('d M') . ')';
            $dailyChartSales[] = $saleSum;
            $dailyChartTargets[] = $dailyTargets[$dayNum] ?? 0;
            $dailyChartAttendance[] = $attCount;
        }

        // --- Komposisi Omzet per Kategori ---
        $categorySalesData = [];
        foreach ($categories as $category) {
            $catQuery = Sale::join('tenants', 'sales.tenant_id', '=', 'tenants.id')
                ->where('tenants.category', $category);
            if ($selectedDateFilter) {
                $catQuery->whereDate('sales.sale_date', $selectedDateFilter);
            }
            $sum = (float) $catQuery->sum('sales.amount');
            $tenantCount = Tenant::where('category', $category)->count();
            $categorySalesData[] = [
                'key' => $category,
                'label' => $categoriesConfig[$category] ?? ucfirst(str_replace('_', ' ', $category)),
                'sales' => $sum,
                'tenants' => $tenantCount,
                'percentage' => $totalSales > 0 ? round(($sum / $totalSales) * 100, 1) : 0,
            ];
        }

        // --- Demografi Peserta: Top 5 Kabupaten/Kota ---
        $topRegencies = Attendee::select('regency', DB::raw('COUNT(*) as total'))
            ->whereNotNull('regency')
            ->where('regency', '!=', '')
            ->groupBy('regency')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        // --- Tenan Terlaris per Kategori (Dinamis berdasarkan hari yang dipilih) ---
        $topTenants = [];
        foreach ($categories as $category) {
            $tenantsQuery = Tenant::where('category', $category);

            if ($selectedDateFilter) {
                $tenantsQuery->withSum(['sales as total_sales' => function ($query) use ($selectedDateFilter) {
                    $query->whereDate('sale_date', $selectedDateFilter);
                }], 'amount');
            } else {
                $tenantsQuery->withSum('sales as total_sales', 'amount');
            }

            $topTenants[$category] = $tenantsQuery->orderByDesc('total_sales')->take(5)->get();
        }

        // --- Transaksi Terbaru & Peserta Terbaru ---
        $recentSalesQuery = Sale::with('tenant')->latest('created_at');
        if ($selectedDateFilter) {
            $recentSalesQuery->whereDate('sale_date', $selectedDateFilter);
        }
        $recentSales = $recentSalesQuery->take(5)->get();
        $recentAttendees = Attendee::latest('created_at')->take(5)->get();

        // --- Event Hari Ini (Fallback ke Hari 1 jika di luar tanggal event) ---
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $eventDayNow = array_search($today, $eventDates);
        $displayEventDay = $eventDayNow ?: ($selectedDay !== 'all' ? $selectedDay : 1);
        $todaysEvents = Event::where('day', $displayEventDay)->orderBy('start_time')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalAttendees',
            'newAttendeesToday',
            'totalAttendance',
            'totalSales',
            'totalTransactions',
            'avgTransaction',
            'totalTargetSales',
            'targetAchievementRate',
            'totalTenants',
            'activeTenantsCount',
            'attendanceRate',
            'totalEvents',
            'totalNews',
            'activeBanners',
            'claimedWinners',
            'dailyAttendance',
            'dailySales',
            'dailyChartLabels',
            'dailyChartSales',
            'dailyChartTargets',
            'dailyChartAttendance',
            'categorySalesData',
            'topRegencies',
            'topTenants',
            'recentSales',
            'recentAttendees',
            'todaysEvents',
            'eventDayNow',
            'displayEventDay',
            'selectedDay',
            'eventDates',
            'categoriesConfig'
        ));
    }
}
