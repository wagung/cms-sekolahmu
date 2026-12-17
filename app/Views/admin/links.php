<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm" id="linkFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="linkFormHeading"><i class="bi bi-link-45deg text-success me-1"></i>Tambah Tautan / Portal</span>
                <button type="button" id="btnCancelEditLink" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
            </div>
            <div class="card-body">
                <form id="linkForm" action="<?= base_url('admin/links') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="linkTitle" class="form-label small fw-semibold">Judul *</label>
                        <input type="text" id="linkTitle" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label for="linkUrl" class="form-label small fw-semibold">URL *</label>
                        <input type="url" id="linkUrl" name="url" class="form-control form-control-sm" placeholder="https://..." required>
                    </div>
                    <div class="mb-2">
                        <label for="linkGroup" class="form-label small fw-semibold">Grup *</label>
                        <select id="linkGroup" name="group_name" class="form-select form-select-sm">
                            <option value="tautan">Tautan Sidebar</option>
                            <option value="portal_siswa">Portal Siswa</option>
                            <option value="portal_guru">Portal Guru</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label for="linkOrder" class="form-label small fw-semibold">Urutan</label>
                        <input type="number" id="linkOrder" name="sort_order" class="form-control form-control-sm" value="1">
                    </div>
                    <div class="mb-3 d-none" id="linkStatusWrap">
                        <label for="linkIsActive" class="form-label small fw-semibold">Status Tampil</label>
                        <select id="linkIsActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Website)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <button type="submit" id="linkSubmitBtn" class="btn btn-sman9 btn-sm w-100">
                        <i class="bi bi-save me-1"></i>Simpan Tautan
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Daftar Tautan &amp; Portal (<?= count($links) ?>)</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Grup</th><th>Judul</th><th>URL</th><th>Urutan</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($links as $lk): ?>
                            <tr>
                                <td><span class="badge text-bg-secondary"><?= esc($lk['group_name']) ?></span></td>
                                <td class="fw-semibold">
                                    <?= esc($lk['title']) ?>
                                    <?php if ((int) $lk['is_active'] === 0): ?>
                                        <span class="badge text-bg-warning text-dark ms-1">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-break"><a href="<?= esc($lk['url']) ?>" target="_blank" rel="noopener noreferrer"><?= esc($lk['url']) ?></a></td>
                                <td><?= (int) $lk['sort_order'] ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-edit-link"
                                            data-id="<?= (int) $lk['id'] ?>"
                                            data-title="<?= esc($lk['title'], 'attr') ?>"
                                            data-url="<?= esc($lk['url'], 'attr') ?>"
                                            data-group="<?= esc($lk['group_name'], 'attr') ?>"
                                            data-order="<?= (int) $lk['sort_order'] ?>"
                                            data-active="<?= (int) $lk['is_active'] ?>"
                                            title="Edit Tautan">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="<?= base_url('admin/links/delete/' . (int) $lk['id']) ?>" method="post" onsubmit="return confirm('Hapus tautan ini?')">
                                            <?= csrf_field() ?>
                                            <button class="btn btn-sm btn-outline-danger" title="Hapus Tautan"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const linkForm = document.getElementById('linkForm');
    const linkHeading = document.getElementById('linkFormHeading');
    const linkSubmitBtn = document.getElementById('linkSubmitBtn');
    const btnCancel = document.getElementById('btnCancelEditLink');
    const statusWrap = document.getElementById('linkStatusWrap');
    const createUrl = '<?= base_url('admin/links') ?>';
    const updateBaseUrl = '<?= base_url('admin/links/update') ?>';

    function resetLinkForm() {
        linkForm.action = createUrl;
        linkForm.reset();
        document.getElementById('linkOrder').value = '1';
        linkHeading.innerHTML = '<i class="bi bi-link-45deg text-success me-1"></i>Tambah Tautan / Portal';
        linkSubmitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Tautan';
        btnCancel.classList.add('d-none');
        statusWrap.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-link').forEach(btn => {
        btn.addEventListener('click', function () {
            linkForm.action = updateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('linkTitle').value = this.dataset.title || '';
            document.getElementById('linkUrl').value = this.dataset.url || '';
            document.getElementById('linkGroup').value = this.dataset.group || 'tautan';
            document.getElementById('linkOrder').value = this.dataset.order || '1';
            document.getElementById('linkIsActive').value = this.dataset.active === '0' ? '0' : '1';

            linkHeading.innerHTML = '<i class="bi bi-pencil-square text-primary me-1"></i>Edit Tautan / Portal';
            linkSubmitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancel.classList.remove('d-none');
            statusWrap.classList.remove('d-none');
            document.getElementById('linkFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('linkTitle').focus();
        });
    });

    btnCancel?.addEventListener('click', resetLinkForm);
});
</script>
<?= $this->endSection() ?>
