<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $dates = config('event.dates', [
            1 => '2025-09-12',
            2 => '2025-09-13',
            3 => '2025-09-14',
        ]);

        $events = [
            // HARI 1 (12 September 2025)
            [
                'day' => 1,
                'title' => 'Opening Ceremony Muhammadiyah Jogja Expo #4',
                'description' => 'Pembukaan resmi MJE #4 bersama Pimpinan Pusat Muhammadiyah, PWM DIY, PWA DIY, dan Gubernur DIY beserta jajaran tamu undangan.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '08:00:00',
                'end' => '10:00:00',
            ],
            [
                'day' => 1,
                'title' => 'Kunjungan & Parade Ratusan Tenan UMKM Halal',
                'description' => 'Eksplorasi produk unggulan kuliner halal, fesyen muslim, pendidikan, kesehatan, serta inovasi amal usaha Muhammadiyah se-DIY.',
                'location' => 'Area Pameran Hall A & B, JEC',
                'start' => '10:00:00',
                'end' => '11:30:00',
            ],
            [
                'day' => 1,
                'title' => 'Talkshow UMKM: Strategi Naik Kelas di Era Digital',
                'description' => 'Diskusi interaktif bersama praktisi bisnis syariah dan pelaku UMKM sukses membahas pemasaran digital, branding, dan akses pembiayaan.',
                'location' => 'Mini Stage Ekonomi Syariah, JEC',
                'start' => '13:00:00',
                'end' => '14:30:00',
            ],
            [
                'day' => 1,
                'title' => 'Business Matching & Kemitraan Lembaga Keuangan Syariah',
                'description' => 'Forum temu bisnis antara pelaku UMKM, distributor, perbankan syariah, dan jaringan ritel Muhammadiyah untuk memperluas pasar.',
                'location' => 'Ruang Yudhistira Lt. 2, JEC',
                'start' => '14:30:00',
                'end' => '16:00:00',
            ],
            [
                'day' => 1,
                'title' => 'Angkringan Pendidikan: Masa Depan Sekolah Berkemajuan',
                'description' => 'Obrolan santai penuh gagasan bersama tokoh pendidikan Muhammadiyah membahas inovasi kurikulum, literasi digital, dan karakter pelajar.',
                'location' => 'Zona Pendidikan & Literasi, JEC',
                'start' => '15:30:00',
                'end' => '17:00:00',
            ],
            [
                'day' => 1,
                'title' => 'Festival Seni Budaya TK ABA & Aisyiyah Se-DIY',
                'description' => 'Pentas seni kreatif, tari tradisional, dan paduan suara anak-anak TK Aisyiyah Bustanul Athfal dari berbagai kabupaten/kota di DIY.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '16:00:00',
                'end' => '17:30:00',
            ],
            [
                'day' => 1,
                'title' => 'Tabligh Akbar Malam Pembukaan & Kajian Pencerahan',
                'description' => 'Kajian akbar terbuka untuk umum mengupas peran umat berkemajuan dalam membangun peradaban yang inklusif dan penuh keberkahan.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '19:30:00',
                'end' => '21:30:00',
            ],

            // HARI 2 (13 September 2025)
            [
                'day' => 2,
                'title' => 'Senam Sehat Muhammadiyah & Cek Kesehatan Gratis',
                'description' => 'Aktivitas kebugaran pagi bersama komunitas sehat dan layanan pemeriksaan tekanan darah, gula darah, serta konsultasi medis gratis.',
                'location' => 'Halaman Parkir Timur, JEC',
                'start' => '06:30:00',
                'end' => '08:30:00',
            ],
            [
                'day' => 2,
                'title' => 'Lomba Mewarnai Antar TK Aisyiyah & Lomba Lukis SMP',
                'description' => 'Kompetisi kreativitas seni rupa bagi ratusan peserta didik TK dan SMP se-DIY dengan hadiah piala, sertifikat, dan dana pembinaan.',
                'location' => 'Hall C Kreatif, JEC',
                'start' => '08:30:00',
                'end' => '11:30:00',
            ],
            [
                'day' => 2,
                'title' => 'Talkshow Parenting: Mendidik Generasi Tangguh & Berakhlak',
                'description' => 'Sesi inspiratif bersama psikolog keluarga dan praktisi parenting islami mengenai komunikasi hangat orang tua dan anak di era gawai.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '10:00:00',
                'end' => '12:00:00',
            ],
            [
                'day' => 2,
                'title' => 'Talkshow Kesehatan: Gaya Hidup Sehat Keluarga Muslim',
                'description' => 'Edukasi pencegahan penyakit metabolik, gizi seimbang, dan kesehatan mental bersama dokter spesialis dari jaringan RS Muhammadiyah.',
                'location' => 'Mini Stage Kesehatan, JEC',
                'start' => '13:00:00',
                'end' => '14:30:00',
            ],
            [
                'day' => 2,
                'title' => 'Talkshow Masjid Berkelanjutan & Pemberdayaan Jamaah',
                'description' => 'Berbagi praktik terbaik pengelolaan masjid modern yang ramah anak, transparan, dan menjadi pusat pemberdayaan ekonomi warga.',
                'location' => 'Ruang Arjuna Lt. 2, JEC',
                'start' => '14:30:00',
                'end' => '16:30:00',
            ],
            [
                'day' => 2,
                'title' => 'Kajian Anak Muda: Hijrah Produktif & Berkarya Nyata',
                'description' => 'Sesi penuh semangat untuk pelajar, mahasiswa, dan profesional muda tentang membangun karier, kreativitas, dan kontribusi sosial.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '16:00:00',
                'end' => '17:45:00',
            ],
            [
                'day' => 2,
                'title' => 'Keroncong in Symphony & Penampilan Damara De',
                'description' => 'Malam apresiasi seni musik keroncong modern dan hiburan keluarga yang hangat bersama New Normal Keroncong dan bintang tamu.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '19:30:00',
                'end' => '21:30:00',
            ],

            // HARI 3 (14 September 2025)
            [
                'day' => 3,
                'title' => 'Fun Run 5K & Gowes Akbar Muhammadiyah Jogja',
                'description' => 'Olahraga gembira menyusuri rute ikonik Yogyakarta diikuti ribuan peserta dari berbagai komunitas dengan medali finisher dan doorprize.',
                'location' => 'Start & Finish Halaman Utama, JEC',
                'start' => '06:00:00',
                'end' => '09:00:00',
            ],
            [
                'day' => 3,
                'title' => 'Festival Hadroh Muhammadiyah Se-DIY (Babak Final)',
                'description' => 'Penampilan grup hadroh terbaik dari seluruh penjuru DIY memperebutkan trofi bergilir PWM DIY dengan lantunan shalawat penuh harmoni.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '09:30:00',
                'end' => '12:00:00',
            ],
            [
                'day' => 3,
                'title' => 'Talkshow Bupati & Walikota: Sinergi Membangun DIY',
                'description' => 'Forum dialog strategis antara kepala daerah se-DIY dan pimpinan persyarikatan tentang kolaborasi ekonomi, pendidikan, dan sosial.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '13:00:00',
                'end' => '14:45:00',
            ],
            [
                'day' => 3,
                'title' => 'Penganugerahan Tenan Terbaik & Pemenang Lomba MJE #4',
                'description' => 'Penyerahan penghargaan bagi tenan dengan performa penjualan terbaik, stan terfavorit, serta para juara lomba selama 3 hari acara.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '15:00:00',
                'end' => '16:30:00',
            ],
            [
                'day' => 3,
                'title' => 'Bazar Flash Sale Penutup & Apresiasi Pengunjung',
                'description' => 'Promo spesial penutupan dari ratusan tenan kuliner dan multiproduk sebelum berakhirnya rangkaian pameran Muhammadiyah Jogja Expo #4.',
                'location' => 'Area Pameran Hall A & B, JEC',
                'start' => '16:30:00',
                'end' => '18:00:00',
            ],
            [
                'day' => 3,
                'title' => 'Tabligh Akbar Penutupan & Doa Bersama',
                'description' => 'Tausiyah penutup bersama tokoh nasional Muhammadiyah mengajak seluruh elemen masyarakat terus merawat semangat kolaborasi.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '19:00:00',
                'end' => '20:15:00',
            ],
            [
                'day' => 3,
                'title' => 'Pengundian Doorprize Utama Umroh & Closing Ceremony',
                'description' => 'Momen puncak pengundian hadiah utama paket Umroh, sepeda listrik, dan puluhan hadiah menarik lainnya bagi pengunjung yang telah hadir.',
                'location' => 'Panggung Utama Hall B, JEC',
                'start' => '20:15:00',
                'end' => '21:30:00',
            ],
        ];

        foreach ($events as $item) {
            $date = $dates[$item['day']] ?? '2025-09-12';

            Event::updateOrCreate(
                [
                    'title' => $item['title'],
                    'day' => $item['day'],
                ],
                [
                    'description' => $item['description'],
                    'location' => $item['location'],
                    'start_time' => $date . ' ' . $item['start'],
                    'end_time' => $date . ' ' . $item['end'],
                ]
            );
        }
    }
}
