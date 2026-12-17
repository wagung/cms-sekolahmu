<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$pg = $pagination ?? ['per_page' => 10, 'current_page' => 1, 'total_pages' => 1, 'total_items' => count($albums), 'start_item' => 1, 'end_item' => count($albums)];
$pageUrl = static function (int $page) use ($query): string {
    $params = [];
    if (! empty($query)) {
        $params['q'] = $query;
    }
    if ($page > 1) {
        $params['page'] = $page;
    }
    $qs = http_build_query($params);
    return base_url('admin/gallery/photos') . ($qs !== '' ? '?' . $qs : '');
};
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-images me-2"></i>Kelola Galeri Foto</h5>
        <div class="small text-muted">Buat album baru, unggah foto ke album, atau kelola isi masing-masing album foto sekolah.</div>
    </div>
    <a href="<?= base_url('galeri-foto') ?>" target="_blank" class="btn btn-sm btn-outline-success">
        <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Galeri Publik
    </a>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Tambah Album & Unggah Foto Cepat -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-folder-plus text-success me-2"></i>Tambah Album Foto Baru
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/gallery/album') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Judul Album *</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Kegiatan Adiwiyata 2026" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tanggal Postingan / Kegiatan</label>
                        <input type="date" name="posted_date" class="form-control form-control-sm" value="<?= esc(date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Deskripsi singkat kegiatan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Foto Sampul (JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" name="cover_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <button type="submit" class="btn btn-sm btn-sman9 w-100"><i class="bi bi-save me-1"></i>Simpan Album</button>
                </form>
            </div>
        </div>

        <?php if (! empty($allAlbums)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-cloud-upload text-success me-2"></i>Unggah Foto ke Album
            </div>
            <div class="card-body">
                <form id="quickUploadForm" action="<?= base_url('admin/gallery/album/' . (int) $allAlbums[0]['id'] . '/photos') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="redirect_to" value="gallery">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pilih Album Tujuan *</label>
                        <select id="quickAlbumSelect" class="form-select form-select-sm" required>
                            <?php foreach ($allAlbums as $al): ?>
                                <option value="<?= (int) $al['id'] ?>"><?= esc($al['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pilih File Foto (Bisa pilih banyak, JPG/PNG/WebP, Maks 2MB/foto) *</label>
                        <input type="file" name="photos[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" multiple required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Judul Foto (Opsional)</label>
                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Otomatis dari nama file">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
                            <input type="text" name="caption" class="form-control form-control-sm" placeholder="Keterangan singkat">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-sman9 w-100"><i class="bi bi-upload me-1"></i>Unggah Foto</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Kolom Kanan: Daftar Album Foto + Pencarian + Paginasi -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-bold">
                        Daftar Album Foto
                        <span class="badge text-bg-success ms-1"><?= (int) $pg['total_items'] ?></span>
                    </span>
                    <form method="get" action="<?= base_url('admin/gallery/photos') ?>" class="d-flex gap-1">
                        <input type="search" name="q" class="form-control form-control-sm" style="width:200px;" value="<?= esc($query ?? '') ?>" placeholder="Cari judul album...">
                        <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-search"></i></button>
                        <?php if (! empty($query)): ?>
                            <a href="<?= base_url('admin/gallery/photos') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="list-group list-group-flush small">
                <?php if (empty($albums)): ?>
                    <div class="list-group-item text-muted text-center py-4">Tidak ada album foto yang ditemukan.</div>
                <?php else: foreach ($albums as $al): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <img src="<?= base_url($al['cover_image'] ?: 'assets/img/slider-2.svg') ?>" alt="" width="68" height="48" class="rounded object-fit-cover flex-shrink-0 border">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($al['title']) ?></div>
                            <div class="text-muted">
                                <span class="badge text-bg-success"><?= (int) $al['photo_count'] ?> foto</span>
                                <span class="ms-1"><i class="bi bi-calendar-event me-1"></i><?= esc(! empty($al['created_at']) ? date('d M Y', strtotime($al['created_at'])) : '-') ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <a href="<?= base_url('admin/gallery/album/' . (int) $al['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit Album &amp; Kelola Foto">
                                <i class="bi bi-pencil-square me-1"></i>Kelola
                            </a>
                            <form action="<?= base_url('admin/gallery/album/delete/' . (int) $al['id']) ?>" method="post" onsubmit="return confirm('Hapus album ini beserta seluruh foto di dalamnya?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Album"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>

            <?php if ($pg['total_items'] > 0): ?>
                <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-2">
                    <div class="small text-muted">Menampilkan <strong><?= (int) $pg['start_item'] ?>–<?= (int) $pg['end_item'] ?></strong> dari <strong><?= (int) $pg['total_items'] ?></strong> album</div>
                    <?php if ($pg['total_pages'] > 1): ?>
                        <nav aria-label="Paginasi Galeri Foto">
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
    const albumSelect = document.getElementById('quickAlbumSelect');
    const quickForm = document.getElementById('quickUploadForm');
    if (albumSelect && quickForm) {
        const baseAction = '<?= base_url('admin/gallery/album') ?>';
        albumSelect.addEventListener('change', function () {
            quickForm.action = baseAction + '/' + encodeURIComponent(this.value) + '/photos';
        });
    }
</script>
<?= $this->endSection() ?>
