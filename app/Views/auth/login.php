<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Masuk Pengelola') ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #224820 0%, #32642d 55%, #1b4332 100%);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 1rem;
            border-top: 5px solid #fbbc05;
        }
        .btn-sman9 {
            background-color: #224820;
            color: #fff;
            border: none;
        }
        .btn-sman9:hover {
            background-color: #32642d;
            color: #fbbc05;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center py-5 px-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="card login-card shadow-lg border-0">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <img src="<?= base_url($settings['school_logo'] ?? 'assets/img/logo-sman9.svg') ?>" alt="Logo Sekolah" width="76" height="76" class="mb-2">
                            <h4 class="fw-bold mb-1" style="color:#224820;"><?= esc($settings['school_name'] ?? 'SMA NEGERI 20 BALIKPAPAN') ?></h4>
                            <p class="text-muted small mb-0"><strong>CMS Sekolahmu</strong> — Portal Login Administrator &amp; Pengelola Web</p>
                        </div>

                        <?php if (! empty($error ?? session()->getFlashdata('error'))): ?>
                            <div class="alert alert-danger d-flex align-items-center py-2 small" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= esc($error ?? session()->getFlashdata('error')) ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success d-flex align-items-center py-2 small" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <div><?= esc(session()->getFlashdata('success')) ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="post" action="<?= base_url('login') ?>" autocomplete="off">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label for="identity" class="form-label fw-semibold small">Username atau Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                    <input type="text" class="form-control" id="identity" name="identity" value="<?= esc(old('identity') ?? '') ?>" placeholder="Masukkan username atau email" required autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold small">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePwd" aria-label="Tampilkan sandi"><i class="bi bi-eye"></i></button>
                                </div>
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-sman9 btn-lg fw-semibold">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                                </button>
                            </div>
                        </form>

                        <div class="text-center border-top pt-3 mt-3">
                            <a href="<?= base_url('/') ?>" class="text-decoration-none small text-success fw-semibold">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda Website
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('togglePwd')?.addEventListener('click', function () {
            const pwd = document.getElementById('password');
            const isPwd = pwd.type === 'password';
            pwd.type = isPwd ? 'text' : 'password';
            this.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
        });
    </script>
</body>
</html>
