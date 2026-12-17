<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$pg = $pagination ?? ['per_page' => 10, 'current_page' => 1, 'total_pages' => 1, 'total_items' => count($socialPosts), 'start_item' => 1, 'end_item' => count($socialPosts)];
$pageUrl = static function (int $page) use ($query, $platformFilter): string {
    $params = [];
    if (! empty($query)) {
        $params['q'] = $query;
    }
    if (! empty($platformFilter)) {
        $params['platform'] = $platformFilter;
    }
    if ($page > 1) {
        $params['page'] = $page;
    }
    $qs = http_build_query($params);
    return base_url('admin/gallery/social') . ($qs !== '' ? '?' . $qs : '');
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-share-fill me-2"></i>Kelola Galeri Media Sosial</h5>
        <div class="small text-muted">Kelola postingan Instagram, TikTok, Facebook, atau YouTube sekolah yang terbuka di halaman baru saat diklik.</div>
    </div>
    <a href="<?= base_url('galeri-media-sosial') ?>" target="_blank" class="btn btn-sm btn-outline-success">
        <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Halaman Publik
    </a>
</div>

<div class="row g-4">
    <!-- Form Tambah / Edit Media Sosial -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm" id="socialFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="socialFormHeading"><i class="bi bi-share-fill text-success me-2"></i>Tambah Postingan Media Sosial</span>
                <button type="button" id="btnCancelEditSocial" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal Edit
                </button>
            </div>
            <div class="card-body">
                <form id="socialForm" action="<?= base_url('admin/gallery/social') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="socialPlatform" class="form-label small fw-semibold">Platform *</label>
                            <select id="socialPlatform" name="platform" class="form-select form-select-sm" required>
                                <option value="Instagram">Instagram</option>
                                <option value="TikTok">TikTok</option>
                                <option value="Facebook">Facebook</option>
                                <option value="YouTube">YouTube</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="socialDate" class="form-label small fw-semibold">Tanggal Posting</label>
                            <input type="date" id="socialDate" name="posted_at" class="form-control form-control-sm" value="<?= esc(date('Y-m-d')) ?>">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="socialTitle" class="form-label small fw-semibold">Judul Postingan *</label>
                        <input type="text" id="socialTitle" name="title" class="form-control form-control-sm" placeholder="Contoh: Kegiatan Adiwiyata di Instagram" required>
                    </div>
                    <div class="mb-2">
                        <label for="socialUrl" class="form-label small fw-semibold">Tautan / URL Postingan (Dibuka di tab baru) *</label>
                        <input type="url" id="socialUrl" name="post_url" class="form-control form-control-sm" placeholder="https://www.instagram.com/p/... atau https://www.tiktok.com/@..." required>
                    </div>
                    <div class="mb-2">
                        <label for="socialCaption" class="form-label small fw-semibold">Keterangan Singkat</label>
                        <textarea id="socialCaption" name="caption" rows="2" class="form-control form-control-sm" placeholder="Deskripsi singkat konten postingan..."></textarea>
                    </div>
                    <div class="mb-2">
                        <label for="socialThumb" class="form-label small fw-semibold">Gambar Cuplikan / Thumbnail (Opsional, JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" id="socialThumb" name="thumbnail" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="mb-3 d-none" id="socialStatusWrap">
                        <label for="socialIsActive" class="form-label small fw-semibold">Status Tampil</label>
                        <select id="socialIsActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Website)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <button type="submit" id="socialSubmitBtn" class="btn btn-sm btn-sman9 w-100">
                        <i class="bi bi-save me-1"></i>Simpan Postingan Media Sosial
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Postingan Media Sosial + Pencarian + Filter + Paginasi -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-bold">
                        Daftar Postingan
                        <span class="badge text-bg-success ms-1"><?= (int) $pg['total_items'] ?></span>
                    </span>
                    <form method="get" action="<?= base_url('admin/gallery/social') ?>" class="d-flex flex-wrap gap-1">
                        <select name="platform" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                            <option value="">Semua Platform</option>
                            <option value="Instagram" <?= ($platformFilter ?? '') === 'Instagram' ? 'selected' : '' ?>>Instagram</option>
                            <option value="TikTok" <?= ($platformFilter ?? '') === 'TikTok' ? 'selected' : '' ?>>TikTok</option>
                            <option value="Facebook" <?= ($platformFilter ?? '') === 'Facebook' ? 'selected' : '' ?>>Facebook</option>
                            <option value="YouTube" <?= ($platformFilter ?? '') === 'YouTube' ? 'selected' : '' ?>>YouTube</option>
                        </select>
                        <input type="search" name="q" class="form-control form-control-sm" style="width:170px;" value="<?= esc($query ?? '') ?>" placeholder="Cari judul / caption...">
                        <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-search"></i></button>
                        <?php if (! empty($query) || ! empty($platformFilter)): ?>
                            <a href="<?= base_url('admin/gallery/social') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="list-group list-group-flush small">
                <?php if (empty($socialPosts)): ?>
                    <div class="list-group-item text-muted text-center py-4">Tidak ada postingan media sosial yang ditemukan.</div>
                <?php else: foreach ($socialPosts as $sp): ?>
                    <?php
                    $platBadge = match ($sp['platform']) {
                        'Instagram' => 'text-bg-danger',
                        'TikTok'    => 'text-bg-dark',
                        'Facebook'  => 'text-bg-primary',
                        default     => 'text-bg-secondary',
                    };
                    ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <img src="<?= base_url($sp['thumbnail'] ?: 'assets/img/news-default.svg') ?>" alt="" width="64" height="48" class="rounded object-fit-cover border flex-shrink-0">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <span class="badge <?= $platBadge ?>"><?= esc($sp['platform']) ?></span>
                                <?php if ((int) $sp['is_active'] === 0): ?>
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                                <span class="text-muted" style="font-size:0.75rem;"><i class="bi bi-calendar-event me-1"></i><?= esc($sp['posted_at'] ? date('d M Y', strtotime($sp['posted_at'])) : '-') ?></span>
                            </div>
                            <div class="fw-semibold text-truncate"><?= esc($sp['title']) ?></div>
                            <a href="<?= esc($sp['post_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-truncate d-block text-success text-decoration-none" style="font-size:0.76rem;">
                                <i class="bi bi-box-arrow-up-right me-1"></i><?= esc($sp['post_url']) ?>
                            </a>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary btn-edit-social"
                                data-id="<?= (int) $sp['id'] ?>"
                                data-platform="<?= esc($sp['platform'], 'attr') ?>"
                                data-title="<?= esc($sp['title'], 'attr') ?>"
                                data-url="<?= esc($sp['post_url'], 'attr') ?>"
                                data-caption="<?= esc($sp['caption'] ?? '', 'attr') ?>"
                                data-date="<?= esc($sp['posted_at'] ?? '', 'attr') ?>"
                                data-active="<?= (int) $sp['is_active'] ?>"
                                title="Edit Postingan">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('admin/gallery/social/delete/' . (int) $sp['id']) ?>" method="post" onsubmit="return confirm('Hapus postingan media sosial ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <?php if ($pg['total_items'] > 0): ?>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                    <div class="small text-muted">Menampilkan <strong><?= (int) $pg['start_item'] ?>–<?= (int) $pg['end_item'] ?></strong> dari <strong><?= (int) $pg['total_items'] ?></strong> postingan</div>
                    <?php if ($pg['total_pages'] > 1): ?>
                        <nav aria-label="Paginasi Media Sosial">
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item <?= $pg['current_page'] <= 1 ? 'disabled' : '' ?>">
                                    <a class="page-link text-success" href="<?= esc($pageUrl(max(1, $pg['current_page'] - 1))) ?>">&laquo;</a>
                                </li>
                                <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
                                    <li class="page-item <?= $i === $pg['current_page'] ? 'active' : '' ?>">
                                        <a class="page-link <?= $i === $pg['current_page'] ? 'bg-success border-success text-white' : 'text-success' ?>" href="<?= esc($pageUrl($i)) ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                                <li class="page-item <?= $pg['current_page'] >= $pg['total_pages'] ? 'disabled' : '' ?>">
                                    <a class="page-link text-success" href="<?= esc($pageUrl(min($pg['total_pages'], $pg['current_page'] + 1))) ?>">&raquo;</a>
                                </li>
                            </ul>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const socialForm = document.getElementById('socialForm');
    const socialHeading = document.getElementById('socialFormHeading');
    const socialSubmitBtn = document.getElementById('socialSubmitBtn');
    const btnCancelSocial = document.getElementById('btnCancelEditSocial');
    const socialStatusWrap = document.getElementById('socialStatusWrap');
    const socialCreateUrl = '<?= base_url('admin/gallery/social') ?>';
    const socialUpdateBaseUrl = '<?= base_url('admin/gallery/social/update') ?>';

    function resetSocialForm() {
        socialForm.action = socialCreateUrl;
        socialForm.reset();
        socialHeading.innerHTML = '<i class="bi bi-share-fill text-success me-2"></i>Tambah Postingan Media Sosial';
        socialSubmitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Postingan Media Sosial';
        btnCancelSocial.classList.add('d-none');
        socialStatusWrap.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-social').forEach(btn => {
        btn.addEventListener('click', function () {
            socialForm.action = socialUpdateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('socialPlatform').value = this.dataset.platform || 'Instagram';
            document.getElementById('socialTitle').value = this.dataset.title || '';
            document.getElementById('socialUrl').value = this.dataset.url || '';
            document.getElementById('socialCaption').value = this.dataset.caption || '';
            document.getElementById('socialDate').value = this.dataset.date || '';
            document.getElementById('socialIsActive').value = this.dataset.active === '0' ? '0' : '1';

            socialHeading.innerHTML = '<i class="bi bi-pencil-square text-primary me-2"></i>Edit Postingan Media Sosial';
            socialSubmitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancelSocial.classList.remove('d-none');
            socialStatusWrap.classList.remove('d-none');
            document.getElementById('socialFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('socialTitle').focus();
        });
    });

    btnCancelSocial?.addEventListener('click', resetSocialForm);
});
</script>
<?= $this->endSection() ?>
