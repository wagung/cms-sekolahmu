<?php
$isAdmin = session()->get('role') === 'admin';
$logoRow = db_connect()->table('settings')->where('setting_key', 'school_logo')->get()->getRowArray();
$adminSchoolLogo = $logoRow['setting_value'] ?? 'assets/img/logo-sman9.svg';
?>
<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Dashboard Pengelola') ?> - CMS Sekolahmu</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sman9-primary:#32642d; --sman9-dark:#224820; --sman9-accent:#fbbc05; }
        body { background-color: #f4f6f4; }
        .admin-sidebar { background-color: var(--sman9-dark); min-height: 100vh; width: 260px; }
        .admin-sidebar .nav-link { color: rgba(255,255,255,0.86); border-radius: 0.4rem; padding: 0.55rem 0.85rem; font-size: 0.9rem; }
        .admin-sidebar .nav-link:hover, .admin-sidebar .nav-link.active { background-color: var(--sman9-primary); color: var(--sman9-accent); font-weight: 600; }
        .admin-section-label { font-size: 0.72rem; letter-spacing: 0.08em; text-transform: uppercase; color: rgba(251,188,5,0.8); padding: 0.75rem 0.85rem 0.25rem; }
        .btn-sman9 { background-color: var(--sman9-dark); color: #fff; border: none; }
        .btn-sman9:hover { background-color: var(--sman9-primary); color: var(--sman9-accent); }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
<div class="d-flex">
    <!-- Desktop Sidebar -->
    <aside class="admin-sidebar d-none d-lg-flex flex-column p-3 text-white flex-shrink-0">
        <a href="<?= base_url('admin/dashboard') ?>" class="d-flex align-items-center text-white text-decoration-none gap-2 pb-3 mb-2 border-bottom border-secondary">
            <img src="<?= base_url($adminSchoolLogo) ?>" width="40" height="40" class="rounded-circle bg-white p-1 object-fit-contain" alt="Logo">
            <div>
                <div class="fw-bold small text-warning">CMS SEKOLAHMU <span class="badge text-bg-warning text-dark ms-1" style="font-size:0.65rem;">v1.0.0</span></div>
                <div style="font-size:0.72rem;" class="text-light opacity-75"><?= $isAdmin ? 'Panel Administrator' : 'Panel Pengelola Web' ?></div>
            </div>
        </a>

        <ul class="nav nav-pills flex-column gap-1 mb-auto">
            <li class="admin-section-label">Konten &amp; Publikasi</li>
            <li><a href="<?= base_url('admin/dashboard') ?>" class="nav-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
            <li><a href="<?= base_url('admin/posts') ?>" class="nav-link <?= ($activeMenu ?? '') === 'posts' ? 'active' : '' ?>"><i class="bi bi-newspaper me-2"></i>Tulisan &amp; Berita</a></li>
            <?php $isGalleryOpen = in_array($activeMenu ?? '', ['gallery', 'gallery_photos', 'gallery_videos', 'gallery_social'], true); ?>
            <li>
                <a class="nav-link d-flex justify-content-between align-items-center <?= $isGalleryOpen ? 'active' : '' ?>" data-bs-toggle="collapse" href="#gallerySubmenu" role="button" aria-expanded="<?= $isGalleryOpen ? 'true' : 'false' ?>" aria-controls="gallerySubmenu">
                    <span><i class="bi bi-images me-2"></i>Kelola Galeri</span>
                    <i class="bi bi-chevron-down small"></i>
                </a>
                <div class="collapse <?= $isGalleryOpen ? 'show' : '' ?>" id="gallerySubmenu">
                    <ul class="nav flex-column ps-3 mt-1 gap-1">
                        <li><a href="<?= base_url('admin/gallery/photos') ?>" class="nav-link py-1 <?= ($activeMenu ?? '') === 'gallery_photos' ? 'active' : '' ?>"><i class="bi bi-image me-2"></i>Galeri Foto</a></li>
                        <li><a href="<?= base_url('admin/gallery/videos') ?>" class="nav-link py-1 <?= ($activeMenu ?? '') === 'gallery_videos' ? 'active' : '' ?>"><i class="bi bi-play-btn me-2"></i>Galeri Video</a></li>
                        <li><a href="<?= base_url('admin/gallery/social') ?>" class="nav-link py-1 <?= ($activeMenu ?? '') === 'gallery_social' ? 'active' : '' ?>"><i class="bi bi-share me-2"></i>Media Sosial</a></li>
                    </ul>
                </div>
            </li>
            <li><a href="<?= base_url('admin/quotes') ?>" class="nav-link <?= ($activeMenu ?? '') === 'quotes' ? 'active' : '' ?>"><i class="bi bi-chat-quote me-2"></i>Kutipan</a></li>
            <li><a href="<?= base_url('admin/comments') ?>" class="nav-link <?= ($activeMenu ?? '') === 'comments' ? 'active' : '' ?>"><i class="bi bi-chat-left-text me-2"></i>Moderasi Komentar</a></li>
            <li><a href="<?= base_url('admin/messages') ?>" class="nav-link <?= ($activeMenu ?? '') === 'messages' ? 'active' : '' ?>"><i class="bi bi-envelope me-2"></i>Pesan &amp; Alumni</a></li>

            <?php if ($isAdmin): ?>
                <li class="admin-section-label mt-2">Khusus Administrator</li>
                <li><a href="<?= base_url('admin/gtk') ?>" class="nav-link <?= ($activeMenu ?? '') === 'gtk' ? 'active' : '' ?>"><i class="bi bi-person-badge-fill me-2"></i>Direktori GTK</a></li>
                <li><a href="<?= base_url('admin/users') ?>" class="nav-link <?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>"><i class="bi bi-people-fill me-2"></i>Manajemen Pengguna</a></li>
                <li><a href="<?= base_url('admin/settings') ?>" class="nav-link <?= ($activeMenu ?? '') === 'settings' ? 'active' : '' ?>"><i class="bi bi-gear-fill me-2"></i>Pengaturan Sekolah</a></li>
                <li><a href="<?= base_url('admin/sliders') ?>" class="nav-link <?= ($activeMenu ?? '') === 'sliders' ? 'active' : '' ?>"><i class="bi bi-sliders me-2"></i>Slider Beranda</a></li>
                <li><a href="<?= base_url('admin/menus') ?>" class="nav-link <?= ($activeMenu ?? '') === 'menus' ? 'active' : '' ?>"><i class="bi bi-menu-button-wide-fill me-2"></i>Manajemen Menu</a></li>
                <li><a href="<?= base_url('admin/links') ?>" class="nav-link <?= ($activeMenu ?? '') === 'links' ? 'active' : '' ?>"><i class="bi bi-link-45deg me-2"></i>Tautan &amp; Portal</a></li>
                <li><a href="<?= base_url('admin/backup') ?>" class="nav-link <?= ($activeMenu ?? '') === 'backup' ? 'active' : '' ?>"><i class="bi bi-cloud-arrow-down-fill me-2"></i>Backup &amp; Arsip</a></li>
                <li><a href="<?= base_url('admin/audit-logs') ?>" class="nav-link <?= ($activeMenu ?? '') === 'audit' ? 'active' : '' ?>"><i class="bi bi-shield-check me-2"></i>Log Audit Keamanan</a></li>
            <?php endif; ?>

            <li class="admin-section-label mt-2">Akun</li>
            <li><a href="<?= base_url('admin/profile') ?>" class="nav-link <?= ($activeMenu ?? '') === 'profile' ? 'active' : '' ?>"><i class="bi bi-person-circle me-2"></i>Profil &amp; Sandi</a></li>
            <li><a href="<?= base_url('/') ?>" target="_blank" class="nav-link"><i class="bi bi-box-arrow-up-right me-2"></i>Lihat Website</a></li>
        </ul>

        <form action="<?= base_url('logout') ?>" method="post" class="mt-3 pt-3 border-top border-secondary">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline-warning btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i>Keluar</button>
        </form>
    </aside>

    <!-- Main Wrapper -->
    <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width:0;">
        <!-- Top Admin Navbar -->
        <nav class="navbar navbar-light bg-white border-bottom px-3 py-2 sticky-top shadow-sm">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-success btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminOffcanvas">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="fw-bold text-success"><?= esc($title ?? 'Dashboard') ?></span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge <?= $isAdmin ? 'text-bg-warning text-dark' : 'text-bg-success' ?>">
                    <i class="bi bi-shield-fill me-1"></i><?= $isAdmin ? 'Administrator' : 'Pengelola Web' ?>
                </span>
                <span class="small fw-semibold d-none d-sm-inline"><?= esc(session()->get('full_name')) ?></span>
            </div>
        </nav>

        <!-- Mobile Offcanvas Sidebar -->
        <div class="offcanvas offcanvas-start text-bg-dark d-lg-none" style="background-color:#224820 !important;" tabindex="-1" id="adminOffcanvas">
            <div class="offcanvas-header border-bottom border-warning">
                <h6 class="offcanvas-title text-warning fw-bold">CMS Sekolahmu</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
            </div>
            <div class="offcanvas-body d-flex flex-column">
                <ul class="nav nav-pills flex-column gap-1 mb-auto">
                    <li><a href="<?= base_url('admin/dashboard') ?>" class="nav-link text-white">Dashboard</a></li>
                    <li><a href="<?= base_url('admin/posts') ?>" class="nav-link text-white">Tulisan &amp; Berita</a></li>
                    <li class="mt-1 small text-warning fw-bold">Kelola Galeri</li>
                    <li><a href="<?= base_url('admin/gallery/photos') ?>" class="nav-link text-white ps-3 py-1">• Galeri Foto</a></li>
                    <li><a href="<?= base_url('admin/gallery/videos') ?>" class="nav-link text-white ps-3 py-1">• Galeri Video</a></li>
                    <li><a href="<?= base_url('admin/gallery/social') ?>" class="nav-link text-white ps-3 py-1">• Media Sosial</a></li>
                    <li><a href="<?= base_url('admin/quotes') ?>" class="nav-link text-white">Kutipan</a></li>
                    <li><a href="<?= base_url('admin/comments') ?>" class="nav-link text-white">Moderasi Komentar</a></li>
                    <li><a href="<?= base_url('admin/messages') ?>" class="nav-link text-white">Pesan &amp; Alumni</a></li>
                    <?php if ($isAdmin): ?>
                        <li class="mt-2 small text-warning fw-bold">Khusus Administrator</li>
                        <li><a href="<?= base_url('admin/gtk') ?>" class="nav-link text-white">Direktori GTK</a></li>
                        <li><a href="<?= base_url('admin/users') ?>" class="nav-link text-white">Manajemen Pengguna</a></li>
                        <li><a href="<?= base_url('admin/settings') ?>" class="nav-link text-white">Pengaturan Sekolah</a></li>
                        <li><a href="<?= base_url('admin/sliders') ?>" class="nav-link text-white">Slider Beranda</a></li>
                        <li><a href="<?= base_url('admin/menus') ?>" class="nav-link text-white">Manajemen Menu</a></li>
                        <li><a href="<?= base_url('admin/links') ?>" class="nav-link text-white">Tautan &amp; Portal</a></li>
                        <li><a href="<?= base_url('admin/backup') ?>" class="nav-link text-white">Backup &amp; Arsip</a></li>
                        <li><a href="<?= base_url('admin/audit-logs') ?>" class="nav-link text-white">Log Audit Keamanan</a></li>
                    <?php endif; ?>
                    <li><a href="<?= base_url('admin/profile') ?>" class="nav-link text-white">Profil &amp; Sandi</a></li>
                </ul>
                <form action="<?= base_url('logout') ?>" method="post" class="mt-3">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-warning btn-sm w-100 fw-bold">Keluar</button>
                </form>
            </div>
        </div>

        <!-- Page Body -->
        <div class="p-3 p-md-4 flex-grow-1">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if ($errs = session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3"><?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
