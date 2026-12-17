<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Setup Selesai - CMS Sekolahmu') ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #224820 0%, #32642d 60%, #1b4332 100%); min-height: 100vh; }
        .finish-card { border-radius: 1rem; border-top: 5px solid #fbbc05; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center py-5 px-3">
<div class="container" style="max-width: 720px;">
    <div class="card finish-card border-0 shadow-lg">
        <div class="card-body p-4 p-md-5 text-center">
            <div class="display-3 text-success mb-2"><i class="bi bi-check-circle-fill"></i></div>
            <h3 class="fw-bold text-success mb-1">Setup CMS Sekolahmu Selesai!</h3>
            <p class="text-muted mb-4">
                Data identitas <strong><?= esc($schoolName ?? 'Sekolah Anda') ?></strong>, logo, alamat, sambutan kepala sekolah, serta visi &amp; misi telah berhasil diterapkan, dan seluruh data konten lama telah direset bersih.
            </p>

            <!-- PERINGATAN WAJIB HAPUS WIZARD -->
            <div class="alert alert-danger text-start border-2 border-danger shadow-sm mb-4">
                <h6 class="fw-bold text-danger mb-2">
                    <i class="bi bi-shield-fill-exclamation me-2"></i>TINDAKAN KEAMANAN WAJIB: HAPUS SETUP WIZARD!
                </h6>
                <p class="small mb-2">
                    Demi keamanan website Anda, <strong>hapus halaman Setup Wizard ini sekarang juga</strong>! Selama file wizard masih ada, siapa pun yang membuka <code>/install</code> dapat mereset ulang seluruh data tulisan, artikel, berita, galeri, dan tautan website Anda.
                </p>
                <div class="small bg-white rounded p-2 border mb-3">
                    <div class="fw-semibold mb-1">File yang akan dihapus (atau dapat dihapus manual):</div>
                    <ul class="mb-0 ps-3">
                        <li><code>app/Controllers/InstallWizardController.php</code></li>
                        <li><code>app/Views/install/</code></li>
                    </ul>
                </div>
                <form action="<?= base_url('install/self-destruct') ?>" method="post" onsubmit="return confirm('Hapus file Setup Wizard sekarang dan kunci akses /install secara permanen?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger fw-bold w-100">
                        <i class="bi bi-trash3-fill me-2"></i>Hapus File Wizard Sekarang &amp; Kunci Permanen (Disarankan)
                    </button>
                </form>
            </div>

            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="<?= base_url('/') ?>" class="btn btn-success px-4"><i class="bi bi-house-door-fill me-1"></i>Lihat Halaman Depan</a>
                <a href="<?= base_url('login') ?>" class="btn btn-outline-success px-4"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk Dashboard Admin</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
