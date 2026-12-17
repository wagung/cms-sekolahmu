<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'SMA Negeri 9 Balikpapan') ?></title>
    <meta name="description" content="<?= esc($settings['school_tagline'] ?? 'Website Resmi Sekolah') ?>">
    <meta name="generator" content="CMS Sekolahmu">
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/sman9.css') ?>" rel="stylesheet">
</head>
<body>

<!-- Top Bar -->
<header class="sman9-topbar py-3">
    <div class="container">
        <div class="row align-items-center g-3">
            <div class="col-12 col-lg-7">
                <a href="<?= base_url('/') ?>" class="d-flex align-items-center text-decoration-none gap-3">
                    <img src="<?= base_url($settings['school_logo'] ?? 'assets/img/logo-sman9.svg') ?>" alt="Logo Sekolah" width="68" height="68" class="rounded-circle bg-white p-1 shadow-sm flex-shrink-0">
                    <div>
                        <div class="sman9-brand-title text-uppercase"><?= esc($settings['school_name'] ?? 'SMA NEGERI 9 BALIKPAPAN') ?></div>
                        <div class="sman9-brand-tagline"><?= esc($settings['school_tagline'] ?? "Where Tomorrow's Leaders Come Together") ?></div>
                    </div>
                </a>
            </div>
            <div class="col-12 col-lg-5">
                <div class="d-flex flex-wrap align-items-center justify-content-lg-end gap-3 small">
                    <a href="mailto:<?= esc($settings['school_email'] ?? '') ?>" class="sman9-topbar-link">
                        <i class="bi bi-envelope-fill me-1"></i><?= esc($settings['school_email'] ?? 'taruna.adiwiyata@gmail.com') ?>
                    </a>
                    <span class="sman9-topbar-link">
                        <i class="bi bi-telephone-fill me-1"></i><?= esc($settings['school_phone'] ?? '(0542) 860099') ?>
                    </span>
                    <a href="<?= base_url('feed') ?>" class="sman9-topbar-link" title="RSS Feed">
                        <i class="bi bi-rss-fill me-1"></i>RSS
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-light py-0 px-2" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="bi bi-search me-1"></i>Pencarian
                    </button>
                    <button type="button" id="themeToggle" class="btn btn-sm btn-outline-warning py-0 px-2" title="Ganti Mode Terang/Gelap" aria-label="Ganti Tema">
                        <i class="bi bi-moon-stars-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sticky Responsive Navigation Bar (Bootstrap 5.3 + Offcanvas Mobile) -->
<nav class="navbar navbar-expand-lg navbar-dark sman9-navbar sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-lg-none fw-bold text-warning small" href="<?= base_url('/') ?>">
            <i class="bi bi-house-door-fill me-1"></i>MENU SEKOLAH
        </a>
        <button class="navbar-toggler border-warning" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavbar" aria-controls="mobileNavbar" aria-label="Buka Navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-start text-bg-dark" style="background-color:#224820 !important;" tabindex="-1" id="mobileNavbar" aria-labelledby="mobileNavbarLabel">
            <div class="offcanvas-header border-bottom border-warning">
                <h5 class="offcanvas-title text-warning fw-bold" id="mobileNavbarLabel">Navigasi Utama</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body">
                <?php
                $currentUri = trim(uri_string(), '/');
                $resolveMenuHref = static function (string $url): string {
                    if ($url === '#' || preg_match('#^https?://#i', $url)) {
                        return $url;
                    }
                    return $url === '/' ? base_url('/') : base_url(ltrim($url, '/'));
                };
                ?>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-wrap">
                    <?php foreach (($navMenus ?? []) as $m): ?>
                        <?php
                        $children   = $m['children'] ?? [];
                        $menuPath   = trim((string) $m['url'], '/');
                        $isHomeIcon = ($m['url'] === '/' && ! empty($m['icon']));
                        $isActive   = ($m['url'] === '/' && $currentUri === '') || ($menuPath !== '' && $menuPath !== '#' && $currentUri === $menuPath);
                        if (! $isActive && ! empty($children)) {
                            foreach ($children as $ch) {
                                if (trim((string) $ch['url'], '/') === $currentUri && $currentUri !== '') {
                                    $isActive = true;
                                    break;
                                }
                            }
                        }
                        ?>
                        <?php if (! empty($children)): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?= $isActive ? 'active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <?php if (! empty($m['icon'])): ?><i class="bi <?= esc($m['icon']) ?> me-1"></i><?php endif; ?>
                                    <?= esc($m['title']) ?>
                                </a>
                                <ul class="dropdown-menu">
                                    <?php foreach ($children as $ch): ?>
                                        <?php
                                        $chHref   = $resolveMenuHref((string) $ch['url']);
                                        $chBlank  = ($ch['target'] === '_blank');
                                        ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= esc($chHref) ?>"<?= $chBlank ? ' target="_blank" rel="noopener noreferrer"' : '' ?>>
                                                <?php if (! empty($ch['icon'])): ?><i class="bi <?= esc($ch['icon']) ?> me-2"></i><?php endif; ?>
                                                <?= esc($ch['title']) ?>
                                                <?php if ($chBlank): ?><i class="bi bi-box-arrow-up-right ms-1 small"></i><?php endif; ?>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php else: ?>
                            <?php
                            $mHref  = $resolveMenuHref((string) $m['url']);
                            $mBlank = ($m['target'] === '_blank');
                            ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $isActive ? 'active' : '' ?>" href="<?= esc($mHref) ?>"<?= $mBlank ? ' target="_blank" rel="noopener noreferrer"' : '' ?> title="<?= esc($m['title']) ?>">
                                    <?php if ($isHomeIcon): ?>
                                        <i class="bi <?= esc($m['icon']) ?>"></i><span class="d-lg-none ms-2"><?= esc($m['title']) ?></span>
                                    <?php else: ?>
                                        <?php if (! empty($m['icon'])): ?><i class="bi <?= esc($m['icon']) ?> me-1"></i><?php endif; ?>
                                        <?= esc($m['title']) ?>
                                        <?php if ($mBlank): ?><i class="bi bi-box-arrow-up-right ms-1 small"></i><?php endif; ?>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content Slot -->
