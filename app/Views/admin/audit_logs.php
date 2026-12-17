<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold py-3">
        <i class="bi bi-shield-check text-success me-2"></i>Log Audit Keamanan (100 Aktivitas Terakhir)
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr><th>Waktu</th><th>User</th><th>Aksi</th><th>Deskripsi</th><th>IP Address</th></tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $lg): ?>
                    <tr>
                        <td class="text-nowrap"><?= esc($lg['created_at']) ?></td>
                        <td class="fw-semibold"><?= esc($lg['username']) ?></td>
                        <td>
                            <?php
                            $badge = 'text-bg-secondary';
                            if (str_contains($lg['action'], 'DENIED') || str_contains($lg['action'], 'FAILED') || str_contains($lg['action'], 'LIMIT')) {
                                $badge = 'text-bg-danger';
                            } elseif (str_contains($lg['action'], 'SUCCESS')) {
                                $badge = 'text-bg-success';
                            }
                            ?>
                            <span class="badge <?= $badge ?>"><?= esc($lg['action']) ?></span>
                        </td>
                        <td><?= esc($lg['description']) ?></td>
                        <td><code><?= esc($lg['ip_address']) ?></code></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
