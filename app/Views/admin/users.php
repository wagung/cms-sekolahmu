<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Tambah Pengguna Baru</div>
            <div class="card-body">
                <form action="<?= base_url('admin/users') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Username *</label>
                        <input type="text" name="username" class="form-control form-control-sm" value="<?= esc(old('username') ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Nama Lengkap *</label>
                        <input type="text" name="full_name" class="form-control form-control-sm" value="<?= esc(old('full_name') ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Email *</label>
                        <input type="email" name="email" class="form-control form-control-sm" value="<?= esc(old('email') ?? '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Kata Sandi (Min. 8 karakter) *</label>
                        <input type="password" name="password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Hak Akses (Role) *</label>
                        <select name="role" class="form-select form-select-sm" required>
                            <option value="editor">Pengelola Web Biasa (Editor)</option>
                            <option value="admin">Administrator (Akses Penuh)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sman9 btn-sm w-100">Buat Akun</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Daftar Pengguna Sistem</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr><th>Username</th><th>Nama &amp; Email</th><th>Role</th><th>Status</th><th>Login Terakhir</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($u['username']) ?></td>
                                <td><?= esc($u['full_name']) ?><br><span class="text-muted"><?= esc($u['email']) ?></span></td>
                                <td><span class="badge <?= $u['role'] === 'admin' ? 'text-bg-warning text-dark' : 'text-bg-success' ?>"><?= $u['role'] === 'admin' ? 'Administrator' : 'Pengelola Web' ?></span></td>
                                <td><span class="badge <?= (int) $u['is_active'] ? 'text-bg-primary' : 'text-bg-secondary' ?>"><?= (int) $u['is_active'] ? 'Aktif' : 'Nonaktif' ?></span></td>
                                <td><?= esc($u['last_login_at'] ?? '-') ?></td>
                                <td>
                                    <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                                        <div class="d-flex gap-1">
                                            <form action="<?= base_url('admin/users/toggle/' . $u['id']) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <button class="btn btn-sm btn-outline-secondary" title="Aktif/Nonaktif"><i class="bi bi-power"></i></button>
                                            </form>
                                            <form action="<?= base_url('admin/users/delete/' . $u['id']) ?>" method="post" onsubmit="return confirm('Hapus user ini?')">
                                                <?= csrf_field() ?>
                                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">(Anda)</span>
                                    <?php endif; ?>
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
