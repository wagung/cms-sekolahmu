<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card sman9-card shadow-sm p-3 p-md-4">
                <h4 class="sman9-section-title">Hubungi Kami</h4>
                <p class="small text-muted mb-4">Kirimkan pertanyaan, saran, atau masukan Anda kepada SMA NEGERI 20 BALIKPAPAN melalui formulir berikut.</p>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger small"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>
                <?php if ($errs = session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3"><?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('hubungi-kami') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="full_name" class="form-control" value="<?= esc(old('full_name') ?? '') ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Website / URL (Opsional)</label>
                            <input type="url" name="website" class="form-control" value="<?= esc(old('website') ?? '') ?>" placeholder="https://...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pesan *</label>
                        <textarea name="message" rows="5" class="form-control" required><?= esc(old('message') ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-sman9 px-4"><i class="bi bi-send-fill me-1"></i>Kirim Pesan</button>
                </form>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
