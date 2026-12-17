<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card sman9-card shadow-sm p-3 p-md-4">
                <h4 class="sman9-section-title">Pendaftaran Alumni &amp; Anggota Botanical Library</h4>
                <p class="small text-muted mb-4">Silakan lengkapi formulir di bawah ini untuk terhubung dalam database alumni SMA NEGERI 20 BALIKPAPAN.</p>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success small"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if ($errs = session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3"><?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('pendaftaran-alumni') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap *</label>
                            <input type="text" name="full_name" class="form-control" value="<?= esc(old('full_name') ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">NIS / NISN</label>
                            <input type="text" name="nis" class="form-control" value="<?= esc(old('nis') ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jenis Kelamin *</label>
                            <select name="gender" class="form-select" required>
                                <option value="L" <?= old('gender') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="P" <?= old('gender') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tempat Lahir *</label>
                            <input type="text" name="birth_place" class="form-control" value="<?= esc(old('birth_place') ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tanggal Lahir *</label>
                            <input type="date" name="birth_date" class="form-control" value="<?= esc(old('birth_date') ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tahun Lulus *</label>
                            <input type="number" name="graduation_year" class="form-control" min="1990" max="2030" value="<?= esc(old('graduation_year') ?? date('Y')) ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">No. Telepon / WA *</label>
                            <input type="text" name="phone" class="form-control" value="<?= esc(old('phone') ?? '') ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="email" class="form-control" value="<?= esc(old('email') ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap *</label>
                            <textarea name="address" rows="2" class="form-control" required><?= esc(old('address') ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Aktivitas / Pekerjaan / Kuliah Saat Ini</label>
                            <input type="text" name="current_activity" class="form-control" value="<?= esc(old('current_activity') ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pas Foto (JPG/PNG, Maks. 1 MB)</label>
                            <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sman9 px-4"><i class="bi bi-check2-circle me-1"></i>Kirim Pendaftaran</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