<main class="py-4">
    <?= $this->renderSection('content') ?>
</main>

<!-- Primary Footer -->
<footer class="sman9-footer pt-5 pb-4 mt-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <h5>Hubungi Kami</h5>
                <p class="fw-bold mb-1"><?= esc($settings['school_name'] ?? 'SMA NEGERI 9 BALIKPAPAN') ?></p>
                <p class="small mb-2"><i class="bi bi-geo-alt-fill text-warning me-2"></i><?= esc($settings['school_address'] ?? '') ?></p>
                <p class="small mb-2"><i class="bi bi-telephone-fill text-warning me-2"></i><?= esc($settings['school_phone'] ?? '') ?></p>
                <p class="small mb-0"><i class="bi bi-envelope-fill text-warning me-2"></i><?= esc($settings['school_email'] ?? '') ?></p>
            </div>
            <div class="col-12 col-md-4">
                <h5>Tags Populer</h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (($tags ?? []) as $t): ?>
                        <a href="<?= base_url('tag/' . urlencode($t)) ?>" class="badge rounded-pill text-bg-dark border border-warning px-3 py-2 text-decoration-none">
                            #<?= esc($t) ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <h5>Ikuti Kami</h5>
                <p class="small mb-3">Dapatkan informasi kegiatan, pengumuman akademik, dan prestasi sekolah melalui kanal resmi kami.</p>
                <div class="d-flex gap-2">
                    <a href="<?= esc($settings['social_facebook'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-warning btn-sm"><i class="bi bi-facebook"></i></a>
                    <a href="<?= esc($settings['social_instagram'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-warning btn-sm"><i class="bi bi-instagram"></i></a>
                    <a href="<?= esc($settings['social_youtube'] ?? '#') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-warning btn-sm"><i class="bi bi-youtube"></i></a>
                    <a href="<?= base_url('feed') ?>" class="btn btn-outline-warning btn-sm"><i class="bi bi-rss-fill"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Secondary Copyright Footer -->
<div class="sman9-footer-bottom py-3">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 text-center text-md-start">
        <div><?= esc($settings['footer_copyright'] ?? 'Copyright © 2020 - 2026 SMA NEGERI 9 BALIKPAPAN. All rights reserved.') ?></div>
        <div>Powered by <span class="text-warning fw-semibold">CMS Sekolahmu v1.0.0</span></div>
    </div>
</div>

<!-- Back to Top Button -->
<button type="button" id="btnBackToTop" aria-label="Kembali ke atas" title="Kembali ke atas">
    <i class="bi bi-arrow-up fs-5 fw-bold"></i>
</button>

<!-- Fullscreen Search Modal -->
<div class="modal fade sman9-search-modal" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content text-white p-4">
            <div class="modal-header border-0 pb-1">
                <h5 class="modal-title text-warning fw-bold" id="searchModalLabel"><i class="bi bi-search me-2"></i>Pencarian Berita &amp; Informasi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('cari') ?>" method="get">
                    <div class="input-group input-group-lg">
                        <input type="search" name="q" class="form-control" placeholder="Masukkan kata kunci pencarian..." required autofocus>
                        <button class="btn btn-sman9-accent px-4" type="submit">CARI</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Back to top button
    const btnTop = document.getElementById('btnBackToTop');
    window.addEventListener('scroll', () => {
        btnTop.style.display = window.scrollY > 280 ? 'flex' : 'none';
    });
    btnTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // Bootstrap 5.3 Color Mode Toggle (Light / Dark)
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('sman9_theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
    themeToggle.innerHTML = savedTheme === 'dark' ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';
    themeToggle.addEventListener('click', () => {
        const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-bs-theme', next);
        localStorage.setItem('sman9_theme', next);
        themeToggle.innerHTML = next === 'dark' ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars-fill"></i>';
    });
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
