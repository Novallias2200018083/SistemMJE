<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Attendee;
use App\Models\Prize;
use App\Models\Sale;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $eventDates = config('event.dates', [
            1 => '2025-09-12',
            2 => '2025-09-13',
            3 => '2025-09-14',
        ]);

        // 1. Seed Peserta Demo (15 peserta lintas wilayah, usia, & profesi)
        $attendeesData = [
            ['token' => 'MJE-0000101', 'name' => 'Ahmad Fauzi', 'regency' => 'Kota Yogyakarta', 'age' => 24, 'jobs' => 'Pelajar/Mahasiswa', 'phone' => '081210000101', 'days' => [1, 2, 3]],
            ['token' => 'MJE-0000102', 'name' => 'Siti Rahmawati', 'regency' => 'Kabupaten Sleman', 'age' => 31, 'jobs' => 'Guru/Dosen', 'phone' => '081210000102', 'days' => [1, 2]],
            ['token' => 'MJE-0000103', 'name' => 'Muhammad Rizky Pratama', 'regency' => 'Kabupaten Bantul', 'age' => 22, 'jobs' => 'Pelajar/Mahasiswa', 'phone' => '081210000103', 'days' => [1, 2, 3]],
            ['token' => 'MJE-0000104', 'name' => 'Nurul Hidayah', 'regency' => 'Kota Yogyakarta', 'age' => 38, 'jobs' => 'Wirausaha/Pengusaha/Pedagang', 'phone' => '081210000104', 'days' => [1, 3]],
            ['token' => 'MJE-0000105', 'name' => 'Budi Prasetyo', 'regency' => 'Kabupaten Sleman', 'age' => 42, 'jobs' => 'PNS/TNI/Polri', 'phone' => '081210000105', 'days' => [1, 2]],
            ['token' => 'MJE-0000106', 'name' => 'Dewi Kartika Sari', 'regency' => 'Kabupaten Kulon Progo', 'age' => 27, 'jobs' => 'Tenaga Medis', 'phone' => '081210000106', 'days' => [2, 3]],
            ['token' => 'MJE-0000107', 'name' => 'Hendra Wijaya', 'regency' => 'Kabupaten Gunungkidul', 'age' => 47, 'jobs' => 'Wirausaha/Pengusaha/Pedagang', 'phone' => '081210000107', 'days' => [1]],
            ['token' => 'MJE-0000108', 'name' => 'Aisyah Putri Lestari', 'regency' => 'Kota Yogyakarta', 'age' => 19, 'jobs' => 'Pelajar/Mahasiswa', 'phone' => '081210000108', 'days' => [1, 2, 3]],
            ['token' => 'MJE-0000109', 'name' => 'Fajar Nugroho', 'regency' => 'Kabupaten Sleman', 'age' => 29, 'jobs' => 'Karyawan Swasta/Profesional', 'phone' => '081210000109', 'days' => [2]],
            ['token' => 'MJE-0000110', 'name' => 'Ratna Kusumawati', 'regency' => 'Kabupaten Bantul', 'age' => 35, 'jobs' => 'Ibu Rumah Tangga', 'phone' => '081210000110', 'days' => [1, 2]],
            ['token' => 'MJE-0000111', 'name' => 'Dian Permata', 'regency' => 'Kabupaten Klaten', 'age' => 33, 'jobs' => 'Karyawan Swasta/Profesional', 'phone' => '081210000111', 'days' => [2, 3]],
            ['token' => 'MJE-0000112', 'name' => 'Bagas Adi Saputra', 'regency' => 'Kota Yogyakarta', 'age' => 21, 'jobs' => 'Pelajar/Mahasiswa', 'phone' => '081210000112', 'days' => [1, 2, 3]],
            ['token' => 'MJE-0000113', 'name' => 'Sri Wahyuni', 'regency' => 'Kabupaten Bantul', 'age' => 56, 'jobs' => 'Pensiunan', 'phone' => '081210000113', 'days' => [1]],
            ['token' => 'MJE-0000114', 'name' => 'Irwan Setiawan', 'regency' => 'Kabupaten Sleman', 'age' => 34, 'jobs' => 'Guru/Dosen', 'phone' => '081210000114', 'days' => [1, 2]],
            ['token' => 'MJE-0000115', 'name' => 'Laila Maghfiroh', 'regency' => 'Kabupaten Kulon Progo', 'age' => 25, 'jobs' => 'Tenaga Medis', 'phone' => '081210000115', 'days' => [2, 3]],
        ];

        $pinHash = Hash::make('123456');

        foreach ($attendeesData as $row) {
            $attendee = Attendee::firstOrCreate(
                ['token' => $row['token']],
                [
                    'name' => $row['name'],
                    'full_address' => 'Jl. KH. Ahmad Dahlan No. 12, ' . $row['regency'],
                    'regency' => $row['regency'],
                    'phone_number' => $row['phone'],
                    'age' => $row['age'],
                    'jobs' => $row['jobs'],
                    'ticket_pin' => $pinHash,
                ]
            );

            foreach ($row['days'] as $dayNum) {
                $dateStr = $eventDates[$dayNum] ?? '2025-09-12';
                $dt = Carbon::parse($dateStr . ' 09:30:00', 'Asia/Jakarta');

                $exists = Attendance::where('attendee_id', $attendee->id)
                    ->where('day', $dayNum)
                    ->exists();

                if (!$exists) {
                    $att = new Attendance([
                        'attendee_id' => $attendee->id,
                        'day' => $dayNum,
                        'attended_at' => $dt,
                    ]);
                    $att->created_at = $dt;
                    $att->updated_at = $dt;
                    $att->save();
                }
            }
        }

        // 2. Pastikan kategori Multi Produk & PCR juga punya tenan + penjualan agar grafik & leaderboard lengkap
        $tenantRole = Role::firstOrCreate(['name' => 'tenant', 'guard_name' => 'web']);
        $extraTenants = [
            [
                'email' => 'batik.kreasi@expo.com',
                'name' => 'Rina Batik',
                'tenant_name' => 'Batik Kreasi Jogja',
                'category' => 'multi_produk',
                'phone_number' => '081390001001',
                'targets' => [2500000, 3000000, 3500000],
                'sales' => [1 => 2800000, 2 => 3450000, 3 => 3100000],
            ],
            [
                'email' => 'hijab.berkemajuan@expo.com',
                'name' => 'Nadia Busana',
                'tenant_name' => 'Galeri Busana Surya',
                'category' => 'multi_produk',
                'phone_number' => '081390001002',
                'targets' => [2000000, 2200000, 2500000],
                'sales' => [1 => 1950000, 2 => 2600000, 3 => 2400000],
            ],
            [
                'email' => 'pcm.kotagede@expo.com',
                'name' => 'Pengurus PCM Kotagede',
                'tenant_name' => 'Stan PCM Kotagede',
                'category' => 'pcr',
                'phone_number' => '081390001003',
                'targets' => [1500000, 2000000, 2000000],
                'sales' => [1 => 1750000, 2 => 2350000, 3 => 2100000],
            ],
            [
                'email' => 'pcm.depok@expo.com',
                'name' => 'Pengurus PCM Depok',
                'tenant_name' => 'Stan PCM Depok Sleman',
                'category' => 'pcr',
                'phone_number' => '081390001004',
                'targets' => [1500000, 1500000, 2000000],
                'sales' => [1 => 1400000, 2 => 1850000, 3 => 2250000],
            ],
        ];

        foreach ($extraTenants as $tData) {
            $user = User::firstOrCreate(
                ['email' => $tData['email']],
                [
                    'name' => $tData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'tenant',
                    'email_verified_at' => now(),
                ]
            );
            if (!$user->hasRole($tenantRole)) {
                $user->assignRole($tenantRole);
            }

            $tenant = Tenant::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'tenant_name' => $tData['tenant_name'],
                    'category' => $tData['category'],
                    'phone_number' => $tData['phone_number'],
                    'target_day_1' => $tData['targets'][0],
                    'target_day_2' => $tData['targets'][1],
                    'target_day_3' => $tData['targets'][2],
                ]
            );

            if ($tenant->sales()->count() === 0) {
                foreach ($tData['sales'] as $dayNum => $amount) {
                    $saleDate = $eventDates[$dayNum] ?? '2025-09-12';
                    Sale::create([
                        'tenant_id' => $tenant->id,
                        'tenant_sale_id' => $dayNum,
                        'sale_date' => $saleDate,
                        'amount' => $amount,
                    ]);
                }
            }
        }

        // 3. Seed Hadiah Undian Doorprize
        $prizes = [
            ['name' => 'Paket Umroh Utama', 'category' => 'Hadiah Utama', 'description' => 'Hadiah utama ibadah Umroh gratis untuk 1 pemenang beruntung.', 'quantity' => 1, 'value' => 30000000],
            ['name' => 'Sepeda Listrik Ramah Lingkungan', 'category' => 'Elektronik & Kendaraan', 'description' => 'Sepeda listrik modern untuk mobilitas harian.', 'quantity' => 2, 'value' => 5500000],
            ['name' => 'Logam Mulia 2 Gram', 'category' => 'Logam Mulia', 'description' => 'Emas Antam bersertifikat resmi 2 gram.', 'quantity' => 3, 'value' => 3200000],
            ['name' => 'Smart TV LED 43 Inch', 'category' => 'Elektronik & Kendaraan', 'description' => 'Televisi pintar Full HD untuk keluarga.', 'quantity' => 2, 'value' => 4200000],
            ['name' => 'Voucher Belanja UMKM MJE', 'category' => 'Voucher', 'description' => 'Voucher belanja senilai Rp 500.000 di booth MJE.', 'quantity' => 10, 'value' => 500000],
        ];

        foreach ($prizes as $p) {
            Prize::firstOrCreate(
                ['name' => $p['name']],
                [
                    'category' => $p['category'],
                    'description' => $p['description'],
                    'quantity' => $p['quantity'],
                    'value' => $p['value'],
                ]
            );
        }
    }
}
