<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Users (Administrator & Pengelola Web Biasa)
        $users = [
            [
                'username'      => 'admin',
                'email'         => 'admin@sman9-bpp.sch.id',
                'full_name'     => 'Administrator Utama',
                'password_hash' => password_hash('Admin@SMAN9!2026', PASSWORD_BCRYPT),
                'role'          => 'admin',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'username'      => 'pengelola',
                'email'         => 'pengelola@sman9-bpp.sch.id',
                'full_name'     => 'Pengelola Web & Humas',
                'password_hash' => password_hash('Pengelola@2026!', PASSWORD_BCRYPT),
                'role'          => 'editor',
                'is_active'     => 1,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];
        $this->db->table('users')->insertBatch($users);

        $adminId = $this->db->table('users')->where('username', 'admin')->get()->getRow()->id;
        $editorId = $this->db->table('users')->where('username', 'pengelola')->get()->getRow()->id;

        // 2. Settings
        $settings = [
            ['setting_key' => 'school_name', 'setting_value' => 'SMA NEGERI 9 BALIKPAPAN', 'setting_group' => 'general', 'updated_at' => $now],
            ['setting_key' => 'school_tagline', 'setting_value' => "Where Tomorrow's Leaders Come Together", 'setting_group' => 'general', 'updated_at' => $now],
            ['setting_key' => 'school_npsn', 'setting_value' => '30404584', 'setting_group' => 'general', 'updated_at' => $now],
            ['setting_key' => 'school_accreditation', 'setting_value' => 'A (Unggul)', 'setting_group' => 'general', 'updated_at' => $now],
            ['setting_key' => 'school_logo', 'setting_value' => 'assets/img/logo-sman9.svg', 'setting_group' => 'general', 'updated_at' => $now],
            ['setting_key' => 'school_address', 'setting_value' => 'Jl. Soekarno Hatta Km. 16,5 Kel. Karang Joang, Kec. Balikpapan Utara, Kota Balikpapan, Kalimantan Timur', 'setting_group' => 'contact', 'updated_at' => $now],
            ['setting_key' => 'school_phone', 'setting_value' => '(0542) 860099', 'setting_group' => 'contact', 'updated_at' => $now],
            ['setting_key' => 'school_email', 'setting_value' => 'taruna.adiwiyata@gmail.com', 'setting_group' => 'contact', 'updated_at' => $now],
            ['setting_key' => 'principal_name', 'setting_value' => 'Hj. Dayang Suriani, M.Pd., M.MPd.', 'setting_group' => 'principal', 'updated_at' => $now],
            ['setting_key' => 'principal_title', 'setting_value' => 'Kepala Sekolah', 'setting_group' => 'principal', 'updated_at' => $now],
            ['setting_key' => 'principal_photo', 'setting_value' => 'assets/img/kepala-sekolah.svg', 'setting_group' => 'principal', 'updated_at' => $now],
            ['setting_key' => 'principal_excerpt', 'setting_value' => 'Assalamu\'alaikum Warahmatullahi Wabarakatuh. Selamat datang di website resmi SMA Negeri 9 Balikpapan, The Botanical Garden Leadership School. Melalui media digital ini kami berkomitmen menghadirkan informasi pendidikan yang transparan, cepat, dan inspiratif.', 'setting_group' => 'principal', 'updated_at' => $now],
            ['setting_key' => 'principal_welcome', 'setting_value' => '<p>Assalamu\'alaikum Warahmatullahi Wabarakatuh, Salam Sejahtera untuk kita semua.</p><p>Puji syukur ke hadirat Tuhan Yang Maha Esa atas limpahan rahmat dan karunia-Nya sehingga website resmi <strong>SMA Negeri 9 Balikpapan</strong> hadir sebagai jendela informasi bagi seluruh civitas akademika, orang tua peserta didik, alumni, dan masyarakat luas.</p><p>Sebagai <em>The Botanical Garden Leadership School</em> yang berakreditasi A dan menerapkan Kurikulum Merdeka, SMA Negeri 9 Balikpapan terus berinovasi dalam membentuk generasi muda yang beriman, berkarakter kepemimpinan, unggul dalam prestasi akademik maupun non-akademik, serta peduli terhadap kelestarian lingkungan hidup.</p><p>Semoga kehadiran portal ini dapat mempererat sinergi antara sekolah, orang tua, dan masyarakat. Terima kasih.</p><p>Wassalamu\'alaikum Warahmatullahi Wabarakatuh.</p>', 'setting_group' => 'principal', 'updated_at' => $now],
            ['setting_key' => 'social_facebook', 'setting_value' => 'https://facebook.com', 'setting_group' => 'social', 'updated_at' => $now],
            ['setting_key' => 'social_instagram', 'setting_value' => 'https://instagram.com', 'setting_group' => 'social', 'updated_at' => $now],
            ['setting_key' => 'social_youtube', 'setting_value' => 'https://youtube.com', 'setting_group' => 'social', 'updated_at' => $now],
            ['setting_key' => 'footer_copyright', 'setting_value' => 'Copyright © 2020 - 2026 SMA NEGERI 9 BALIKPAPAN. All rights reserved.', 'setting_group' => 'general', 'updated_at' => $now],
        ];
        $this->db->table('settings')->insertBatch($settings);

        // 3. Categories
        $categories = [
            ['name' => 'Berita', 'slug' => 'berita', 'description' => 'Berita terbaru kegiatan sekolah', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'description' => 'Pengumuman resmi akademik & SPMB', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sekilas Info', 'slug' => 'sekilas-info', 'description' => 'Informasi singkat untuk warga sekolah', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Prestasi', 'slug' => 'prestasi', 'description' => 'Catatan prestasi guru, tendik, dan murid', 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('categories')->insertBatch($categories);

        $catBerita = $this->db->table('categories')->where('slug', 'berita')->get()->getRow()->id;
        $catPengumuman = $this->db->table('categories')->where('slug', 'pengumuman')->get()->getRow()->id;
        $catSekilas = $this->db->table('categories')->where('slug', 'sekilas-info')->get()->getRow()->id;
        $catPrestasi = $this->db->table('categories')->where('slug', 'prestasi')->get()->getRow()->id;

        // 4. Static Pages + Latest News Posts
        $posts = [
            // Static Pages
            [
                'title'        => 'Profil SMA Negeri 9 Balikpapan',
                'slug'         => 'profil',
                'excerpt'      => 'Profil lengkap SMA Negeri 9 Balikpapan sebagai The Botanical Garden Leadership School.',
                'content'      => '<h3>The Botanical Garden Leadership School</h3><p>SMA Negeri 9 Balikpapan merupakan salah satu sekolah menengah atas negeri unggulan di Kota Balikpapan, Kalimantan Timur yang berlokasi di Jl. Soekarno Hatta Km. 16,5, Kelurahan Karang Joang, Kecamatan Balikpapan Utara.</p><p>Dengan mengusung konsep <strong>Botanical Garden School</strong>, lingkungan belajar di SMA Negeri 9 Balikpapan dirancang asri, hijau, dan mendukung pembelajaran berbasis lingkungan serta kepemimpinan siswa.</p><ul><li><strong>NPSN:</strong> 30404584</li><li><strong>Akreditasi:</strong> A (Unggul)</li><li><strong>Kurikulum:</strong> Kurikulum Merdeka</li><li><strong>Status:</strong> Sekolah Negeri / Adiwiyata Mandiri</li></ul>',
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Profil,Sekolah',
                'thumbnail'    => 'assets/img/slider-2.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 412,
                'published_at' => '2026-01-10 08:00:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Visi dan Misi',
                'slug'         => 'visi-dan-misi',
                'excerpt'      => 'Visi dan Misi SMA Negeri 9 Balikpapan dalam membentuk pemimpin masa depan.',
                'content'      => '<h3>Visi</h3><p><em>"Terwujudnya Peserta Didik yang Beriman, Berkarakter Kepemimpinan, Berprestasi, dan Berwawasan Lingkungan menuju The Botanical Garden Leadership School."</em></p><h3>Misi</h3><ol><li>Menumbuhkembangkan penghayatan dan pengamalan nilai-nilai keimanan dan ketakwaan terhadap Tuhan Yang Maha Esa.</li><li>Melaksanakan pembelajaran berbasis Kurikulum Merdeka yang inovatif, kolaboratif, dan berorientasi pada Profil Pelajar Pancasila.</li><li>Mengembangkan jiwa kepemimpinan, kemandirian, dan daya saing global peserta didik melalui kegiatan akademik maupun ekstrakurikuler.</li><li>Mewujudkan budaya sekolah ramah lingkungan, hijau, bersih, dan berkelanjutan sebagai sekolah Adiwiyata.</li><li>Meningkatkan profesionalisme pendidik dan tenaga kependidikan melalui pemanfaatan teknologi digital secara optimal.</li></ol>',
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Visi,Misi',
                'thumbnail'    => 'assets/img/slider-2.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 385,
                'published_at' => '2026-01-10 08:15:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Prestasi Guru SMA Negeri 9 Balikpapan',
                'slug'         => 'prestasi-guru',
                'excerpt'      => 'Direktori prestasi pendidik SMA Negeri 9 Balikpapan di tingkat kota, provinsi, dan nasional.',
                'content'      => '<p>Berikut adalah daftar prestasi membanggakan yang diraih oleh Bapak/Ibu Guru SMA Negeri 9 Balikpapan:</p><ul><li><strong>Juara 1 GTK Inovatif Tingkat Provinsi Kalimantan Timur 2026</strong> — Bidang Pembelajaran Berbasis Lingkungan.</li><li><strong>Finalis Apresiasi Guru dan Tenaga Kependidikan Nasional</strong> — Kemendikdasmen RI.</li><li><strong>Guru Penggerak &amp; Fasilitator Kurikulum Merdeka</strong> — Kota Balikpapan.</li></ul>',
                'post_type'    => 'page',
                'category_id'  => $catPrestasi,
                'tags'         => 'Prestasi,Guru',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 218,
                'published_at' => '2026-02-14 09:00:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Prestasi Tenaga Kependidikan SMA Negeri 9 Balikpapan',
                'slug'         => 'prestasi-tenaga-kependidikan',
                'excerpt'      => 'Direktori prestasi tenaga kependidikan SMA Negeri 9 Balikpapan.',
                'content'      => '<p>Tenaga Kependidikan SMA Negeri 9 Balikpapan aktif berinovasi dalam layanan administrasi dan perpustakaan digital:</p><ul><li><strong>Juara 2 Pustakawan Berprestasi Tingkat Kota Balikpapan</strong> — Pengelolaan Botanical Library.</li><li><strong>Penghargaan Tata Usaha Digital Terbaik</strong> — Dinas Pendidikan dan Kebudayaan Provinsi Kalimantan Timur.</li></ul>',
                'post_type'    => 'page',
                'category_id'  => $catPrestasi,
                'tags'         => 'Prestasi,Tendik',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 164,
                'published_at' => '2026-02-14 09:10:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Prestasi Murid SMA Negeri 9 Balikpapan',
                'slug'         => 'prestasi-murid',
                'excerpt'      => 'Direktori prestasi siswa SMA Negeri 9 Balikpapan di bidang sains, seni, dan olahraga.',
                'content'      => '<p>Peserta didik SMA Negeri 9 Balikpapan terus mengukir prestasi membanggakan di berbagai ajang kompetisi:</p><ul><li><strong>Medali Emas Olimpiade Sains Nasional (OSN) Tingkat Kota</strong> — Bidang Biologi &amp; Kebumian.</li><li><strong>Juara 1 Lomba Karya Tulis Ilmiah Lingkungan Hidup Kaltim</strong> — Tim Riset Adiwiyata SMAN 9.</li><li><strong>Juara Umum Lomba Paskibra &amp; Pramuka Penegak</strong> — Tingkat Provinsi Kalimantan Timur.</li></ul>',
                'post_type'    => 'page',
                'category_id'  => $catPrestasi,
                'tags'         => 'Prestasi,Murid',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 295,
                'published_at' => '2026-02-14 09:20:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],

            // Regular News & Announcements
            [
                'title'        => 'Tingkatkan Kompetensi Kepedulian Lingkungan, SMAN 9 Balikpapan Gelar Workshop Climate Change Education di IKN',
                'slug'         => 'workshop-climate-change-education-ikn',
                'excerpt'      => 'Sebagai langkah strategis dalam meningkatkan wawasan, pengetahuan, dan kepedulian terhadap perubahan iklim, SMA Negeri 9 Balikpapan menggelar Workshop Climate Change Education bersama praktisi lingkungan di kawasan IKN.',
                'content'      => '<p>Sebagai langkah strategis dalam meningkatkan wawasan, pengetahuan, dan kepedulian terhadap perubahan iklim, <strong>SMA Negeri 9 Balikpapan</strong> sukses menggelar kegiatan <em>Workshop Climate Change Education</em> di kawasan Ibu Kota Nusantara (IKN).</p><p>Kegiatan ini diikuti oleh perwakilan guru, pengurus OSIS, dan duta Adiwiyata sekolah. Para peserta mendapatkan materi praktis mengenai konservasi keanekaragaman hayati Kalimantan, pengelolaan sampah zero waste, serta integrasi pendidikan iklim dalam proyek P5 Kurikulum Merdeka.</p><p>Kepala SMA Negeri 9 Balikpapan menyampaikan bahwa kolaborasi ini sejalan dengan visi sekolah sebagai <em>The Botanical Garden Leadership School</em>.</p>',
                'post_type'    => 'post',
                'category_id'  => $catBerita,
                'tags'         => 'Berita,Adiwiyata,Sekilas Info',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $editorId,
                'status'       => 'published',
                'views'        => 328,
                'published_at' => '2026-12-03 10:30:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Guru dan Tenaga Kependidikan SMAN 9 Balikpapan Raih Penghargaan GTK Awards Kalimantan Timur 2026',
                'slug'         => 'penghargaan-gtk-awards-kaltim-2026',
                'excerpt'      => 'Prestasi membanggakan kembali diraih civitas akademika SMA Negeri 9 Balikpapan dalam ajang Kaltim GTK Awards 2026 kategori inovasi pembelajaran digital dan lingkungan.',
                'content'      => '<p>Prestasi membanggakan kembali ditorehkan oleh jajaran pendidik dan tenaga kependidikan SMA Negeri 9 Balikpapan pada ajang <strong>Kaltim GTK Awards 2026</strong> yang diselenggarakan oleh Dinas Pendidikan dan Kebudayaan Provinsi Kalimantan Timur.</p><p>Inovasi pembelajaran kolaboratif berbasis kebun botani sekolah dan integrasi literasi digital berhasil memukau dewan juri. Pencapaian ini diharapkan menjadi inspirasi bagi seluruh warga sekolah untuk terus berkarya.</p>',
                'post_type'    => 'post',
                'category_id'  => $catPrestasi,
                'tags'         => 'Berita,Prestasi,GTK',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 274,
                'published_at' => '2026-11-25 14:15:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Upacara Peringatan HUT Kemerdekaan RI ke-81 Berlangsung Khidmat di Lapangan SMAN 9 Balikpapan',
                'slug'         => 'upacara-hut-ri-81-sman9-balikpapan',
                'excerpt'      => 'Seluruh guru, staf tata usaha, dan peserta didik mengikuti upacara bendera peringatan HUT RI ke-81 dengan penuh semangat kebangsaan dan kedisiplinan.',
                'content'      => '<p>SMA Negeri 9 Balikpapan melaksanakan upacara peringatan Hari Ulang Tahun Kemerdekaan Republik Indonesia ke-81 di lapangan utama sekolah dengan penuh khidmat.</p><p>Pasukan Pengibar Bendera (Paskibra) SMAN 9 Balikpapan tampil memukau menjalankan tugas pengibaran Sang Saka Merah Putih. Acara dilanjutkan dengan penyerahan penghargaan bagi siswa berprestasi dan lomba kreativitas antar kelas.</p>',
                'post_type'    => 'post',
                'category_id'  => $catBerita,
                'tags'         => 'Berita,Sekilas Info',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $editorId,
                'status'       => 'published',
                'views'        => 410,
                'published_at' => '2026-08-17 11:00:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Pengumuman Jadwal Daftar Ulang SPMB Tahun Pelajaran 2026/2027',
                'slug'         => 'pengumuman-daftar-ulang-spmb-2026',
                'excerpt'      => 'Informasi lengkap mengenai jadwal, persyaratan berkas, dan tata cara daftar ulang bagi calon peserta didik baru yang dinyatakan diterima melalui jalur SPMB 2026.',
                'content'      => '<p>Selamat kepada seluruh calon peserta didik baru yang telah dinyatakan <strong>DITERIMA</strong> di SMA Negeri 9 Balikpapan melalui Seleksi Penerimaan Murid Baru (SPMB) Tahun Pelajaran 2026/2027.</p><p>Harap mempersiapkan berkas berikut saat melakukan daftar ulang di aula sekolah:</p><ol><li>Bukti cetak hasil seleksi SPMB 2026.</li><li>Fotokopi Ijazah / Surat Keterangan Lulus yang dilegalisir.</li><li>Fotokopi Kartu Keluarga dan Akta Kelahiran.</li><li>Pas foto berwarna ukuran 3x4 sebanyak 4 lembar.</li></ol>',
                'post_type'    => 'post',
                'category_id'  => $catPengumuman,
                'tags'         => 'Pengumuman,SPMB,Sekilas Info',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 892,
                'published_at' => '2026-07-04 08:00:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Hasil Seleksi SPMB 2026 Tahap II Jalur Domisili dan Prestasi Resmi Diumumkan',
                'slug'         => 'hasil-seleksi-spmb-2026-tahap-2',
                'excerpt'      => 'Calon peserta didik baru dapat mengecek hasil seleksi SPMB 2026 Tahap II secara daring melalui portal resmi sekolah maupun papan pengumuman.',
                'content'      => '<p>Panitia SPMB SMA Negeri 9 Balikpapan mengumumkan hasil seleksi Tahap II untuk jalur domisili, afirmasi, dan prestasi akademik/non-akademik.</p><p>Peserta didik yang dinyatakan lolos diwajibkan mengikuti tahapan verifikasi berkas dan Masa Pengenalan Lingkungan Sekolah (MPLS) sesuai jadwal yang telah ditetapkan.</p>',
                'post_type'    => 'post',
                'category_id'  => $catPengumuman,
                'tags'         => 'Pengumuman,SPMB',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 765,
                'published_at' => '2026-06-28 09:00:00',
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];
        $this->db->table('posts')->insertBatch($posts);

        // 5. Sliders
        $sliders = [
            [
                'title'      => 'Struktur Organisasi SMA Negeri 9 Balikpapan',
                'caption'    => 'Sinergi Pimpinan, Pendidik, dan Tenaga Kependidikan SMA Negeri 9 Balikpapan',
                'image'      => 'assets/img/slider-1.svg',
                'link_url'   => '/read/profil',
                'sort_order' => 1,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title'      => 'The Botanical Garden Leadership School',
                'caption'    => 'Sekolah Adiwiyata Mandiri • Akreditasi A • Kurikulum Merdeka',
                'image'      => 'assets/img/slider-2.svg',
                'link_url'   => '/read/visi-dan-misi',
                'sort_order' => 2,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        $this->db->table('sliders')->insertBatch($sliders);

        // 6. Quotes
        $quotes = [
            [
                'quote_text'  => 'Agama tanpa ilmu pengetahuan adalah buta. Dan ilmu pengetahuan tanpa agama adalah lumpuh.',
                'author_name' => 'Albert Einstein',
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'quote_text'  => 'Pendidikan adalah senjata paling ampuh yang dapat kamu gunakan untuk mengubah dunia.',
                'author_name' => 'Nelson Mandela',
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'quote_text'  => 'Ing ngarso sung tulodo, ing madyo mangun karso, tut wuri handayani.',
                'author_name' => 'Ki Hajar Dewantara',
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];
        $this->db->table('quotes')->insertBatch($quotes);

        // 7. Photo Album & Photos
        $this->db->table('photo_albums')->insert([
            'title'       => 'SERTIJAB KEPALA SEKOLAH & KEGIATAN ADIWIYATA SMAN 9 BALIKPAPAN',
            'slug'        => 'sertijab-kepala-sekolah-sman9',
            'description' => 'Dokumentasi kegiatan resmi serah terima jabatan kepala sekolah serta penghijauan lingkungan Botanical Garden School.',
            'cover_image' => 'assets/img/slider-2.svg',
            'author_id'   => $adminId,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
        $albumId = $this->db->insertID();

        $this->db->table('photos')->insertBatch([
            [
                'album_id'   => $albumId,
                'title'      => 'Struktur Pimpinan & Manajemen Sekolah',
                'image'      => 'assets/img/slider-1.svg',
                'caption'    => 'Jajaran pimpinan SMA Negeri 9 Balikpapan periode berjalan.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'album_id'   => $albumId,
                'title'      => 'Lingkungan Botanical Garden School',
                'image'      => 'assets/img/slider-2.svg',
                'caption'    => 'Kawasan hijau asri penunjang kegiatan pembelajaran siswa.',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 8. Videos
        $this->db->table('videos')->insertBatch([
            [
                'title'       => 'Profil SMA Negeri 9 Balikpapan - The Botanical Garden Leadership School',
                'youtube_id'  => '2AYRAsqoNhU',
                'description' => 'Video profil resmi dan kegiatan unggulan SMA Negeri 9 Balikpapan.',
                'author_id'   => $adminId,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'title'       => 'Dokumentasi Kegiatan Siswa & Adiwiyata SMAN 9 Balikpapan',
                'youtube_id'  => 'dLu7Np15khA',
                'description' => 'Rangkaian dokumentasi kegiatan lingkungan dan prestasi peserta didik.',
                'author_id'   => $editorId,
                'is_active'   => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);

        // 9. Links (Tautan Sidebar, Portal Siswa, Portal Guru)
        $links = [
            ['title' => 'Disdikbud Provinsi Kalimantan Timur', 'url' => 'https://disdikbud.kaltimprov.go.id', 'group_name' => 'tautan', 'sort_order' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Pemerintah Provinsi Kalimantan Timur', 'url' => 'https://kaltimprov.go.id', 'group_name' => 'tautan', 'sort_order' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Kemendikdasmen RI', 'url' => 'https://www.kemdikbud.go.id', 'group_name' => 'tautan', 'sort_order' => 3, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Portal Rumah Belajar', 'url' => 'https://belajar.kemdikbud.go.id', 'group_name' => 'tautan', 'sort_order' => 4, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Deteksi Dini Perundungan', 'url' => 'https://cerdasberkarakter.kemdikbud.go.id', 'group_name' => 'tautan', 'sort_order' => 5, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Pengumuman Kelulusan', 'url' => 'http://pengumuman.sman9-bpp.sch.id', 'group_name' => 'portal_siswa', 'sort_order' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Portal Ujian Berbasis Komputer (CBT)', 'url' => 'https://portal.sman9-bpp.sch.id', 'group_name' => 'portal_siswa', 'sort_order' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'E-Rapor SMAN 9 Balikpapan', 'url' => 'http://erapor.sman9-bpp.sch.id:8239', 'group_name' => 'portal_guru', 'sort_order' => 1, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['title' => 'Ruang Guru dan Tenaga Kependidikan', 'url' => 'https://guru.kemendikdasmen.go.id', 'group_name' => 'portal_guru', 'sort_order' => 2, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
        ];
        $this->db->table('links')->insertBatch($links);

        // 10. Sample Approved Comments
        $firstPost = $this->db->table('posts')->where('slug', 'pengumuman-daftar-ulang-spmb-2026')->get()->getRow();
        if ($firstPost) {
            $this->db->table('comments')->insertBatch([
                [
                    'post_id'      => $firstPost->id,
                    'author_name'  => 'Budi Santoso',
                    'author_email' => 'budi.ortu@example.com',
                    'content'      => 'Terima kasih atas informasinya, sangat membantu orang tua calon siswa baru untuk mempersiapkan berkas daftar ulang.',
                    'status'       => 'approved',
                    'ip_address'   => '127.0.0.1',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'post_id'      => $firstPost->id,
                    'author_name'  => 'Siti Rahmawati',
                    'author_email' => 'siti.r@example.com',
                    'content'      => 'Alhamdulillah anak saya diterima di SMAN 9 Balikpapan. Sukses terus untuk Botanical Garden Leadership School!',
                    'status'       => 'approved',
                    'ip_address'   => '127.0.0.1',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
            ]);
        }

        // 11. Sample Audit Log
        $this->db->table('audit_logs')->insert([
            'user_id'     => $adminId,
            'username'    => 'admin',
            'action'      => 'SYSTEM_INIT',
            'description' => 'Inisialisasi database dan data awal website SMA Negeri 9 Balikpapan.',
            'ip_address'  => '127.0.0.1',
            'user_agent'  => 'CLI Seeder',
            'created_at'  => $now,
        ]);
    }
}
