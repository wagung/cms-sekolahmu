<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SocialPostSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $admin = $this->db->table('users')->where('role', 'admin')->get()->getRow();
        $authorId = $admin ? $admin->id : 1;

        $rows = [
            [
                'platform'   => 'Instagram',
                'title'      => 'Aksi Penanaman Pohon Adiwiyata Botanical Garden School',
                'post_url'   => 'https://www.instagram.com/sman9balikpapan/',
                'thumbnail'  => 'assets/img/slider-2.svg',
                'caption'    => 'Dokumentasi kegiatan penghijauan dan edukasi lingkungan hidup bersama duta Adiwiyata SMA Negeri 9 Balikpapan.',
                'posted_at'  => '2026-12-05',
                'author_id'  => $authorId,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform'   => 'TikTok',
                'title'      => 'Keseruan Class Meeting & Pentas Seni Pelajar SMAN 9 Balikpapan',
                'post_url'   => 'https://www.tiktok.com/@sman9balikpapan',
                'thumbnail'  => 'assets/img/news-default.svg',
                'caption'    => 'Cuplikan video pendek kreativitas ekstrakurikuler, seni tari, dan semangat kolaborasi siswa SMAN 9 Balikpapan.',
                'posted_at'  => '2026-12-04',
                'author_id'  => $authorId,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform'   => 'Instagram',
                'title'      => 'Apresiasi Prestasi Guru & Murid Berprestasi Tingkat Provinsi',
                'post_url'   => 'https://www.instagram.com/sman9balikpapan/',
                'thumbnail'  => 'assets/img/slider-1.svg',
                'caption'    => 'Selamat kepada Bapak/Ibu Guru dan siswa-siswi SMAN 9 Balikpapan atas raihan prestasi membanggakan tahun 2026.',
                'posted_at'  => '2026-12-01',
                'author_id'  => $authorId,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'platform'   => 'TikTok',
                'title'      => 'Tour Singkat Botanical Library & Fasilitas Kampus Hijau SMAN 9',
                'post_url'   => 'https://www.tiktok.com/@sman9balikpapan',
                'thumbnail'  => 'assets/img/slider-2.svg',
                'caption'    => 'Mengintip suasana asri perpustakaan Botanical Library dan ruang belajar terbuka SMA Negeri 9 Balikpapan.',
                'posted_at'  => '2026-11-28',
                'author_id'  => $authorId,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        $this->db->table('social_posts')->insertBatch($rows);
    }
}
