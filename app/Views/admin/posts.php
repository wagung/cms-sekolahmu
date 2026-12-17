<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<?php
$isAdmin = session()->get('role') === 'admin';
$pg      = $pagination ?? ['per_page' => 10, 'current_page' => 1, 'total_pages' => 1, 'total_items' => count($posts), 'start_item' => 1, 'end_item' => count($posts)];
$pageUrl = static function (int $page) use ($query, $typeFilter, $statusFilter): string {
    $params = [];
    if (! empty($query)) {
        $params['q'] = $query;
    }
    if (! empty($typeFilter)) {
        $params['type'] = $typeFilter;
    }
    if (! empty($statusFilter)) {
        $params['status'] = $statusFilter;
    }
    if ($page > 1) {
        $params['page'] = $page;
    }
    $qs = http_build_query($params);
    return base_url('admin/posts') . ($qs !== '' ? '?' . $qs : '');
};
?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">
                Daftar Tulisan <?= $isAdmin ? '&amp; Halaman Statis' : 'Saya' ?>
                <span class="badge text-bg-success ms-1"><?= (int) $pg['total_items'] ?></span>
            </h6>
            <a href="<?= base_url('admin/posts/create') ?>" class="btn btn-sm btn-sman9">
                <i class="bi bi-plus-lg me-1"></i>Tulis Baru
            </a>
        </div>

        <!-- Menu Pencarian & Filter -->
        <form method="get" action="<?= base_url('admin/posts') ?>" class="row g-2 align-items-center">
            <div class="col-12 col-md-5">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" class="form-control" value="<?= esc($query ?? '') ?>" placeholder="Cari judul, slug, tag, atau penulis...">
                </div>
            </div>
            <?php if ($isAdmin): ?>
            <div class="col-6 col-md-2">
                <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="post" <?= ($typeFilter ?? '') === 'post' ? 'selected' : '' ?>>Berita / Tulisan</option>
                    <option value="page" <?= ($typeFilter ?? '') === 'page' ? 'selected' : '' ?>>Halaman Statis</option>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="published" <?= ($statusFilter ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= ($statusFilter ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-sman9 px-3"><i class="bi bi-search me-1"></i>Cari</button>
                <?php if (! empty($query) || ! empty($typeFilter) || ! empty($statusFilter)): ?>
                    <a href="<?= base_url('admin/posts') ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Penulis</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($posts)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada tulisan yang sesuai dengan pencarian/filter.</td></tr>
                <?php else: foreach ($posts as $p): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($p['title']) ?></div>
                            <a href="<?= base_url('read/' . $p['slug']) ?>" target="_blank" class="text-muted text-decoration-none" style="font-size:0.78rem;">/read/<?= esc($p['slug']) ?></a>
                        </td>
                        <td><span class="badge <?= $p['post_type'] === 'page' ? 'text-bg-primary' : 'text-bg-secondary' ?>"><?= esc($p['post_type']) ?></span></td>
                        <td><?= esc($p['category_name'] ?? '-') ?></td>
                        <td class="text-nowrap"><?= esc(! empty($p['published_at']) ? date('d M Y', strtotime($p['published_at'])) : '-') ?></td>
                        <td><?= esc($p['author_name'] ?? '-') ?></td>
                        <td><span class="badge <?= $p['status'] === 'published' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= esc($p['status']) ?></span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="<?= base_url('admin/posts/edit/' . $p['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="<?= base_url('admin/posts/delete/' . $p['id']) ?>" method="post" onsubmit="return confirm('Hapus tulisan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Paginasi (10 Tulisan per Halaman) -->
    <?php if ($pg['total_items'] > 0): ?>
        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
            <div class="small text-muted">
                Menampilkan <strong><?= (int) $pg['start_item'] ?>–<?= (int) $pg['end_item'] ?></strong> dari <strong><?= (int) $pg['total_items'] ?></strong> tulisan (10 per halaman)
            </div>
            <?php if ($pg['total_pages'] > 1): ?>
                <nav aria-label="Paginasi Daftar Tulisan">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item <?= $pg['current_page'] <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link text-success" href="<?= esc($pageUrl(max(1, $pg['current_page'] - 1))) ?>" aria-label="Sebelumnya">&laquo;</a>
                        </li>
                        <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
                            <li class="page-item <?= $i === $pg['current_page'] ? 'active' : '' ?>">
                                <a class="page-link <?= $i === $pg['current_page'] ? 'bg-success border-success text-white' : 'text-success' ?>" href="<?= esc($pageUrl($i)) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item <?= $pg['current_page'] >= $pg['total_pages'] ? 'disabled' : '' ?>">
                            <a class="page-link text-success" href="<?= esc($pageUrl(min($pg['total_pages'], $pg['current_page'] + 1))) ?>" aria-label="Berikutnya">&raquo;</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
