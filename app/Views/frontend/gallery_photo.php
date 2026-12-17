<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <h4 class="sman9-section-title">Galeri Foto Sekolah</h4>
            <?php if (empty($albums)): ?>
                <div class="alert alert-info">Belum ada album foto.</div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach ($albums as $album): ?>
                        <div class="col-12 col-md-6">
                            <div class="card sman9-card h-100 overflow-hidden">
                                <img src="<?= base_url($album['cover_image'] ?: 'assets/img/slider-2.svg') ?>" class="card-img-top object-fit-cover" style="height:200px;" alt="<?= esc($album['title']) ?>">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="fw-bold"><?= esc($album['title']) ?></h6>
                                    <p class="small text-muted flex-grow-1"><?= esc($album['description']) ?></p>
                                    <a href="<?= base_url('galeri-foto/' . $album['slug']) ?>" class="btn btn-sm btn-sman9 align-self-start">
                                        <i class="bi bi-images me-1"></i>Buka Album
                                    </a>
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
