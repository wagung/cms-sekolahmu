<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-images me-2"></i><?= esc($album['title']) ?></h5>
        <div class="small text-muted">Edit informasi album atau unggah foto baru ke dalam album ini.</div>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('galeri-foto/' . $album['slug']) ?>" target="_blank" class="btn btn-sm btn-outline-success">
            <i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Publik
        </a>
        <a href="<?= base_url('admin/gallery/photos') ?>" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Galeri Foto
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Edit Album & Unggah Foto -->
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-pencil-square text-success me-2"></i>Edit Informasi Album
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/gallery/album/update/' . (int) $album['id']) ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3 text-center">
                        <img src="<?= base_url($album['cover_image'] ?: 'assets/img/slider-2.svg') ?>" alt="Sampul Album" class="img-fluid rounded border shadow-sm" style="max-height:170px; width:100%; object-fit:cover;">
                        <div class="small text-muted mt-1">Sampul Album Saat Ini</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Judul Album *</label>
                        <input type="text" name="title" class="form-control form-control-sm" value="<?= esc(old('title') ?? $album['title']) ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tanggal Postingan / Kegiatan</label>
                        <input type="date" name="posted_date" class="form-control form-control-sm" value="<?= esc(old('posted_date') ?? (! empty($album['created_at']) ? date('Y-m-d', strtotime($album['created_at'])) : date('Y-m-d'))) ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Deskripsi Album</label>
                        <textarea name="description" rows="3" class="form-control form-control-sm"><?= esc(old('description') ?? $album['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ganti Foto Sampul (Opsional, JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" name="cover_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <button type="submit" class="btn btn-sm btn-sman9 w-100"><i class="bi bi-save me-1"></i>Simpan Perubahan Album</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-cloud-upload text-success me-2"></i>Tambah / Unggah Foto ke Album Ini
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/gallery/album/' . (int) $album['id'] . '/photos') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pilih Foto (Bisa pilih lebih dari satu, JPG/PNG/WebP, Maks 2MB/foto) *</label>
                        <input type="file" name="photos[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" multiple required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Judul Foto (Opsional)</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Otomatis menggunakan nama file jika dikosongkan">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keterangan / Caption (Opsional)</label>
                        <textarea name="caption" rows="2" class="form-control form-control-sm" placeholder="Keterangan kegiatan pada foto..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-sm btn-sman9 w-100"><i class="bi bi-upload me-1"></i>Unggah Foto ke Album</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Daftar Foto dalam Album -->
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-grid-3x3-gap text-success me-2"></i>Daftar Foto dalam Album (<?= count($photos) ?>)</span>
            </div>
            <div class="card-body">
                <?php if (empty($photos)): ?>
                    <div class="text-center text-muted py-5 small">
                        <i class="bi bi-image fs-1 d-block mb-2 opacity-50"></i>
                        Belum ada foto di album ini. Gunakan formulir di sebelah kiri untuk mengunggah foto.
                    </div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($photos as $ph): ?>
                            <?php $isCover = ($album['cover_image'] === $ph['image']); ?>
                            <div class="col-12 col-sm-6">
                                <div class="card h-100 border <?= $isCover ? 'border-warning' : '' ?>">
                                    <div class="position-relative">
                                        <img src="<?= base_url($ph['image']) ?>" class="card-img-top object-fit-cover" style="height:175px;" alt="<?= esc($ph['title']) ?>">
                                        <?php if ($isCover): ?>
                                            <span class="badge text-bg-warning text-dark position-absolute top-0 start-0 m-2">
                                                <i class="bi bi-star-fill me-1"></i>Sampul
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body p-2 d-flex flex-column">
                                        <div class="fw-semibold small mb-1"><?= esc($ph['title']) ?></div>
                                        <?php if (! empty($ph['caption'])): ?>
                                            <p class="text-muted mb-2 flex-grow-1" style="font-size:0.78rem;"><?= esc($ph['caption']) ?></p>
                                        <?php endif; ?>
                                        <div class="d-flex justify-content-between align-items-center gap-1 pt-2 border-top mt-auto">
                                            <?php if (! $isCover): ?>
                                                <form action="<?= base_url('admin/gallery/photo/set-cover/' . (int) $ph['id']) ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-xs btn-outline-success py-0 px-2 small" style="font-size:0.76rem;">
                                                        <i class="bi bi-star me-1"></i>Jadikan Sampul
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="small text-muted" style="font-size:0.76rem;">Sampul aktif</span>
                                            <?php endif; ?>

                                            <div class="d-flex gap-1">
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-photo"
                                                    data-id="<?= (int) $ph['id'] ?>"
                                                    data-title="<?= esc($ph['title'], 'attr') ?>"
                                                    data-caption="<?= esc($ph['caption'] ?? '', 'attr') ?>"
                                                    data-img="<?= esc(base_url($ph['image']), 'attr') ?>"
                                                    title="Edit Judul &amp; Caption">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="<?= base_url('admin/gallery/photo/delete/' . (int) $ph['id']) ?>" method="post" onsubmit="return confirm('Hapus foto ini dari album?')">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus Foto">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Judul & Caption Foto -->
<div class="modal fade" id="editPhotoModal" tabindex="-1" aria-labelledby="editPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-white">
                <h6 class="modal-title fw-bold text-success" id="editPhotoModalLabel">
                    <i class="bi bi-pencil-square me-2"></i>Edit Judul &amp; Caption Foto
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form id="editPhotoForm" action="" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <img id="editPhotoPreview" src="" alt="Preview Foto" class="img-fluid rounded border" style="max-height:190px; object-fit:cover;">
                    </div>
                    <div class="mb-2">
                        <label for="editPhotoTitle" class="form-label small fw-semibold">Judul Foto *</label>
                        <input type="text" id="editPhotoTitle" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label for="editPhotoCaption" class="form-label small fw-semibold">Caption / Keterangan Foto</label>
                        <textarea id="editPhotoCaption" name="caption" rows="3" class="form-control form-control-sm" placeholder="Tuliskan keterangan/caption foto..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-white">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('editPhotoModal');
    const modal = new bootstrap.Modal(modalEl);
    const form = document.getElementById('editPhotoForm');
    const updateBaseUrl = '<?= base_url('admin/gallery/photo/update') ?>';

    document.querySelectorAll('.btn-edit-photo').forEach(btn => {
        btn.addEventListener('click', function () {
            form.action = updateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('editPhotoTitle').value = this.dataset.title || '';
            document.getElementById('editPhotoCaption').value = this.dataset.caption || '';
            document.getElementById('editPhotoPreview').src = this.dataset.img || '';
            modal.show();
        });
    });
});
</script>
<?= $this->endSection() ?>
