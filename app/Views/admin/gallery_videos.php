<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$pg = $pagination ?? ['per_page' => 10, 'current_page' => 1, 'total_pages' => 1, 'total_items' => count($videos), 'start_item' => 1, 'end_item' => count($videos)];
$pageUrl = static function (int $page) use ($query, $statusFilter): string {
    $params = [];
    if (! empty($query)) {
        $params['q'] = $query;
    }
    if ($statusFilter !== '' && $statusFilter !== null) {
        $params['status'] = $statusFilter;
    }
    if ($page > 1) {
        $params['page'] = $page;
    }
    $qs = http_build_query($params);
    return base_url('admin/gallery/videos') . ($qs !== '' ? '?' . $qs : '');
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-play-btn-fill me-2"></i>Kelola Galeri Video YouTube</h5>
        <div class="small text-muted">Tambahkan, ubah, atau atur tanggal postingan video YouTube sekolah.</div>
    </div>
    <a href="<?= base_url('galeri-video') ?>" target="_blank" class="btn btn-sm btn-outline-success">
        <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Galeri Video Publik
    </a>
</div>

<div class="row g-4">
    <!-- Form Tambah / Edit Video -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm" id="videoFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="videoFormHeading"><i class="bi bi-play-btn text-success me-2"></i>Tambah Video YouTube</span>
                <button type="button" id="btnCancelEditVideo" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal Edit
                </button>
            </div>
            <div class="card-body">
                <form id="videoForm" action="<?= base_url('admin/gallery/video') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="videoTitle" class="form-label small fw-semibold">Judul Video *</label>
                        <input type="text" id="videoTitle" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label for="videoYoutubeId" class="form-label small fw-semibold">URL atau ID YouTube *</label>
                        <input type="text" id="videoYoutubeId" name="youtube_id" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=... atau ID 11 karakter" required>
                    </div>
                    <div class="mb-2">
                        <label for="videoPostedDate" class="form-label small fw-semibold">Tanggal Postingan / Kegiatan</label>
                        <input type="date" id="videoPostedDate" name="posted_date" class="form-control form-control-sm" value="<?= esc(date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-2">
                        <label for="videoDescription" class="form-label small fw-semibold">Deskripsi</label>
                        <textarea id="videoDescription" name="description" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-3 d-none" id="videoStatusWrap">
                        <label for="videoIsActive" class="form-label small fw-semibold">Status Tampil</label>
                        <select id="videoIsActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Website)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <button type="submit" id="videoSubmitBtn" class="btn btn-sm btn-sman9 w-100">
                        <i class="bi bi-save me-1"></i>Simpan Video
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Video + Pencarian + Paginasi -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-bold">
                        Daftar Video
                        <span class="badge text-bg-success ms-1"><?= (int) $pg['total_items'] ?></span>
                    </span>
                    <form method="get" action="<?= base_url('admin/gallery/videos') ?>" class="d-flex flex-wrap gap-1">
                        <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                            <option value="">Semua Status</option>
                            <option value="1" <?= ($statusFilter ?? '') === '1' ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= ($statusFilter ?? '') === '0' ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                        <input type="search" name="q" class="form-control form-control-sm" style="width:170px;" value="<?= esc($query ?? '') ?>" placeholder="Cari judul / ID...">
                        <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-search"></i></button>
                        <?php if (! empty($query) || ($statusFilter ?? '') !== ''): ?>
                            <a href="<?= base_url('admin/gallery/videos') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="list-group list-group-flush small">
                <?php if (empty($videos)): ?>
                    <div class="list-group-item text-muted text-center py-4">Tidak ada video yang ditemukan.</div>
                <?php else: foreach ($videos as $v): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <img src="https://i.ytimg.com/vi/<?= esc($v['youtube_id']) ?>/mqdefault.jpg" alt="" width="76" height="46" class="rounded object-fit-cover border flex-shrink-0">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate">
                                <?= esc($v['title']) ?>
                                <?php if ((int) $v['is_active'] === 0): ?>
                                    <span class="badge text-bg-secondary ms-1">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted">
                                YouTube ID: <code><?= esc($v['youtube_id']) ?></code>
                                &bull; <i class="bi bi-calendar-event me-1"></i><?= esc(! empty($v['created_at']) ? date('d M Y', strtotime($v['created_at'])) : '-') ?>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary btn-edit-video"
                                data-id="<?= (int) $v['id'] ?>"
                                data-title="<?= esc($v['title'], 'attr') ?>"
                                data-youtube="<?= esc($v['youtube_id'], 'attr') ?>"
                                data-description="<?= esc($v['description'] ?? '', 'attr') ?>"
                                data-date="<?= esc(! empty($v['created_at']) ? date('Y-m-d', strtotime($v['created_at'])) : date('Y-m-d'), 'attr') ?>"
                                data-active="<?= (int) $v['is_active'] ?>"
                                title="Edit Video">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('admin/gallery/video/delete/' . (int) $v['id']) ?>" method="post" onsubmit="return confirm('Hapus video ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Video"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <?php if ($pg['total_items'] > 0): ?>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                    <div class="small text-muted">Menampilkan <strong><?= (int) $pg['start_item'] ?>–<?= (int) $pg['end_item'] ?></strong> dari <strong><?= (int) $pg['total_items'] ?></strong> video</div>
                    <?php if ($pg['total_pages'] > 1): ?>
                        <nav aria-label="Paginasi Galeri Video">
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
    const videoForm = document.getElementById('videoForm');
    const videoHeading = document.getElementById('videoFormHeading');
    const videoSubmitBtn = document.getElementById('videoSubmitBtn');
    const btnCancelEdit = document.getElementById('btnCancelEditVideo');
    const videoStatusWrap = document.getElementById('videoStatusWrap');
    const videoCreateUrl = '<?= base_url('admin/gallery/video') ?>';
    const videoUpdateBaseUrl = '<?= base_url('admin/gallery/video/update') ?>';

    function resetVideoForm() {
        videoForm.action = videoCreateUrl;
        videoForm.reset();
        videoHeading.innerHTML = '<i class="bi bi-play-btn text-success me-2"></i>Tambah Video YouTube';
        videoSubmitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Video';
        btnCancelEdit.classList.add('d-none');
        videoStatusWrap.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-video').forEach(btn => {
        btn.addEventListener('click', function () {
            videoForm.action = videoUpdateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('videoTitle').value = this.dataset.title || '';
            document.getElementById('videoYoutubeId').value = this.dataset.youtube || '';
            document.getElementById('videoPostedDate').value = this.dataset.date || '<?= esc(date('Y-m-d')) ?>';
            document.getElementById('videoDescription').value = this.dataset.description || '';
            document.getElementById('videoIsActive').value = this.dataset.active === '0' ? '0' : '1';

            videoHeading.innerHTML = '<i class="bi bi-pencil-square text-primary me-2"></i>Edit Video YouTube';
            videoSubmitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancelEdit.classList.remove('d-none');
            videoStatusWrap.classList.remove('d-none');
            document.getElementById('videoFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('videoTitle').focus();
        });
    });

    btnCancelEdit?.addEventListener('click', resetVideoForm);
});
</script>
<?= $this->endSection() ?>
