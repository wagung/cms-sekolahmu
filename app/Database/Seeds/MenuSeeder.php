<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('menus')->countAllResults() > 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $insert = function (array $row) use ($now): int {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
            $this->db->table('menus')->insert($row);
            return (int) $this->db->insertID();
        };

        $insert(['parent_id' => null, 'title' => 'Beranda', 'url' => '/', 'icon' => 'bi-house-door-fill', 'target' => '_self', 'sort_order' => 1, 'status' => 'active']);
        $insert(['parent_id' => null, 'title' => 'Profil', 'url' => 'read/profil', 'icon' => null, 'target' => '_self', 'sort_order' => 2, 'status' => 'active']);
        $insert(['parent_id' => null, 'title' => 'Visi dan Misi', 'url' => 'read/visi-dan-misi', 'icon' => null, 'target' => '_self', 'sort_order' => 3, 'status' => 'active']);
        $insert(['parent_id' => null, 'title' => 'Direktori GTK', 'url' => 'direktori-guru-dan-tenaga-kependidikan', 'icon' => null, 'target' => '_self', 'sort_order' => 4, 'status' => 'active']);

        $prestasiId = $insert(['parent_id' => null, 'title' => 'Direktori Prestasi', 'url' => '#', 'icon' => null, 'target' => '_self', 'sort_order' => 5, 'status' => 'active']);
        $insert(['parent_id' => $prestasiId, 'title' => 'Prestasi Guru', 'url' => 'read/prestasi-guru', 'icon' => null, 'target' => '_self', 'sort_order' => 1, 'status' => 'active']);
        $insert(['parent_id' => $prestasiId, 'title' => 'Prestasi Tenaga Kependidikan', 'url' => 'read/prestasi-tenaga-kependidikan', 'icon' => null, 'target' => '_self', 'sort_order' => 2, 'status' => 'active']);
        $insert(['parent_id' => $prestasiId, 'title' => 'Prestasi Murid', 'url' => 'read/prestasi-murid', 'icon' => null, 'target' => '_self', 'sort_order' => 3, 'status' => 'active']);

        $insert(['parent_id' => null, 'title' => 'Botanical Library & Alumni', 'url' => 'pendaftaran-alumni', 'icon' => null, 'target' => '_self', 'sort_order' => 6, 'status' => 'active']);

        $portalSiswaId = $insert(['parent_id' => null, 'title' => 'Portal Siswa', 'url' => '#', 'icon' => null, 'target' => '_self', 'sort_order' => 7, 'status' => 'active']);
        $insert(['parent_id' => $portalSiswaId, 'title' => 'Pengumuman Kelulusan', 'url' => 'http://pengumuman.sman20-bpp.sch.id', 'icon' => null, 'target' => '_blank', 'sort_order' => 1, 'status' => 'active']);
        $insert(['parent_id' => $portalSiswaId, 'title' => 'Portal Ujian Berbasis Komputer (CBT)', 'url' => 'https://portal.sman20-bpp.sch.id', 'icon' => null, 'target' => '_blank', 'sort_order' => 2, 'status' => 'active']);

        $portalGuruId = $insert(['parent_id' => null, 'title' => 'Portal Guru', 'url' => '#', 'icon' => null, 'target' => '_self', 'sort_order' => 8, 'status' => 'active']);
        $insert(['parent_id' => $portalGuruId, 'title' => 'E-Rapor Sekolah', 'url' => 'http://erapor.sman20-bpp.sch.id:8239', 'icon' => null, 'target' => '_blank', 'sort_order' => 1, 'status' => 'active']);
        $insert(['parent_id' => $portalGuruId, 'title' => 'Ruang Guru dan Tenaga Kependidikan', 'url' => 'https://guru.kemendikdasmen.go.id', 'icon' => null, 'target' => '_blank', 'sort_order' => 2, 'status' => 'active']);

        $galeriId = $insert(['parent_id' => null, 'title' => 'Galeri', 'url' => '#', 'icon' => null, 'target' => '_self', 'sort_order' => 9, 'status' => 'active']);
        $insert(['parent_id' => $galeriId, 'title' => 'Galeri Foto', 'url' => 'galeri-foto', 'icon' => 'bi-images', 'target' => '_self', 'sort_order' => 1, 'status' => 'active']);
        $insert(['parent_id' => $galeriId, 'title' => 'Galeri Video', 'url' => 'galeri-video', 'icon' => 'bi-play-btn', 'target' => '_self', 'sort_order' => 2, 'status' => 'active']);
        $insert(['parent_id' => $galeriId, 'title' => 'Media Sosial', 'url' => 'galeri-media-sosial', 'icon' => 'bi-share-fill', 'target' => '_self', 'sort_order' => 3, 'status' => 'active']);

        $insert(['parent_id' => null, 'title' => 'Hubungi Kami', 'url' => 'hubungi-kami', 'icon' => null, 'target' => '_self', 'sort_order' => 10, 'status' => 'active']);
    }
}
