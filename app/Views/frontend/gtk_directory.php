<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <h4 class="sman9-section-title">Direktori Guru dan Tenaga Kependidikan</h4>

            <!-- Filter Tabs & Search -->
            <div class="card sman9-card shadow-sm mb-4">
                <div class="card-body py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="btn-group btn-group-sm" role="group" aria-label="Filter Jenis GTK">
                            <a href="<?= base_url('direktori-guru-dan-tenaga-kependidikan') ?>" class="btn <?= ($typeFilter ?? '') === '' ? 'btn-sman9' : 'btn-outline-success' ?>">
                                Semua (<?= (int) ($totalGuru + $totalTendik) ?>)
                            </a>
                            <a href="<?= base_url('direktori-guru-dan-tenaga-kependidikan?jenis=Guru') ?>" class="btn <?= ($typeFilter ?? '') === 'Guru' ? 'btn-sman9' : 'btn-outline-success' ?>">
                                Guru (<?= (int) $totalGuru ?>)
                            </a>
                            <a href="<?= base_url('direktori-guru-dan-tenaga-kependidikan?jenis=' . urlencode('Tenaga Kependidikan')) ?>" class="btn <?= ($typeFilter ?? '') === 'Tenaga Kependidikan' ? 'btn-sman9' : 'btn-outline-success' ?>">
                                Tenaga Kependidikan (<?= (int) $totalTendik ?>)
                            </a>
                        </div>

                        <form method="get" action="<?= base_url('direktori-guru-dan-tenaga-kependidikan') ?>" class="d-flex gap-1">
                            <?php if (! empty($typeFilter)): ?>
                                <input type="hidden" name="jenis" value="<?= esc($typeFilter) ?>">
                            <?php endif; ?>
                            <input type="search" name="q" class="form-control form-control-sm" value="<?= esc($query ?? '') ?>" placeholder="Cari nama / mapel...">
                            <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 2-Column Card Grid ala Direktori GTK -->
            <?php if (empty($gtkList)): ?>
                <div class="alert alert-info small">Data Guru atau Tenaga Kependidikan tidak ditemukan.</div>
            <?php else: ?>
                <div class="row row-cols-1 row-cols-md-2 g-3">
                    <?php foreach ($gtkList as $g): ?>
                        <?php
                        $photoSrc = ! empty($g['photo'])
                            ? base_url($g['photo'])
                            : base_url($g['gender'] === 'P' ? 'assets/img/avatar-female.svg' : 'assets/img/avatar-male.svg');
                        $isGuru = ($g['gtk_type'] === 'Guru');
                        ?>
                        <div class="col">
                            <div class="card sman9-card h-100 shadow-sm overflow-hidden">
                                <div class="row g-0 h-100">
                                    <div class="col-4 bg-body-tertiary d-flex align-items-stretch">
                                        <img src="<?= $photoSrc ?>" alt="<?= esc($g['full_name']) ?>" class="w-100 h-100 object-fit-cover" style="min-height:155px;">
                                    </div>
                                    <div class="col-8">
                                        <div class="card-body p-3 d-flex flex-column h-100">
                                            <div class="mb-1">
                                                <span class="badge <?= $isGuru ? 'text-bg-success' : 'text-bg-warning text-dark' ?>" style="font-size:0.72rem;">
                                                    <?= esc($g['gtk_type']) ?>
                                                </span>
                                            </div>
                                            <h6 class="fw-bold mb-2" style="font-size:0.95rem;"><?= esc($g['full_name']) ?></h6>
                                            <dl class="row mb-0 small text-muted" style="font-size:0.8rem;">
                                                <dt class="col-5 fw-semibold text-body-secondary">Jenis Kelamin</dt>
                                                <dd class="col-7 mb-1"><?= $g['gender'] === 'P' ? 'Perempuan' : 'Laki-laki' ?></dd>

                                                <dt class="col-5 fw-semibold text-body-secondary">Jenis GTK</dt>
                                                <dd class="col-7 mb-1"><?= esc($g['gtk_type']) ?></dd>

                                                <dt class="col-5 fw-semibold text-body-secondary"><?= $isGuru ? 'Mata Pelajaran' : 'Bidang / Tugas' ?></dt>
                                                <dd class="col-7 mb-0 fw-semibold text-success"><?= esc($g['subject_or_role'] ?: '-') ?></dd>
                                            </dl>
                                        </div>
                                    </div>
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
