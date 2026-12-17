<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="mb-3">
                <a href="<?= base_url('galeri-foto') ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-arrow-left me-1"></i>Kembali ke Galeri Foto</a>
            </div>
            <h4 class="sman9-section-title"><?= esc($album['title']) ?></h4>
            <?php if (! empty($album['description'])): ?>
                <p class="text-muted small mb-4"><?= esc($album['description']) ?></p>
            <?php endif; ?>

            <div class="row g-3">
                <?php foreach ($photos as $idx => $ph): ?>
                    <div class="col-12 col-sm-6">
                        <div class="card sman9-card h-100 overflow-hidden">
                            <img src="<?= base_url($ph['image']) ?>" class="card-img-top object-fit-cover" style="height:210px; cursor:pointer;" alt="<?= esc($ph['title']) ?>" data-bs-toggle="modal" data-bs-target="#photoModal<?= $idx ?>">
                            <div class="card-body py-2">
                                <h6 class="fw-bold small mb-1"><?= esc($ph['title']) ?></h6>
                                <p class="small text-muted mb-0"><?= esc($ph['caption']) ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Lightbox Modal -->
                    <div class="modal fade" id="photoModal<?= $idx ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold"><?= esc($ph['title']) ?></h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body text-center p-2">
                                    <img src="<?= base_url($ph['image']) ?>" class="img-fluid rounded" alt="<?= esc($ph['title']) ?>">
                                    <?php if (! empty($ph['caption'])): ?>
                                        <p class="small text-muted mt-2 mb-0"><?= esc($ph['caption']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
