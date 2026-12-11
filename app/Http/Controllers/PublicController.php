<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendee;
use App\Models\Attendance;
use App\Models\Sale;
use App\Models\Event;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\LotteryWinner;
use App\Models\News;
use App\Models\HeroBanner;

class PublicController extends Controller
{
    public function home()
    {
        // --- Statistik Utama ---
        $totalAttendees = Attendee::count();
        $totalAttendance = Attendance::count();
        $totalSales = Sale::sum('amount');


        $events = Event::orderBy('start_time')->get();
        $eventsByDay = $events->groupBy('day')->map(function ($dayEvents) {
            return $dayEvents->map(function ($event) {

                $event->formatted_time = Carbon::parse($event->start_time)->format('H:i') . ' - ' . Carbon::parse($event->end_time)->format('H:i');
                return $event;
            });
        });


        // --- Tenan Terlaris per Kategori ---
        $topTenants = [];
        $categories = array_keys(config('event.categories'));
        foreach ($categories as $category) {
            $topTenants[$category] = Tenant::where('category', $category)
                ->join('sales', 'tenants.id', '=', 'sales.tenant_id')
                ->select('tenants.tenant_name', DB::raw('SUM(sales.amount) as total_sales'))
                ->groupBy('tenants.id', 'tenants.tenant_name')
                ->orderBy('total_sales', 'desc')
                ->take(3)
                ->get();
        }

        // --- Ambil berita terbaru untuk homepage ---
        $news = News::latest()->get();
        $heroBanners = HeroBanner::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('public.home', [
            'totalAttendees' => $totalAttendees,
            'totalAttendance' => $totalAttendance,
            'totalSales' => $totalSales,
            'eventsByDay' => $eventsByDay, // Mengirim semua event yang sudah dikelompokkan
            'topTenants' => $topTenants,
            'news' => $news,
            'heroBanners' => $heroBanners,
        ]);

    }

    public function lottery(Request $request)
    {
        // Tentukan waktu pengundian dari config
        $drawTime = Carbon::parse(config('event.lottery_draw_time'), 'Asia/Jakarta');
        $now = Carbon::now('Asia/Jakarta');

        // Jika waktu sekarang belum mencapai waktu pengundian
        if ($now->isBefore($drawTime)) {
            return view('public.lottery', [
                'isDrawTime' => false,
                'drawTime' => $drawTime,
            ]);
        }

        // Jika sudah waktu pengundian, ambil pemenang yang sudah diklaim beserta relasi attendee & prize
        $winners = LotteryWinner::with(['attendee', 'prize'])
            ->where('is_claimed', true)
            ->latest('drawn_at')
            ->get();

        $searchResult = null;
        $pinError = null;
        $matchedWinner = null;
        $searchedToken = trim((string) $request->input('token', ''));
        $pin = (string) $request->input('pin', '');

        if ($searchedToken !== '') {
            if ($pin === '') {
                $pinError = 'PIN / Password pendaftaran wajib diisi untuk mengecek status undian.';
            } else {
                $attendee = Attendee::where('token', $searchedToken)->first();

                if (!$attendee) {
                    $pinError = 'Nomor token tidak ditemukan. Pastikan token yang Anda masukkan benar.';
                } elseif (empty($attendee->ticket_pin) || !Hash::check($pin, $attendee->ticket_pin)) {
                    $pinError = 'PIN / Password tidak cocok dengan nomor token tersebut.';
                } else {
                    $matchedWinner = $winners->firstWhere('attendee_id', $attendee->id);
                    $searchResult = $matchedWinner ? 'win' : 'lose';
                }
            }
        }

        return view('public.lottery', [
            'isDrawTime' => true,
            'drawTime' => $drawTime,
            'winners' => $winners,
            'searchResult' => $searchResult,
            'searchedToken' => $searchedToken,
            'pinError' => $pinError,
            'matchedWinner' => $matchedWinner,
        ]);
    }
}
