<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Pembukaan Muhammadiyah Jogja Expo #4 Resmi Digelar di Jogja Expo Center',
                'description' => "Muhammadiyah Jogja Expo (MJE) #4 tahun 2025 resmi dibuka dengan semarak di Jogja Expo Center (JEC). Ribuan pengunjung dari berbagai daerah di Daerah Istimewa Yogyakarta dan sekitarnya memadati area pameran sejak pagi hari.\n\nAcara pembukaan dihadiri oleh jajaran pimpinan wilayah, pelaku UMKM binaan, serta tokoh masyarakat. Mengusung semangat inovasi, kolaborasi, dan dakwah berkemajuan, MJE #4 menghadirkan ratusan booth kuliner, multi produk kreatif, hingga stan Ranting dan Cabang (PCR/PCM).",
                'image_url' => '/mje1.jpg',
                'embed_url' => null,
            ],
            [
                'title' => 'Ratusan Pelaku UMKM Ramaikan Zona Kuliner & Multi Produk MJE #4',
                'description' => "Zona Kuliner dan Multi Produk menjadi salah satu daya tarik utama pada gelaran Muhammadiyah Jogja Expo #4. Berbagai produk unggulan mulai dari kuliner tradisional khas Yogyakarta, minuman herbal sehat, fesyen muslim modern, hingga kerajinan tangan kreatif tampil memikat pengunjung.\n\nMelalui sistem pelaporan penjualan digital Portal Tenan, seluruh transaksi tenan tercatat secara real-time untuk memantau pertumbuhan omzet UMKM selama tiga hari pelaksanaan expo.",
                'image_url' => '/mje2.jpeg',
                'embed_url' => null,
            ],
            [
                'title' => 'Kajian Akbar & Talkshow Ekonomi Syariah Hadirkan Narasumber Nasional',
                'description' => "Panggung Utama Jogja Expo Center menggelar Kajian Akbar dan Talkshow Ekonomi Syariah yang membahas peran strategis generasi muda dan UMKM dalam membangun kemandirian ekonomi umat.\n\nPeserta yang telah melakukan registrasi e-tiket dan melakukan presensi QR Code di lokasi mendapatkan kesempatan mengikuti seluruh rangkaian kajian secara gratis sekaligus masuk dalam daftar undian doorprize utama.",
                'image_url' => '/mje3.jpg',
                'embed_url' => null,
            ],
            [
                'title' => 'Pameran Inovasi Pendidikan & Amal Usaha Muhammadiyah Yogyakarta',
                'description' => "Selain bazar UMKM, MJE #4 juga menampilkan pameran inovasi dari berbagai Amal Usaha Muhammadiyah (AUM) bidang pendidikan, kesehatan, dan sosial. Pengunjung dapat berkonsultasi langsung terkait program beasiswa, layanan kesehatan gratis, hingga teknologi tepat guna karya pelajar dan mahasiswa.\n\nKegiatan ini diharapkan memperkuat sinergi antara sekolah, perguruan tinggi, dan dunia usaha.",
                'image_url' => '/muhammadiyah-bg.jpg',
                'embed_url' => null,
            ],
            [
                'title' => 'Antusiasme Pengunjung Hari Kedua: Presensi Tembus Ribuan Peserta',
                'description' => "Memasuki hari kedua pelaksanaan Muhammadiyah Jogja Expo #4, antusiasme masyarakat terus meningkat. Layanan registrasi mandiri dan pemindaian QR Code presensi di pintu masuk berjalan lancar tanpa antrean panjang.\n\nPanitia mengimbau pengunjung untuk menyimpan nomor token dan PIN pendaftaran masing-masing guna keperluan presensi hari ketiga serta pengecekan pengumuman pemenang undian doorprize.",
                'image_url' => '/mje1.jpeg',
                'embed_url' => null,
            ],
            [
                'title' => 'Gebyar Doorprize Utama Paket Umroh & Beragam Hadiah Menarik Menanti Peserta',
                'description' => "Sebagai bentuk apresiasi kepada seluruh pengunjung yang hadir dan berpartisipasi aktif selama tiga hari acara, panitia MJE #4 menyiapkan hadiah utama berupa Paket Umroh serta puluhan hadiah menarik lainnya seperti sepeda listrik, logam mulia, dan perangkat elektronik.\n\nPengumuman pemenang dapat dicek langsung melalui menu Cek Undian dengan memasukkan nomor token dan PIN pendaftaran.",
                'image_url' => '/logomje.jpg',
                'embed_url' => null,
            ],
        ];

        foreach ($articles as $index => $article) {
            $news = News::firstOrCreate(
                ['title' => $article['title']],
                [
                    'description' => $article['description'],
                    'image_url' => $article['image_url'],
                    'embed_url' => $article['embed_url'],
                ]
            );

            // Beri jeda waktu posting berurutan agar urutan terbaru terlihat natural
            $news->created_at = now()->subHours(($index + 1) * 6);
            $news->updated_at = $news->created_at;
            $news->save();
        }
    }
}
