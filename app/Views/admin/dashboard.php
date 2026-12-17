<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php $isAdmin = session()->get('role') === 'admin'; ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success">
            <div class="card-body">
                <div class="small text-muted">Berita Dipublikasi</div>
                <div class="fs-3 fw-bold text-success"><?= (int) $stats['posts'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-warning">
            <div class="card-body">
                <div class="small text-muted">Komentar Pending</div>
                <div class="fs-3 fw-bold text-warning"><?= (int) $stats['comments'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary">
            <div class="card-body">
                <div class="small text-muted">Pesan Belum Dibaca</div>
                <div class="fs-3 fw-bold text-primary"><?= (int) $stats['messages'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm border-start border-4 border-dark">
            <div class="card-body">
                <div class="small text-muted">Album &amp; Video</div>
                <div class="fs-3 fw-bold"><?= (int) $stats['albums'] ?> / <?= (int) $stats['videos'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="alert <?= $isAdmin ? 'alert-warning' : 'alert-info' ?> small d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-info-circle-fill fs-5"></i>
    <div>
        <?php if ($isAdmin): ?>
            Anda masuk sebagai <strong>Administrator</strong>. Anda memiliki akses penuh terhadap seluruh konten, halaman statis, manajemen pengguna, pengaturan website, slider, tautan, dan log audit keamanan.
        <?php else: ?>
            Anda masuk sebagai <strong>Pengelola Web Biasa</strong>. Anda dapat menulis/mengelola berita Anda sendiri, mengelola galeri foto/video, kutipan, moderasi komentar, dan melihat pesan masuk. Pengaturan sistem &amp; manajemen pengguna khusus untuk Administrator.
        <?php endif; ?>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="fw-bold mb-0">Tulisan &amp; Halaman Terbaru</h6>
        <a href="<?= base_url('admin/posts/create') ?>" class="btn btn-sm btn-sman9"><i class="bi bi-plus-lg me-1"></i>Tulis Berita</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Dibaca</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentPosts as $p): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($p['title']) ?></td>
                        <td><span class="badge text-bg-secondary"><?= esc($p['post_type']) ?></span></td>
                        <td><?= esc($p['author_name'] ?? '-') ?></td>
                        <td><span class="badge <?= $p['status'] === 'published' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= esc($p['status']) ?></span></td>
                        <td><?= (int) $p['views'] ?></td>
                        <td><?= esc(date('d M Y', strtotime($p['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
