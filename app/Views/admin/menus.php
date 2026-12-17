<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-menu-button-wide-fill me-2"></i>Manajemen Menu Navigasi Website</h5>
        <div class="small text-muted">Atur, tambah, edit, sembunyikan, atau nonaktifkan menu navigasi publik (Profil, Visi dan Misi, Galeri, Hubungi Kami, dll.).</div>
    </div>
    <a href="<?= base_url('/') ?>" target="_blank" class="btn btn-sm btn-outline-success">
        <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Navbar Publik
    </a>
</div>

<!-- Keterangan Status -->
<div class="alert alert-light border small d-flex flex-wrap gap-3 align-items-center py-2 mb-3">
    <span><span class="badge text-bg-success">Aktif</span> Tampil di navbar &amp; dapat diakses</span>
    <span><span class="badge text-bg-warning text-dark">Disembunyikan</span> Tidak tampil di navbar, namun tautan langsung tetap bisa dibuka</span>
    <span><span class="badge text-bg-danger">Tidak Aktif</span> Tidak tampil di navbar &amp; halaman tidak dapat diakses (404)</span>
</div>

<div class="row g-4">
    <!-- Form Tambah / Edit Menu -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm" id="menuFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="menuFormHeading"><i class="bi bi-plus-circle text-success me-1"></i>Tambah Menu Baru</span>
                <button type="button" id="btnCancelEditMenu" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
            </div>
            <div class="card-body">
                <form id="menuForm" action="<?= base_url('admin/menus') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="menuTitle" class="form-label small fw-semibold">Nama / Label Menu *</label>
                        <input type="text" id="menuTitle" name="title" class="form-control form-control-sm" placeholder="Contoh: Profil, Visi dan Misi, Ekstrakurikuler" required>
                    </div>
                    <div class="mb-2">
                        <label for="menuParent" class="form-label small fw-semibold">Menu Induk (Opsional)</label>
                        <select id="menuParent" name="parent_id" class="form-select form-select-sm">
                            <option value="">-- Menu Utama (Top Level) --</option>
                            <?php foreach ($parents as $p): ?>
                                <option value="<?= (int) $p['id'] ?>"><?= esc($p['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text" style="font-size:0.74rem;">Pilih induk jika ingin menjadikan submenu (dropdown).</div>
                    </div>
                    <div class="mb-2">
                        <label for="menuUrl" class="form-label small fw-semibold">Tujuan / URL *</label>
                        <input type="text" id="menuUrl" name="url" class="form-control form-control-sm" list="quickUrlOptions" placeholder="Contoh: read/profil, hubungi-kami, #, atau https://..." required>
                        <datalist id="quickUrlOptions">
                            <option value="/">Beranda</option>
                            <option value="#">Induk Dropdown (Tanpa Link)</option>
                            <option value="read/profil">Halaman Profil</option>
                            <option value="read/visi-dan-misi">Halaman Visi dan Misi</option>
                            <option value="sambutan-kepala-sekolah">Sambutan Kepala Sekolah</option>
                            <option value="direktori-guru-dan-tenaga-kependidikan">Direktori GTK</option>
                            <option value="galeri-foto">Galeri Foto</option>
                            <option value="galeri-video">Galeri Video</option>
                            <option value="galeri-media-sosial">Galeri Media Sosial</option>
                            <option value="pendaftaran-alumni">Pendaftaran Alumni</option>
                            <option value="hubungi-kami">Hubungi Kami</option>
                            <?php foreach (($pages ?? []) as $pg): ?>
                                <option value="read/<?= esc($pg['slug']) ?>"><?= esc($pg['title']) ?></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="menuIcon" class="form-label small fw-semibold">Ikon (Opsional)</label>
                            <input type="text" id="menuIcon" name="icon" class="form-control form-control-sm" placeholder="bi-house-door-fill">
                        </div>
                        <div class="col-6">
                            <label for="menuOrder" class="form-label small fw-semibold">Urutan Tampil</label>
                            <input type="number" id="menuOrder" name="sort_order" class="form-control form-control-sm" value="1">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="menuTarget" class="form-label small fw-semibold">Target Link</label>
                            <select id="menuTarget" name="target" class="form-select form-select-sm">
                                <option value="_self">Tab Saat Ini</option>
                                <option value="_blank">Tab Baru</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="menuStatus" class="form-label small fw-semibold">Status Menu *</label>
                            <select id="menuStatus" name="status" class="form-select form-select-sm">
                                <option value="active">Aktif</option>
                                <option value="hidden">Disembunyikan</option>
                                <option value="inactive">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" id="menuSubmitBtn" class="btn btn-sman9 btn-sm w-100">
                        <i class="bi bi-save me-1"></i>Simpan Menu
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Hierarki Menu -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">
                Daftar Menu &amp; Submenu Navigasi (<?= (int) $totalMenus ?>)
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Urut</th>
                            <th>Nama Menu &amp; URL</th>
                            <th>Status</th>
                            <th class="text-end">Kontrol Cepat &amp; Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $renderRow = static function (array $m, bool $isChild = false): void {
                            $badge = match ($m['status']) {
                                'active'   => ['text-bg-success', 'Aktif'],
                                'hidden'   => ['text-bg-warning text-dark', 'Disembunyikan'],
                                'inactive' => ['text-bg-danger', 'Tidak Aktif'],
                                default    => ['text-bg-secondary', $m['status']],
                            };
                        ?>
                        <tr class="<?= $isChild ? 'table-light' : '' ?>">
                            <td class="text-muted"><?= (int) $m['sort_order'] ?></td>
                            <td>
                                <div class="<?= $isChild ? 'ps-3' : 'fw-semibold' ?>">
                                    <?php if ($isChild): ?><i class="bi bi-arrow-return-right text-muted me-1"></i><?php endif; ?>
                                    <?php if (! empty($m['icon'])): ?><i class="bi <?= esc($m['icon']) ?> text-success me-1"></i><?php endif; ?>
                                    <?= esc($m['title']) ?>
                                    <?php if ($m['target'] === '_blank'): ?><i class="bi bi-box-arrow-up-right text-muted ms-1" style="font-size:0.7rem;"></i><?php endif; ?>
                                </div>
                                <div class="text-muted <?= $isChild ? 'ps-3' : '' ?>" style="font-size:0.76rem;">
                                    <code><?= esc($m['url']) ?></code>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= $badge[0] ?>"><?= $badge[1] ?></span>
                            </td>
                            <td>
                                <div class="d-flex justify-content-end flex-wrap gap-1">
                                    <!-- Quick Status Buttons -->
                                    <?php if ($m['status'] !== 'active'): ?>
                                        <form action="<?= base_url('admin/menus/status/' . (int) $m['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="btn btn-sm btn-outline-success py-0 px-2" title="Aktifkan Menu"><i class="bi bi-eye-fill"></i></button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($m['status'] !== 'hidden'): ?>
                                        <form action="<?= base_url('admin/menus/status/' . (int) $m['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="hidden">
                                            <button type="submit" class="btn btn-sm btn-outline-warning py-0 px-2" title="Sembunyikan dari Navbar"><i class="bi bi-eye-slash-fill"></i></button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if ($m['status'] !== 'inactive'): ?>
                                        <form action="<?= base_url('admin/menus/status/' . (int) $m['id']) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="status" value="inactive">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Nonaktifkan Menu &amp; Halaman"><i class="bi bi-slash-circle"></i></button>
                                        </form>
                                    <?php endif; ?>

                                    <!-- Edit Button -->
                                    <button type="button"
                                        class="btn btn-sm btn-outline-primary py-0 px-2 btn-edit-menu"
                                        data-id="<?= (int) $m['id'] ?>"
                                        data-parent="<?= esc((string) ($m['parent_id'] ?? ''), 'attr') ?>"
                                        data-title="<?= esc($m['title'], 'attr') ?>"
                                        data-url="<?= esc($m['url'], 'attr') ?>"
                                        data-icon="<?= esc((string) ($m['icon'] ?? ''), 'attr') ?>"
                                        data-target="<?= esc($m['target'], 'attr') ?>"
                                        data-order="<?= (int) $m['sort_order'] ?>"
                                        data-status="<?= esc($m['status'], 'attr') ?>"
                                        title="Edit Menu">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <!-- Delete Button -->
                                    <form action="<?= base_url('admin/menus/delete/' . (int) $m['id']) ?>" method="post" onsubmit="return confirm('Hapus menu ini? Submenu di bawahnya (jika ada) juga akan dihapus.')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus Menu"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php }; ?>

                        <?php if (empty($parents)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">Belum ada menu navigasi.</td></tr>
                        <?php else: ?>
                            <?php foreach ($parents as $p): ?>
                                <?php $renderRow($p, false); ?>
                                <?php foreach (($childrenByParent[(int) $p['id']] ?? []) as $ch): ?>
                                    <?php $renderRow($ch, true); ?>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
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
    const form = document.getElementById('menuForm');
    const heading = document.getElementById('menuFormHeading');
    const submitBtn = document.getElementById('menuSubmitBtn');
    const btnCancel = document.getElementById('btnCancelEditMenu');
    const createUrl = '<?= base_url('admin/menus') ?>';
    const updateBaseUrl = '<?= base_url('admin/menus/update') ?>';

    function resetForm() {
        form.action = createUrl;
        form.reset();
        document.getElementById('menuOrder').value = '1';
        heading.innerHTML = '<i class="bi bi-plus-circle text-success me-1"></i>Tambah Menu Baru';
        submitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Menu';
        btnCancel.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-menu').forEach(btn => {
        btn.addEventListener('click', function () {
            form.action = updateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('menuTitle').value = this.dataset.title || '';
            document.getElementById('menuParent').value = this.dataset.parent || '';
            document.getElementById('menuUrl').value = this.dataset.url || '';
            document.getElementById('menuIcon').value = this.dataset.icon || '';
            document.getElementById('menuTarget').value = this.dataset.target || '_self';
            document.getElementById('menuOrder').value = this.dataset.order || '1';
            document.getElementById('menuStatus').value = this.dataset.status || 'active';

            heading.innerHTML = '<i class="bi bi-pencil-square text-primary me-1"></i>Edit Menu Navigasi';
            submitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancel.classList.remove('d-none');
            document.getElementById('menuFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('menuTitle').focus();
        });
    });

    btnCancel?.addEventListener('click', resetForm);
});
</script>
<?= $this->endSection() ?>
