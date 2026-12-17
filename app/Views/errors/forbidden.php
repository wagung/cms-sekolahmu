<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? '403 - Akses Ditolak') ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm text-center p-4">
                    <div class="card-body">
                        <div class="display-1 text-danger mb-3"><i class="bi bi-shield-lock-fill"></i></div>
                        <h2 class="fw-bold text-dark">403 - Akses Ditolak</h2>
                        <p class="text-muted mb-4"><?= esc($message ?? 'Anda tidak memiliki hak akses untuk membuka halaman ini.') ?></p>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-success"><i class="bi bi-speedometer2 me-1"></i>Kembali ke Dashboard</a>
                            <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary"><i class="bi bi-house me-1"></i>Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
