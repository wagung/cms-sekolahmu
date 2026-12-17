<?php use App\Libraries\SchoolData; ?>
<aside class="d-flex flex-column gap-4">

    <!-- Sambutan Kepala Sekolah -->
    <?php if (empty($hidePrincipalCard)): ?>
    <div class="card sman9-sidebar-card shadow-sm overflow-hidden">
        <img src="<?= base_url($settings['principal_photo'] ?? 'assets/img/kepala-sekolah.svg') ?>" alt="<?= esc($settings['principal_name'] ?? 'Kepala Sekolah') ?>" class="card-img-top img-fluid w-100" style="height:auto; display:block;">
        <div class="card-body">
            <div class="text-center mb-2">
                <h6 class="fw-bold mb-0"><?= esc($settings['principal_name'] ?? 'Hj. Dayang Suriani, M.Pd., M.MPd.') ?></h6>
                <div class="small text-muted">- <?= esc($settings['principal_title'] ?? 'Kepala Sekolah') ?> -</div>
            </div>
            <p class="card-text small mb-3"><?= esc($settings['principal_excerpt'] ?? '') ?></p>
            <div class="d-grid">
                <a href="<?= base_url('sambutan-kepala-sekolah') ?>" class="btn btn-sm btn-sman9">
                    Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Tautan -->
    <div class="card sman9-sidebar-card shadow-sm">
        <div class="card-body">
            <h5 class="sman9-section-title">Tautan</h5>
            <div class="list-group list-group-flush">
                <?php foreach (($links['tautan'] ?? []) as $lk): ?>
                    <a href="<?= esc($lk['url']) ?>" target="_blank" rel="noopener noreferrer" class="list-group-item list-group-item-action px-1 d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-link-45deg text-success me-1"></i><?= esc($lk['title']) ?></span>
                        <i class="bi bi-box-arrow-up-right small text-muted"></i>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Arsip Bulanan -->
    <div class="card sman9-sidebar-card shadow-sm">
        <div class="card-body">
            <h5 class="sman9-section-title">Arsip Berita</h5>
            <div class="list-group list-group-flush">
                <?php if (! empty($archives)): ?>
                    <?php foreach ($archives as $ar): ?>
                        <a href="<?= base_url('arsip/' . (int) $ar['yr'] . '/' . (int) $ar['mo']) ?>" class="list-group-item list-group-item-action px-1 d-flex justify-content-between align-items-center">
                            <span><i class="bi bi-calendar3 text-success me-2"></i><?= esc(SchoolData::indonesianMonth((int) $ar['mo']) . ' ' . $ar['yr']) ?></span>
                            <span class="badge badge-sman9 rounded-pill"><?= (int) $ar['total'] ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-muted small">Belum ada arsip.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Paling Dikomentari / Populer -->
    <div class="card sman9-sidebar-card shadow-sm">
        <div class="card-body">
            <h5 class="sman9-section-title">Paling Dikomentari</h5>
            <div class="list-group list-group-flush">
                <?php foreach (($popularPosts ?? []) as $pp): ?>
                    <a href="<?= base_url('read/' . $pp['slug']) ?>" class="list-group-item list-group-item-action px-1">
                        <div class="fw-semibold small mb-1"><?= esc($pp['title']) ?></div>
                        <div class="text-muted" style="font-size:0.76rem;">
                            <i class="bi bi-eye me-1"></i><?= number_format((int) $pp['views']) ?>x dibaca
                            &bull; <i class="bi bi-chat-dots ms-1 me-1"></i><?= (int) $pp['comment_count'] ?> komentar
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Berlangganan Newsletter -->
    <div class="card sman9-sidebar-card shadow-sm">
        <div class="card-body">
            <h5 class="sman9-section-title">Berlangganan</h5>
            <p class="small text-muted mb-2">Dapatkan pengumuman &amp; berita terbaru langsung ke email Anda.</p>
            <?php if (session()->getFlashdata('sub_success')): ?>
                <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('sub_success')) ?></div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('sub_error')): ?>
                <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('sub_error')) ?></div>
            <?php endif; ?>
            <form action="<?= base_url('berlangganan') ?>" method="post">
                <?= csrf_field() ?>
                <div class="input-group">
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="Email Address..." required>
                    <button class="btn btn-sman9 btn-sm px-3" type="submit" title="Berlangganan">
                        <i class="bi bi-envelope-check-fill"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

</aside>
