<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <h4 class="sman9-section-title">Galeri Media Sosial Sekolah</h4>
            <p class="small text-muted mb-3">Kumpulan postingan resmi Instagram, TikTok, dan media sosial sekolah. Klik pada kartu postingan untuk membuka langsung di halaman baru.</p>

            <!-- Filter Platform -->
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="<?= base_url('galeri-media-sosial') ?>" class="btn btn-sm <?= ($platform ?? '') === '' ? 'btn-sman9' : 'btn-outline-success' ?>">
                    Semua (<?= (int) ($counts['all'] ?? 0) ?>)
                </a>
                <a href="<?= base_url('galeri-media-sosial?platform=Instagram') ?>" class="btn btn-sm <?= ($platform ?? '') === 'Instagram' ? 'btn-danger' : 'btn-outline-danger' ?>">
                    <i class="bi bi-instagram me-1"></i>Instagram (<?= (int) ($counts['Instagram'] ?? 0) ?>)
                </a>
                <a href="<?= base_url('galeri-media-sosial?platform=TikTok') ?>" class="btn btn-sm <?= ($platform ?? '') === 'TikTok' ? 'btn-dark' : 'btn-outline-dark' ?>">
                    <i class="bi bi-tiktok me-1"></i>TikTok (<?= (int) ($counts['TikTok'] ?? 0) ?>)
                </a>
            </div>

            <?php if (empty($socialPosts)): ?>
                <div class="alert alert-info small">Belum ada postingan media sosial pada kategori ini.</div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($socialPosts as $sp): ?>
                        <?php
                        $isIg = $sp['platform'] === 'Instagram';
                        $isTt = $sp['platform'] === 'TikTok';
                        $badgeStyle = $isIg
                            ? 'background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color:#fff;'
                            : ($isTt ? 'background:#111111; color:#fff;' : 'background:#32642d; color:#fff;');
                        $iconClass = $isIg ? 'bi-instagram' : ($isTt ? 'bi-tiktok' : ($sp['platform'] === 'Facebook' ? 'bi-facebook' : 'bi-youtube'));
                        ?>
                        <div class="col-12 col-md-6">
                            <a href="<?= esc($sp['post_url']) ?>" target="_blank" rel="noopener noreferrer" class="card sman9-card h-100 overflow-hidden text-decoration-none text-reset d-flex flex-column shadow-sm">
                                <div class="position-relative">
                                    <img src="<?= base_url($sp['thumbnail'] ?: 'assets/img/news-default.svg') ?>" class="card-img-top object-fit-cover" style="height:200px;" alt="<?= esc($sp['title']) ?>">
                                    <span class="badge position-absolute top-0 start-0 m-2 px-2 py-1 shadow-sm" style="<?= $badgeStyle ?>">
                                        <i class="bi <?= $iconClass ?> me-1"></i><?= esc($sp['platform']) ?>
                                    </span>
                                    <span class="badge text-bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka di <?= esc($sp['platform']) ?>
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="fw-bold mb-2"><?= esc($sp['title']) ?></h6>
                                    <?php if (! empty($sp['caption'])): ?>
                                        <p class="small text-muted flex-grow-1 mb-2"><?= esc($sp['caption']) ?></p>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                                        <span class="text-muted">
                                            <i class="bi bi-calendar-event me-1"></i><?= esc($sp['posted_at'] ? date('d M Y', strtotime($sp['posted_at'])) : '-') ?>
                                        </span>
                                        <span class="text-success fw-semibold">
                                            Kunjungi <i class="bi bi-box-arrow-up-right ms-1"></i>
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
