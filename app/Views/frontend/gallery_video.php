<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <h4 class="sman9-section-title">Galeri Video</h4>
            <?php if (empty($videos)): ?>
                <div class="alert alert-info">Belum ada video yang dipublikasikan.</div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($videos as $vid): ?>
                        <div class="col-12 col-md-6">
                            <div class="card sman9-card h-100 overflow-hidden">
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($vid['youtube_id']) ?>" title="<?= esc($vid['title']) ?>" allowfullscreen loading="lazy"></iframe>
                                </div>
                                <div class="card-body">
                                    <h6 class="fw-bold small mb-1"><?= esc($vid['title']) ?></h6>
                                    <p class="small text-muted mb-0"><?= esc($vid['description']) ?></p>
                                </div>
                            </div>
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
