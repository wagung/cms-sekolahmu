<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-person-badge-fill me-2"></i>Direktori Guru &amp; Tenaga Kependidikan</h5>
        <div class="small text-muted">NIK digunakan sebagai Primary Key internal (tidak ditampilkan pada halaman publik).</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= base_url('direktori-guru-dan-tenaga-kependidikan') ?>" target="_blank" class="btn btn-sm btn-outline-success">
            <i class="bi bi-box-arrow-up-right me-1"></i>Lihat di Publik
        </a>
        <a href="<?= base_url('admin/gtk/export-excel') ?>" class="btn btn-sm btn-success">
            <i class="bi bi-file-earmark-excel-fill me-1"></i>Export Excel (.xls)
        </a>
        <a href="<?= base_url('admin/gtk/export-csv') ?>" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-filetype-csv me-1"></i>Export CSV
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Kolom Kiri: Form Tambah/Edit GTK + Form Import Excel/CSV -->
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm mb-4" id="gtkFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="gtkFormHeading"><i class="bi bi-person-plus-fill text-success me-1"></i>Tambah Data GTK</span>
                <button type="button" id="btnCancelEditGtk" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal
                </button>
            </div>
            <div class="card-body">
                <form id="gtkForm" action="<?= base_url('admin/gtk') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="gtkNik" class="form-label small fw-semibold">NIK (Primary Key, 8–20 digit angka) *</label>
                        <input type="text" id="gtkNik" name="nik" class="form-control form-control-sm" pattern="[0-9]{8,20}" value="<?= esc(old('nik') ?? '') ?>" placeholder="Contoh: 6471014501750001" required>
                        <div class="form-text" style="font-size:0.74rem;">Disembunyikan dari halaman publik demi privasi.</div>
                    </div>
                    <div class="mb-2">
                        <label for="gtkName" class="form-label small fw-semibold">Nama Lengkap &amp; Gelar *</label>
                        <input type="text" id="gtkName" name="full_name" class="form-control form-control-sm" value="<?= esc(old('full_name') ?? '') ?>" placeholder="Contoh: Drs. Ahmad Fauzi, M.Pd." required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="gtkGender" class="form-label small fw-semibold">Jenis Kelamin *</label>
                            <select id="gtkGender" name="gender" class="form-select form-select-sm" required>
                                <option value="L" <?= old('gender') === 'L' ? 'selected' : '' ?>>Laki-laki</option>
                                <option value="P" <?= old('gender') === 'P' ? 'selected' : '' ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="gtkType" class="form-label small fw-semibold">Jenis GTK *</label>
                            <select id="gtkType" name="gtk_type" class="form-select form-select-sm" required>
                                <option value="Guru" <?= old('gtk_type') === 'Guru' ? 'selected' : '' ?>>Guru</option>
                                <option value="Tenaga Kependidikan" <?= old('gtk_type') === 'Tenaga Kependidikan' ? 'selected' : '' ?>>Tenaga Kependidikan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Dynamic Field: Mata Pelajaran (Guru) / Jenis Tenaga Kependidikan (Tendik) -->
                    <div class="mb-2">
                        <label for="gtkDetail" id="gtkDetailLabel" class="form-label small fw-semibold">Mata Pelajaran *</label>
                        <input type="text" id="gtkDetail" name="subject_or_role" class="form-control form-control-sm" list="mapelOptions" value="<?= esc(old('subject_or_role') ?? '') ?>" placeholder="Pilih atau ketik mata pelajaran..." required>
                        <datalist id="mapelOptions">
                            <option value="Pendidikan Agama Islam">
                            <option value="Pendidikan Pancasila">
                            <option value="Bahasa Indonesia">
                            <option value="Matematika">
                            <option value="Bahasa Inggris">
                            <option value="Fisika">
                            <option value="Kimia">
                            <option value="Biologi">
                            <option value="Sejarah">
                            <option value="Geografi">
                            <option value="Ekonomi">
                            <option value="Sosiologi">
                            <option value="Informatika">
                            <option value="Seni Budaya">
                            <option value="PJOK">
                            <option value="Prakarya dan Kewirausahaan">
                            <option value="Bimbingan dan Konseling (BK)">
                        </datalist>
                        <datalist id="tendikOptions">
                            <option value="Kepala Tata Usaha">
                            <option value="Staf Administrasi / Tata Usaha">
                            <option value="Pustakawan (Botanical Library)">
                            <option value="Operator Dapodik & IT">
                            <option value="Bendahara Sekolah">
                            <option value="Laboran">
                            <option value="Teknisi Sarana Prasarana">
                            <option value="Tenaga Keamanan (Satpam)">
                            <option value="Tenaga Kebersihan & Taman">
                        </datalist>
                    </div>

                    <div class="mb-2">
                        <label for="gtkPhoto" class="form-label small fw-semibold">Foto Profil (Opsional, JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" id="gtkPhoto" name="photo" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>

                    <div class="mb-3 d-none" id="gtkStatusWrap">
                        <label for="gtkActive" class="form-label small fw-semibold">Status Tampil</label>
                        <select id="gtkActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Direktori Publik)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>

                    <button type="submit" id="gtkSubmitBtn" class="btn btn-sman9 btn-sm w-100">
                        <i class="bi bi-save me-1"></i>Simpan Data GTK
                    </button>
                </form>
            </div>
        </div>

        <!-- Import Excel (.xlsx) / CSV -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-file-earmark-arrow-up text-success me-1"></i>Impor dari Excel / CSV</span>
                <a href="<?= base_url('admin/gtk/template') ?>" class="btn btn-xs btn-outline-success py-0 px-2 small" style="font-size:0.75rem;">
                    <i class="bi bi-download me-1"></i>Template CSV
                </a>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-2">
                    Unggah file <code>.xlsx</code> (Excel) atau <code>.csv</code> dengan urutan kolom:<br>
                    <strong>NIK | Nama Lengkap | L/P | Guru / Tenaga Kependidikan | Mapel / Jenis Tendik</strong>.
                    Data dengan NIK sama akan otomatis diperbarui.
                </p>
                <form action="<?= base_url('admin/gtk/import') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <input type="file" name="import_file" class="form-control form-control-sm" accept=".csv,.xlsx" required>
                    </div>
                    <button type="submit" class="btn btn-sm btn-outline-success w-100 fw-semibold">
                        <i class="bi bi-upload me-1"></i>Impor Data GTK
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Daftar GTK -->
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-bold">Daftar GTK Terdaftar (<?= count($gtkList) ?>)</span>
                    <form method="get" action="<?= base_url('admin/gtk') ?>" class="d-flex flex-wrap gap-2">
                        <select name="jenis" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                            <option value="">Semua Jenis GTK</option>
                            <option value="Guru" <?= ($typeFilter ?? '') === 'Guru' ? 'selected' : '' ?>>Guru</option>
                            <option value="Tenaga Kependidikan" <?= ($typeFilter ?? '') === 'Tenaga Kependidikan' ? 'selected' : '' ?>>Tenaga Kependidikan</option>
                        </select>
                        <div class="input-group input-group-sm" style="width:210px;">
                            <input type="search" name="q" class="form-control" value="<?= esc($query ?? '') ?>" placeholder="Cari nama / NIK / mapel...">
                            <button class="btn btn-sman9" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>NIK (Privat)</th>
                            <th>Nama Lengkap</th>
                            <th>JK</th>
                            <th>Jenis GTK</th>
                            <th>Mapel / Jenis Tendik</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($gtkList)): ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data Guru atau Tenaga Kependidikan.</td></tr>
                        <?php else: foreach ($gtkList as $g): ?>
                            <tr>
                                <td><code class="text-dark"><?= esc($g['nik']) ?></code></td>
                                <td class="fw-semibold">
                                    <?= esc($g['full_name']) ?>
                                    <?php if ((int) $g['is_active'] === 0): ?>
                                        <span class="badge text-bg-secondary ms-1">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $g['gender'] === 'P' ? 'P' : 'L' ?></td>
                                <td>
                                    <span class="badge <?= $g['gtk_type'] === 'Guru' ? 'text-bg-success' : 'text-bg-warning text-dark' ?>">
                                        <?= esc($g['gtk_type']) ?>
                                    </span>
                                </td>
                                <td><?= esc($g['subject_or_role'] ?? '-') ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-edit-gtk"
                                            data-nik="<?= esc($g['nik'], 'attr') ?>"
                                            data-name="<?= esc($g['full_name'], 'attr') ?>"
                                            data-gender="<?= esc($g['gender'], 'attr') ?>"
                                            data-type="<?= esc($g['gtk_type'], 'attr') ?>"
                                            data-detail="<?= esc($g['subject_or_role'] ?? '', 'attr') ?>"
                                            data-active="<?= (int) $g['is_active'] ?>"
                                            title="Edit GTK">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="<?= base_url('admin/gtk/delete/' . urlencode($g['nik'])) ?>" method="post" onsubmit="return confirm('Hapus data GTK ini?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus GTK"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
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
    const gtkType = document.getElementById('gtkType');
    const detailLabel = document.getElementById('gtkDetailLabel');
    const detailInput = document.getElementById('gtkDetail');

    function syncDetailField() {
        if (gtkType.value === 'Tenaga Kependidikan') {
            detailLabel.textContent = 'Jenis Tenaga Kependidikan *';
            detailInput.setAttribute('list', 'tendikOptions');
            detailInput.placeholder = 'Contoh: Kepala Tata Usaha, Pustakawan, Operator Dapodik...';
        } else {
            detailLabel.textContent = 'Mata Pelajaran *';
            detailInput.setAttribute('list', 'mapelOptions');
            detailInput.placeholder = 'Contoh: Matematika, Biologi, Bahasa Indonesia...';
        }
    }
    gtkType.addEventListener('change', syncDetailField);
    syncDetailField();

    const gtkForm = document.getElementById('gtkForm');
    const gtkNik = document.getElementById('gtkNik');
    const gtkHeading = document.getElementById('gtkFormHeading');
    const gtkSubmitBtn = document.getElementById('gtkSubmitBtn');
    const btnCancel = document.getElementById('btnCancelEditGtk');
    const statusWrap = document.getElementById('gtkStatusWrap');
    const createUrl = '<?= base_url('admin/gtk') ?>';
    const updateBaseUrl = '<?= base_url('admin/gtk/update') ?>';

    function resetGtkForm() {
        gtkForm.action = createUrl;
        gtkForm.reset();
        gtkNik.readOnly = false;
        gtkHeading.innerHTML = '<i class="bi bi-person-plus-fill text-success me-1"></i>Tambah Data GTK';
        gtkSubmitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Data GTK';
        btnCancel.classList.add('d-none');
        statusWrap.classList.add('d-none');
        syncDetailField();
    }

    document.querySelectorAll('.btn-edit-gtk').forEach(btn => {
        btn.addEventListener('click', function () {
            gtkForm.action = updateBaseUrl + '/' + encodeURIComponent(this.dataset.nik);
            gtkNik.value = this.dataset.nik || '';
            gtkNik.readOnly = true;
            document.getElementById('gtkName').value = this.dataset.name || '';
            document.getElementById('gtkGender').value = this.dataset.gender || 'L';
            gtkType.value = this.dataset.type || 'Guru';
            syncDetailField();
            detailInput.value = this.dataset.detail || '';
            document.getElementById('gtkActive').value = this.dataset.active === '0' ? '0' : '1';

            gtkHeading.innerHTML = '<i class="bi bi-pencil-square text-primary me-1"></i>Edit Data GTK';
            gtkSubmitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancel.classList.remove('d-none');
            statusWrap.classList.remove('d-none');
            document.getElementById('gtkFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('gtkName').focus();
        });
    });

    btnCancel?.addEventListener('click', resetGtkForm);
});
</script>
<?= $this->endSection() ?>
