<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0 text-success"><i class="bi bi-cloud-arrow-down-fill me-2"></i>Backup Aplikasi, Database &amp; Konten Web</h5>
        <div class="small text-muted">Arsip backup disimpan secara privat di <code>writable/backups/</code> dan hanya dapat diunduh oleh Administrator.</div>
    </div>
</div>

<!-- 3 Kartu Aksi Backup -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 border-top border-4 border-success">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-database-fill-down fs-4 text-success"></i>
                    <h6 class="fw-bold mb-0">Backup Database (.sql)</h6>
                </div>
                <p class="small text-muted flex-grow-1">
                    Mencadangkan seluruh struktur tabel dan isi data (berita, halaman, GTK, galeri, pengguna, komentar, pengaturan, log audit) dalam format SQL siap restore.
                </p>
                <form action="<?= base_url('admin/backup/create') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="backup_type" value="database">
                    <button type="submit" class="btn btn-sm btn-sman9 w-100">
                        <i class="bi bi-download me-1"></i>Buat Backup Database
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 border-top border-4 border-warning">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-images fs-4 text-warning"></i>
                    <h6 class="fw-bold mb-0">Backup Konten &amp; Media</h6>
                </div>
                <p class="small text-muted flex-grow-1">
                    Mengarsipkan seluruh file unggahan konten web (foto berita, album galeri, slider beranda, foto GTK, logo sekolah, dan berkas alumni) dalam format <code><?= $hasZip ? '.zip' : '.tar.gz' ?></code>.
                </p>
                <form action="<?= base_url('admin/backup/create') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="backup_type" value="media">
                    <button type="submit" class="btn btn-sm btn-warning text-dark fw-semibold w-100">
                        <i class="bi bi-archive-fill me-1"></i>Buat Backup Konten
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100 border-top border-4 border-primary">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-box-seam-fill fs-4 text-primary"></i>
                    <h6 class="fw-bold mb-0">Backup Penuh (Lengkap)</h6>
                </div>
                <p class="small text-muted flex-grow-1">
                    Paket lengkap berisi <strong>kode aplikasi (<code>app/</code>, <code>public/</code>) + dump database SQL + seluruh media konten</strong> dalam satu arsip <code><?= $hasZip ? '.zip' : '.tar.gz' ?></code> siap migrasi.
                </p>
                <form action="<?= base_url('admin/backup/create') ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="backup_type" value="full">
                    <button type="submit" class="btn btn-sm btn-primary w-100">
                        <i class="bi bi-shield-check me-1"></i>Buat Backup Penuh
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Daftar File Backup Tersimpan -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history text-success me-2"></i>Riwayat File Backup Tersimpan (<?= count($backups) ?>)</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nama File</th>
                    <th>Jenis Backup</th>
                    <th>Ukuran</th>
                    <th>Waktu Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($backups)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada file backup. Klik salah satu tombol di atas untuk membuat cadangan.</td></tr>
                <?php else: foreach ($backups as $b): ?>
                    <?php
                    $kb = $b['size'] / 1024;
                    $sizeLabel = $kb >= 1024 ? number_format($kb / 1024, 2) . ' MB' : number_format($kb, 1) . ' KB';
                    ?>
                    <tr>
                        <td><code class="fw-semibold text-dark"><?= esc($b['name']) ?></code></td>
                        <td><span class="badge text-bg-secondary"><?= esc($b['type']) ?></span></td>
                        <td><?= esc($sizeLabel) ?></td>
                        <td><?= esc($b['created_at']) ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?= base_url('admin/backup/download/' . urlencode($b['name'])) ?>" class="btn btn-sm btn-outline-success" title="Unduh Backup">
                                    <i class="bi bi-download me-1"></i>Unduh
                                </a>
                                <form action="<?= base_url('admin/backup/delete/' . urlencode($b['name'])) ?>" method="post" onsubmit="return confirm('Hapus file backup ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Backup"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
