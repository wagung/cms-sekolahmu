<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold py-3">Moderasi Komentar Pengunjung</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Pengirim</th>
                    <th>Artikel</th>
                    <th>Komentar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($comments as $cm): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($cm['author_name']) ?></div>
                            <div class="text-muted"><?= esc($cm['author_email']) ?></div>
                        </td>
                        <td><?= esc($cm['post_title'] ?? '-') ?></td>
                        <td><?= esc($cm['content']) ?></td>
                        <td>
                            <span class="badge <?= $cm['status'] === 'approved' ? 'text-bg-success' : ($cm['status'] === 'rejected' ? 'text-bg-danger' : 'text-bg-warning') ?>">
                                <?= esc($cm['status']) ?>
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="<?= base_url('admin/comments/moderate/' . $cm['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="approved">
                                    <button class="btn btn-sm btn-outline-success" title="Setujui"><i class="bi bi-check-lg"></i></button>
                                </form>
                                <form action="<?= base_url('admin/comments/moderate/' . $cm['id']) ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-sm btn-outline-warning" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                </form>
                                <form action="<?= base_url('admin/comments/moderate/' . $cm['id']) ?>" method="post" onsubmit="return confirm('Hapus komentar?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="status" value="delete">
                                    <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
