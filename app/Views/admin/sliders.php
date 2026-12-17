<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm" id="sliderFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="sliderFormHeading"><i class="bi bi-sliders text-success me-2"></i>Tambah Banner Slider</span>
                <button type="button" id="btnCancelEditSlider" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
            </div>
            <div class="card-body">
                <form id="sliderForm" action="<?= base_url('admin/sliders') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="sliderTitle" class="form-label small fw-semibold">Judul *</label>
                        <input type="text" id="sliderTitle" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label for="sliderCaption" class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" id="sliderCaption" name="caption" class="form-control form-control-sm">
                    </div>
                    <div class="mb-2">
                        <label for="sliderOrder" class="form-label small fw-semibold">Urutan</label>
                        <input type="number" id="sliderOrder" name="sort_order" class="form-control form-control-sm" value="1">
                    </div>
                    <div class="mb-2">
                        <label for="sliderImage" id="sliderImageLabel" class="form-label small fw-semibold">Gambar (JPG/PNG/WebP, Maks 2MB) *</label>
                        <input type="file" id="sliderImage" name="image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" required>
                        <div class="form-text small d-none" id="sliderImageHelp">Kosongkan jika tidak ingin mengganti gambar slider.</div>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="sliderShowText" name="show_text" value="1" checked>
                        <label class="form-check-label small fw-semibold" for="sliderShowText">
                            Tampilkan Judul &amp; Keterangan di halaman publik
                        </label>
                    </div>
                    <div class="mb-3 d-none" id="sliderStatusWrap">
                        <label for="sliderIsActive" class="form-label small fw-semibold">Status Tampil Slider</label>
                        <select id="sliderIsActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Beranda)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <button type="submit" id="sliderSubmitBtn" class="btn btn-sman9 btn-sm w-100">
                        <i class="bi bi-upload me-1"></i>Upload Slider
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Daftar Banner Slider (<?= count($sliders) ?>)</div>
            <div class="list-group list-group-flush small">
                <?php if (empty($sliders)): ?>
                    <div class="list-group-item text-muted text-center py-4">Belum ada slider.</div>
                <?php else: foreach ($sliders as $sl): ?>
                    <?php $showText = (int) ($sl['show_text'] ?? 1) === 1; ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <img src="<?= base_url($sl['image']) ?>" width="104" height="54" class="rounded object-fit-cover border flex-shrink-0" alt="">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate">
                                <?= esc($sl['title']) ?>
                                <?php if ((int) $sl['is_active'] === 0): ?>
                                    <span class="badge text-bg-secondary ms-1">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted text-truncate"><?= esc($sl['caption'] ?: '-') ?></div>
                            <div class="mt-1">
                                <span class="badge <?= $showText ? 'text-bg-success' : 'text-bg-warning text-dark' ?>">
                                    <i class="bi <?= $showText ? 'bi-eye-fill' : 'bi-eye-slash-fill' ?> me-1"></i>
                                    <?= $showText ? 'Judul & Keterangan Tampil' : 'Judul & Keterangan Disembunyikan' ?>
                                </span>
                                <span class="text-muted ms-1">Urutan: <?= (int) $sl['sort_order'] ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <form action="<?= base_url('admin/sliders/toggle-text/' . (int) $sl['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm <?= $showText ? 'btn-outline-warning' : 'btn-outline-success' ?>" title="<?= $showText ? 'Sembunyikan Judul & Keterangan' : 'Tampilkan Judul & Keterangan' ?>">
                                    <i class="bi <?= $showText ? 'bi-eye-slash-fill' : 'bi-eye-fill' ?>"></i>
                                </button>
                            </form>
                            <button type="button"
                                class="btn btn-sm btn-outline-primary btn-edit-slider"
                                data-id="<?= (int) $sl['id'] ?>"
                                data-title="<?= esc($sl['title'], 'attr') ?>"
                                data-caption="<?= esc($sl['caption'] ?? '', 'attr') ?>"
                                data-order="<?= (int) $sl['sort_order'] ?>"
                                data-active="<?= (int) $sl['is_active'] ?>"
                                data-showtext="<?= $showText ? '1' : '0' ?>"
                                title="Edit Slider">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('admin/sliders/delete/' . (int) $sl['id']) ?>" method="post" onsubmit="return confirm('Hapus slider ini?')">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" title="Hapus Slider"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('sliderForm');
    const heading = document.getElementById('sliderFormHeading');
    const submitBtn = document.getElementById('sliderSubmitBtn');
    const btnCancel = document.getElementById('btnCancelEditSlider');
    const statusWrap = document.getElementById('sliderStatusWrap');
    const imgInput = document.getElementById('sliderImage');
    const imgLabel = document.getElementById('sliderImageLabel');
    const imgHelp = document.getElementById('sliderImageHelp');
    const createUrl = '<?= base_url('admin/sliders') ?>';
    const updateBaseUrl = '<?= base_url('admin/sliders/update') ?>';

    function resetSliderForm() {
        form.action = createUrl;
        form.reset();
        document.getElementById('sliderOrder').value = '1';
        document.getElementById('sliderShowText').checked = true;
        imgInput.required = true;
        imgLabel.textContent = 'Gambar (JPG/PNG/WebP, Maks 2MB) *';
        imgHelp.classList.add('d-none');
        heading.innerHTML = '<i class="bi bi-sliders text-success me-2"></i>Tambah Banner Slider';
        submitBtn.innerHTML = '<i class="bi bi-upload me-1"></i>Upload Slider';
        btnCancel.classList.add('d-none');
        statusWrap.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-slider').forEach(btn => {
        btn.addEventListener('click', function () {
            form.action = updateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('sliderTitle').value = this.dataset.title || '';
            document.getElementById('sliderCaption').value = this.dataset.caption || '';
            document.getElementById('sliderOrder').value = this.dataset.order || '1';
            document.getElementById('sliderIsActive').value = this.dataset.active === '0' ? '0' : '1';
            document.getElementById('sliderShowText').checked = (this.dataset.showtext !== '0');

            imgInput.required = false;
            imgInput.value = '';
            imgLabel.textContent = 'Ganti Gambar (Opsional, JPG/PNG/WebP, Maks 2MB)';
            imgHelp.classList.remove('d-none');
            heading.innerHTML = '<i class="bi bi-pencil-square text-primary me-2"></i>Edit Banner Slider';
            submitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancel.classList.remove('d-none');
            statusWrap.classList.remove('d-none');
            document.getElementById('sliderFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('sliderTitle').focus();
        });
    });

    btnCancel?.addEventListener('click', resetSliderForm);
});
</script>
<?= $this->endSection() ?>
