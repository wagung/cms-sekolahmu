# CMS Sekolahmu v1.0.0

Aplikasi web sekolah modern berbasis **CodeIgniter 4** dan **Bootstrap 5.3** dengan pembagian hak akses (**Administrator** & **Pengelola Web**), tampilan responsif adaptif di semua perangkat, editor **TinyMCE**, manajemen menu dinamis, direktori GTK (impor/ekspor Excel & CSV), galeri Foto/Video/Media Sosial, backup aplikasi & database, serta keamanan yang telah diuji.

## Demo / Uji Coba Online
- **Halaman Publik:** https://sekolahmu.myapps.ai.id/
- **Login Portal Admin & Pengelola:** https://sekolahmu.myapps.ai.id/login/

### Akun Login Default (Demo & Seeder)
| Peran | Username | Kata Sandi |
| :--- | :--- | :--- |
| **Administrator** | `admin` | `Admin@SMAN9!2026` |
| **Pengelola Web** | `pengelola` | `Pengelola@2026!` |

> Segera ubah kata sandi bawaan melalui menu **Profil & Sandi** setelah pemasangan di server produksi Anda.

## Persyaratan Sistem
- PHP 8.1+ (diuji pada PHP 8.5 XAMPP) dengan ekstensi `intl`, `mbstring`, `mysqli`, `fileinfo`, `openssl`, `curl`
- MySQL / MariaDB 10.4+
- Apache (`mod_rewrite` aktif) atau Nginx
- Composer

## Instalasi Cepat (XAMPP / Lokal)
1. Clone repositori:
   ```bash
   git clone https://github.com/USERNAME/cms-sekolahmu.git
   cd cms-sekolahmu
   ```
2. Pasang dependensi Composer:
   ```bash
   composer install
   ```
3. Salin file `env` menjadi `.env`, lalu sesuaikan `app.baseURL` dan koneksi database MySQL (`database.default.*`).
4. Buat database MySQL baru (misalnya `cms_sekolahmu`), lalu pilih salah satu cara inisialisasi database:
   - **Cara 1 — Impor langsung di phpMyAdmin / cPanel (Paling Mudah untuk Shared Hosting):**
     Impor file **[database/cms_sekolahmu.sql](database/cms_sekolahmu.sql)** melalui menu **phpMyAdmin → Import** di cPanel.
   - **Cara 2 — Melalui CLI (Lokal / VPS):**
     ```bash
     php spark migrate
     php spark db:seed SchoolSeeder
     php spark db:seed MenuSeeder
     php spark db:seed GtkSeeder
     php spark db:seed SocialPostSeeder
     ```
5. (Opsional) Jalankan **Setup Wizard** melalui `/install` untuk mengisi identitas sekolah baru sekaligus mereset data sampel, lalu **hapus file wizard** setelah selesai.

## Akun Bawaan (Seeder)
| Peran | Username | Kata Sandi |
| :--- | :--- | :--- |
| Administrator | `admin` | `Admin@SMAN9!2026` |
| Pengelola Web | `pengelola` | `Pengelola@2026!` |

> Segera ubah kata sandi bawaan melalui menu **Profil & Sandi** setelah login pertama kali.

## Versi & Riwayat Perubahan
Lihat [CHANGELOG.md](CHANGELOG.md) untuk daftar lengkap fitur pada rilis **v1.0.0**.
