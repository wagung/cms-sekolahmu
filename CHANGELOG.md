# Changelog — CMS Sekolahmu

Semua perubahan penting pada proyek **CMS Sekolahmu** dicatat pada berkas ini.

## [1.0.0] - 2026-12-17
### Rilis Perdana (Initial Stable Release)
- **Framework & UI Modern:** Dibangun dengan **CodeIgniter 4.7** dan **Bootstrap 5.3** (responsif di desktop/tablet/mobile, mendukung *Dark/Light Mode* dan *Offcanvas Navigation*).
- **Pembagian Hak Akses (RBAC):**
  - **Administrator (`admin`):** Akses penuh ke konten, manajemen pengguna, pengaturan sekolah, logo & foto kepala sekolah, manajemen menu dinamis, slider beranda, tautan & portal, direktori GTK, backup aplikasi & database, serta log audit keamanan.
  - **Pengelola Web Biasa (`editor`):** Akses terbatasi untuk mengelola tulisan/berita miliknya, galeri foto/video/media sosial, kutipan, moderasi komentar, pesan masuk, dan profil sendiri (diblokir `403 Forbidden` dari fitur sistem Administrator).
- **Manajemen Konten & Editor TinyMCE 7.6:**
  - Editor WYSIWYG **TinyMCE** (GPL, tanpa API key) dengan dukungan unggah gambar, tabel, *embed* aman Google Drive/Docs/YouTube/Canva, **Tab Pratinjau Langsung**, **Modal Pratinjau Layar Penuh**, pengaturan tanggal/bulan/tahun pelaksanaan, opsi sembunyikan thumbnail, serta pencarian & paginasi (10/halaman).
- **Halaman Depan Dinamis:**
  - Hero Slider (dengan fitur edit & opsi sembunyikan judul/keterangan), Ticker Kutipan, **Tulisan Terbaru** terintegrasi dengan filter jenis galeri (Berita, Galeri Foto, Galeri Video, Media Sosial) urut tanggal terbaru paling atas, serta pengaturan batasan & paginasi per halaman.
  - Sidebar dinamis: Sambutan Kepala Sekolah, Tautan, Arsip Bulanan, Paling Dikomentari, dan Berlangganan Newsletter.
- **Galeri Terpisah (Submenu Admin & Publik):**
  - **Galeri Foto:** Album foto, edit album, multi-upload foto, edit judul & caption tiap foto, jadikan sampul, pencarian & paginasi.
  - **Galeri Video:** Tambah & edit video YouTube dengan tanggal kegiatan, pencarian & paginasi.
  - **Galeri Media Sosial:** Postingan Instagram, TikTok, Facebook, dan YouTube yang langsung membuka tautan asli di tab baru.
- **Direktori Guru & Tenaga Kependidikan (GTK):**
  - Menggunakan **NIK sebagai Primary Key** internal (tidak ditampilkan di sisi publik demi privasi), form dinamis Mata Pelajaran (Guru) / Jenis Tenaga Kependidikan, serta **Impor & Ekspor Excel (`.xlsx`/`.xls`) dan `.csv`**.
- **Manajemen Menu Navigasi Dinamis:**
  - Tambah, edit, urutkan, **sembunyikan (`hidden`)**, dan **nonaktifkan (`inactive`)** menu utama maupun submenu (*Profil, Visi dan Misi, Direktori GTK, Galeri, Hubungi Kami*, dll.).
- **Backup Aplikasi & Database:**
  - Backup Database (`.sql`), Backup Konten & Media, serta Backup Penuh (Aplikasi + Database + Konten) tersimpan privat di `writable/backups/` dengan proteksi anti *path traversal*.
- **Setup Wizard 5 Langkah (`/install`):**
  - Panduan konfigurasi awal identitas sekolah, logo, alamat, kepala sekolah, sambutan, dan visi-misi, lengkap dengan tombol hapus otomatis (*self-destruct*) demi keamanan setelah selesai.
- **Keamanan Teruji (57/57 PASS):**
  - Proteksi CSRF global, XSS sanitization (`HtmlSanitizer` + escaping), SQL Injection (Query Builder parameter binding), Security Headers (CSP, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`), *session regeneration*, *brute-force rate limiting* (`HTTP 429`), dan pencatatan `AuditLogger`.
