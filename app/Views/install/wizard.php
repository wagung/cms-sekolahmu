<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Setup Wizard - CMS Sekolahmu') ?></title>
    <link rel="icon" type="image/x-icon" href="<?= base_url('favicon.ico?v=2') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #224820 0%, #32642d 60%, #1b4332 100%); min-height: 100vh; }
        .wizard-card { border-radius: 1rem; border-top: 5px solid #fbbc05; }
        .step-pill { font-size: 0.8rem; font-weight: 600; border-radius: 999px; padding: 0.4rem 0.85rem; background: #e9ecef; color: #495057; }
        .step-pill.active { background: #224820; color: #fbbc05; }
        .step-pill.done { background: #198754; color: #ffffff; }
        .btn-sman9 { background-color: #224820; color: #fff; border: none; }
        .btn-sman9:hover { background-color: #32642d; color: #fbbc05; }
    </style>
</head>
<body class="py-4 px-2 px-md-3">
<div class="container" style="max-width: 860px;">
    <div class="text-center text-white mb-4">
        <span class="badge text-bg-warning text-dark px-3 py-2 mb-2 fw-bold">CMS SEKOLAHMU — SETUP WIZARD</span>
        <h2 class="fw-bold mb-1">Pengaturan Awal Website Sekolah</h2>
        <p class="small opacity-75 mb-0">Ikuti 5 langkah berikut untuk mengatur identitas, logo, alamat, kepala sekolah, sambutan, serta visi &amp; misi sekolah Anda.</p>
    </div>

    <!-- Peringatan Reset Data -->
    <div class="alert alert-danger border-0 shadow-sm small d-flex align-items-start gap-2 mb-3">
        <i class="bi bi-exclamation-octagon-fill fs-5 flex-shrink-0"></i>
        <div>
            <strong>PERHATIAN PENTING:</strong> Menyelesaikan wizard ini akan <strong>MERESET &amp; MENGHAPUS seluruh data konten lama</strong> (tulisan/artikel, berita, komentar, galeri foto/video/media sosial, slider, kutipan, tautan/link, pesan masuk, alumni, dan GTK). Setelah selesai, <strong>segera hapus halaman wizard ini</strong> agar tidak dapat dijalankan ulang oleh pihak lain.
        </div>
    </div>

    <?php if ($errs = session()->getFlashdata('errors')): ?>
        <div class="alert alert-warning small shadow-sm">
            <strong>Mohon periksa isian berikut:</strong>
            <ul class="mb-0 ps-3 mt-1">
                <?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card wizard-card border-0 shadow-lg">
        <div class="card-body p-3 p-md-4">
            <!-- Progress Bar & Step Indicators -->
            <div class="d-flex flex-wrap justify-content-between gap-2 mb-3" id="stepIndicators">
                <span class="step-pill active" data-step="1">1. Identitas &amp; Logo</span>
                <span class="step-pill" data-step="2">2. Alamat &amp; Kontak</span>
                <span class="step-pill" data-step="3">3. Kepala Sekolah</span>
                <span class="step-pill" data-step="4">4. Profil, Visi &amp; Misi</span>
                <span class="step-pill" data-step="5">5. Konfirmasi Reset</span>
            </div>
            <div class="progress mb-4" style="height: 8px;">
                <div class="progress-bar bg-success" id="wizardProgress" role="progressbar" style="width: 20%;"></div>
            </div>

            <form id="wizardForm" action="<?= base_url('install/run') ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>

                <!-- STEP 1: IDENTITAS & LOGO -->
                <div class="wizard-step" data-step="1">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-building me-2"></i>Langkah 1: Identitas Dasar &amp; Logo Sekolah</h5>
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Nama Sekolah *</label>
                            <input type="text" name="school_name" id="wSchoolName" class="form-control" value="<?= esc(old('school_name') ?? '') ?>" placeholder="Contoh: SMA NEGERI 1 NUSANTARA" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">NPSN</label>
                            <input type="text" name="school_npsn" class="form-control" value="<?= esc(old('school_npsn') ?? '') ?>" placeholder="Contoh: 30404584">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Moto / Tagline Sekolah *</label>
                            <input type="text" name="school_tagline" id="wTagline" class="form-control" value="<?= esc(old('school_tagline') ?? '') ?>" placeholder="Contoh: Berkarakter, Berprestasi, dan Berwawasan Lingkungan" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Akreditasi</label>
                            <input type="text" name="school_accreditation" class="form-control" value="<?= esc(old('school_accreditation') ?? 'A (Unggul)') ?>">
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded border bg-light d-flex flex-column flex-sm-row align-items-center gap-3">
                                <img id="wLogoPreview" src="<?= base_url('assets/img/logo-sman9.svg') ?>" alt="Logo Preview" width="80" height="80" class="rounded-circle bg-white p-1 border object-fit-contain">
                                <div class="flex-grow-1 w-100">
                                    <label class="form-label small fw-bold mb-1">Logo Sekolah (PNG / JPG / WebP, Maks. 2 MB)</label>
                                    <input type="file" name="school_logo" id="wLogoInput" class="form-control form-control-sm" accept=".png,.jpg,.jpeg,.webp">
                                    <div class="form-text small">Kosongkan jika ingin memakai logo bawaan sementara.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: ALAMAT & KONTAK -->
                <div class="wizard-step d-none" data-step="2">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-geo-alt-fill me-2"></i>Langkah 2: Alamat, Kontak &amp; Media Sosial</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat Lengkap Sekolah *</label>
                            <textarea name="school_address" id="wAddress" rows="2" class="form-control" placeholder="Jl. Pendidikan No. 1, Kelurahan, Kecamatan, Kota, Provinsi" required><?= esc(old('school_address') ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor Telepon Sekolah *</label>
                            <input type="text" name="school_phone" id="wPhone" class="form-control" value="<?= esc(old('school_phone') ?? '') ?>" placeholder="(0542) 123456" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email Resmi Sekolah *</label>
                            <input type="email" name="school_email" id="wEmail" class="form-control" value="<?= esc(old('school_email') ?? '') ?>" placeholder="info@sekolah.sch.id" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">URL Facebook (Opsional)</label>
                            <input type="url" name="social_facebook" class="form-control form-control-sm" value="<?= esc(old('social_facebook') ?? '') ?>" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">URL Instagram (Opsional)</label>
                            <input type="url" name="social_instagram" class="form-control form-control-sm" value="<?= esc(old('social_instagram') ?? '') ?>" placeholder="https://instagram.com/...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">URL YouTube (Opsional)</label>
                            <input type="url" name="social_youtube" class="form-control form-control-sm" value="<?= esc(old('social_youtube') ?? '') ?>" placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Teks Copyright Footer (Opsional)</label>
                            <input type="text" name="footer_copyright" class="form-control form-control-sm" value="<?= esc(old('footer_copyright') ?? '') ?>" placeholder="Otomatis terisi dari nama sekolah jika dikosongkan">
                        </div>
                    </div>
                </div>

                <!-- STEP 3: KEPALA SEKOLAH & SAMBUTAN -->
                <div class="wizard-step d-none" data-step="3">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-person-badge-fill me-2"></i>Langkah 3: Kepala Sekolah &amp; Sambutan</h5>
                    <div class="row g-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Nama Lengkap Kepala Sekolah &amp; Gelar *</label>
                            <input type="text" name="principal_name" id="wPrincipalName" class="form-control" value="<?= esc(old('principal_name') ?? '') ?>" placeholder="Contoh: Dr. H. Ahmad Suryadi, M.Pd." required>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Jabatan</label>
                            <input type="text" name="principal_title" class="form-control" value="<?= esc(old('principal_title') ?? 'Kepala Sekolah') ?>">
                        </div>
                        <div class="col-12">
                            <div class="p-3 rounded border bg-light d-flex flex-column flex-sm-row align-items-center gap-3">
                                <img id="wPrincipalPreview" src="<?= base_url('assets/img/kepala-sekolah.svg') ?>" alt="Foto Kepala Sekolah" width="76" height="88" class="rounded bg-white p-1 border object-fit-cover">
                                <div class="flex-grow-1 w-100">
                                    <label class="form-label small fw-bold mb-1">Foto Kepala Sekolah (PNG / JPG / WebP, Maks. 2 MB)</label>
                                    <input type="file" name="principal_photo" id="wPrincipalInput" class="form-control form-control-sm" accept=".png,.jpg,.jpeg,.webp">
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Ringkasan Sambutan untuk Sidebar (Opsional)</label>
                            <textarea name="principal_excerpt" rows="2" class="form-control" placeholder="Otomatis dipotong dari sambutan lengkap jika dikosongkan"><?= esc(old('principal_excerpt') ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Sambutan Lengkap Kepala Sekolah *</label>
                            <textarea name="principal_welcome" id="wWelcome" rows="5" class="form-control" placeholder="Tuliskan kata sambutan lengkap kepala sekolah..." required><?= esc(old('principal_welcome') ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- STEP 4: PROFIL, VISI & MISI -->
                <div class="wizard-step d-none" data-step="4">
                    <h5 class="fw-bold text-success mb-3"><i class="bi bi-bullseye me-2"></i>Langkah 4: Profil Singkat, Visi &amp; Misi Sekolah</h5>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Profil Singkat Sekolah</label>
                            <textarea name="school_profile" rows="3" class="form-control" placeholder="Sejarah singkat, keunggulan, dan gambaran umum sekolah..."><?= esc(old('school_profile') ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Visi Sekolah *</label>
                            <textarea name="school_vision" id="wVision" rows="2" class="form-control" placeholder="Contoh: Terwujudnya peserta didik yang beriman, cerdas, terampil, dan berwawasan global." required><?= esc(old('school_vision') ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Misi Sekolah (Tulis satu poin misi per baris) *</label>
                            <textarea name="school_mission" id="wMission" rows="5" class="form-control" placeholder="Meningkatkan keimanan dan ketakwaan warga sekolah.&#10;Melaksanakan pembelajaran aktif, inovatif, dan kolaboratif.&#10;Mengembangkan potensi akademik dan non-akademik siswa." required><?= esc(old('school_mission') ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- STEP 5: KONFIRMASI RESET & ADMIN -->
                <div class="wizard-step d-none" data-step="5">
                    <h5 class="fw-bold text-danger mb-3"><i class="bi bi-shield-exclamation me-2"></i>Langkah 5: Konfirmasi Reset Data &amp; Selesai</h5>

                    <div class="card bg-light border mb-3">
                        <div class="card-body small">
                            <div class="fw-bold text-success mb-2">Ringkasan Pengaturan Baru:</div>
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Nama Sekolah</dt><dd class="col-sm-8" id="sumName">-</dd>
                                <dt class="col-sm-4">Moto Sekolah</dt><dd class="col-sm-8" id="sumTagline">-</dd>
                                <dt class="col-sm-4">Alamat &amp; Email</dt><dd class="col-sm-8" id="sumContact">-</dd>
                                <dt class="col-sm-4">Kepala Sekolah</dt><dd class="col-sm-8 mb-0" id="sumPrincipal">-</dd>
                            </dl>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email Administrator Baru (Opsional)</label>
                            <input type="email" name="admin_email" class="form-control form-control-sm" placeholder="Kosongkan jika tetap memakai email admin saat ini">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Ganti Kata Sandi Admin (Opsional, Min. 8 karakter)</label>
                            <input type="password" name="admin_password" class="form-control form-control-sm" placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                        </div>
                    </div>

                    <div class="alert alert-danger small">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="confirmReset" name="confirm_reset" required>
                            <label class="form-check-label fw-semibold" for="confirmReset">
                                Saya memahami dan menyetujui bahwa menjalankan wizard ini akan <strong>MERESET &amp; MENGHAPUS seluruh data lama</strong> (tulisan/artikel, berita, komentar, galeri foto/video/media sosial, slider, kutipan, tautan/link, pesan masuk, alumni, dan GTK), serta saya akan menghapus file wizard setelah selesai.
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="d-flex justify-content-between align-items-center pt-3 mt-4 border-top">
                    <button type="button" id="btnPrev" class="btn btn-outline-secondary d-none">
                        <i class="bi bi-arrow-left me-1"></i>Sebelumnya
                    </button>
                    <div class="ms-auto d-flex gap-2">
                        <button type="button" id="btnNext" class="btn btn-sman9 px-4">
                            Selanjutnya <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                        <button type="submit" id="btnFinish" class="btn btn-danger px-4 fw-bold d-none">
                            <i class="bi bi-check2-circle me-1"></i>Terapkan &amp; Reset Data Sekarang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let currentStep = 1;
    const totalSteps = 5;
    const steps = document.querySelectorAll('.wizard-step');
    const pills = document.querySelectorAll('#stepIndicators .step-pill');
    const progressBar = document.getElementById('wizardProgress');
    const btnPrev = document.getElementById('btnPrev');
    const btnNext = document.getElementById('btnNext');
    const btnFinish = document.getElementById('btnFinish');

    function showStep(step) {
        currentStep = step;
        steps.forEach(el => el.classList.toggle('d-none', Number(el.dataset.step) !== step));
        pills.forEach(p => {
            const s = Number(p.dataset.step);
            p.classList.remove('active', 'done');
            if (s < step) p.classList.add('done');
            else if (s === step) p.classList.add('active');
        });
        progressBar.style.width = (step / totalSteps * 100) + '%';
        btnPrev.classList.toggle('d-none', step === 1);
        btnNext.classList.toggle('d-none', step === totalSteps);
        btnFinish.classList.toggle('d-none', step !== totalSteps);

        if (step === totalSteps) {
            document.getElementById('sumName').textContent = document.getElementById('wSchoolName').value || '-';
            document.getElementById('sumTagline').textContent = document.getElementById('wTagline').value || '-';
            document.getElementById('sumContact').textContent = (document.getElementById('wAddress').value || '-') + ' | ' + (document.getElementById('wEmail').value || '-');
            document.getElementById('sumPrincipal').textContent = document.getElementById('wPrincipalName').value || '-';
        }
    }

    function validateCurrentStep() {
        const activePane = document.querySelector('.wizard-step[data-step="' + currentStep + '"]');
        const fields = activePane.querySelectorAll('input[required], textarea[required], select[required]');
        for (const f of fields) {
            if (!f.checkValidity()) {
                f.reportValidity();
                return false;
            }
        }
        return true;
    }

    btnNext.addEventListener('click', () => {
        if (validateCurrentStep() && currentStep < totalSteps) {
            showStep(currentStep + 1);
        }
    });

    btnPrev.addEventListener('click', () => {
        if (currentStep > 1) showStep(currentStep - 1);
    });

    // Live image previews
    function bindPreview(inputId, imgId) {
        document.getElementById(inputId)?.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = ev => { document.getElementById(imgId).src = ev.target.result; };
            reader.readAsDataURL(file);
        });
    }
    bindPreview('wLogoInput', 'wLogoPreview');
    bindPreview('wPrincipalInput', 'wPrincipalPreview');

    showStep(1);
});
</script>
</body>
</html>
