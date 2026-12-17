<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold py-3">Pesan Masuk (Hubungi Kami)</div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Pengirim</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pesan masuk.</td></tr>
                <?php else: foreach ($messages as $m): ?>
                    <tr>
                        <td>
                            <div class="fw-semibold"><?= esc($m['full_name']) ?></div>
                            <div class="text-muted"><?= esc($m['email']) ?></div>
                        </td>
                        <td><?= esc($m['message']) ?></td>
                        <td><?= esc($m['created_at']) ?></td>
                        <td><span class="badge <?= (int) $m['is_read'] ? 'text-bg-secondary' : 'text-bg-primary' ?>"><?= (int) $m['is_read'] ? 'Dibaca' : 'Baru' ?></span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <?php if (! (int) $m['is_read']): ?>
                                    <form action="<?= base_url('admin/messages/read/' . $m['id']) ?>" method="post">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-success"><i class="bi bi-check2"></i></button>
                                    </form>
                                <?php endif; ?>
                                <form action="<?= base_url('admin/messages/delete/' . $m['id']) ?>" method="post" onsubmit="return confirm('Hapus pesan?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Pendaftaran Alumni</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Nama</th><th>Lulus</th><th>Email / Telp</th><th>Aktivitas</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($alumni)): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada pendaftar alumni.</td></tr>
                        <?php else: foreach ($alumni as $al): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($al['full_name']) ?></td>
                                <td><?= esc($al['graduation_year']) ?></td>
                                <td><?= esc($al['email']) ?><br><span class="text-muted"><?= esc($al['phone']) ?></span></td>
                                <td><?= esc($al['current_activity']) ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Pelanggan Newsletter (<?= count($subscribers) ?>)</div>
            <ul class="list-group list-group-flush small">
                <?php if (empty($subscribers)): ?>
                    <li class="list-group-item text-muted">Belum ada pelanggan.</li>
                <?php else: foreach ($subscribers as $s): ?>
                    <li class="list-group-item"><?= esc($s['email']) ?></li>
                <?php endforeach; endif; ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
