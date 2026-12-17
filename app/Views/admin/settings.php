<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .tox-tinymce {
        border-radius: 0.375rem !important;
        border-color: #dee2e6 !important;
    }
    .welcome-preview-body img { max-width: 100%; height: auto; border-radius: 0.35rem; }
    .welcome-preview-body blockquote {
        border-left: 4px solid #fbbc05;
        padding: 0.5rem 1rem;
        background: rgba(50, 100, 45, 0.06);
        border-radius: 0.25rem;
    }
    .welcome-preview-body table { width: 100%; border-collapse: collapse; margin-bottom: 1rem; }
    .welcome-preview-body table th, .welcome-preview-body table td { border: 1px solid #ced4da; padding: 0.45rem 0.7rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold py-3">Pengaturan Identitas Sekolah &amp; Sambutan Kepala Sekolah</div>
    <div class="card-body">
        <form id="settingsForm" action="<?= base_url('admin/settings') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <!-- Logo Sekolah -->
                <div class="col-12">
                    <div class="p-3 rounded border bg-light d-flex flex-column flex-sm-row align-items-center gap-3">
                        <img id="schoolLogoPreview" src="<?= base_url($settings['school_logo'] ?? 'assets/img/logo-sman9.svg') ?>" alt="Logo Sekolah" width="84" height="84" class="rounded-circle bg-white p-1 border shadow-sm object-fit-contain flex-shrink-0">
                        <div class="flex-grow-1 w-100">
                            <label for="schoolLogoInput" class="form-label small fw-bold mb-1">Logo Sekolah (PNG / JPG / WebP, Maks. 2 MB)</label>
                            <input type="file" id="schoolLogoInput" name="school_logo" class="form-control form-control-sm mb-2" accept=".png,.jpg,.jpeg,.webp">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span class="form-text m-0 small">Disarankan gambar persegi (rasio 1:1) dengan latar belakang transparan (PNG).</span>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input" type="checkbox" id="resetSchoolLogo" name="reset_school_logo" value="1">
                                    <label class="form-check-label small text-muted" for="resetSchoolLogo">Kembalikan ke logo bawaan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Sekolah</label>
                    <input type="text" name="school_name" class="form-control" value="<?= esc($settings['school_name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tagline / Slogan</label>
                    <input type="text" name="school_tagline" class="form-control" value="<?= esc($settings['school_tagline'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Email Resmi</label>
                    <input type="email" name="school_email" class="form-control" value="<?= esc($settings['school_email'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Telepon</label>
                    <input type="text" name="school_phone" class="form-control" value="<?= esc($settings['school_phone'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">NPSN</label>
                    <input type="text" name="school_npsn" class="form-control" value="<?= esc($settings['school_npsn'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Alamat Sekolah</label>
                    <input type="text" name="school_address" class="form-control" value="<?= esc($settings['school_address'] ?? '') ?>">
                </div>
                <hr class="my-2">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Kepala Sekolah</label>
                    <input type="text" id="principalNameInput" name="principal_name" class="form-control" value="<?= esc($settings['principal_name'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Jabatan</label>
                    <input type="text" id="principalTitleInput" name="principal_title" class="form-control" value="<?= esc($settings['principal_title'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <div class="p-3 rounded border bg-light d-flex flex-column flex-sm-row align-items-center gap-3">
                        <img id="principalPhotoPreview" src="<?= base_url($settings['principal_photo'] ?? 'assets/img/kepala-sekolah.svg') ?>" alt="Foto Kepala Sekolah" width="84" height="96" class="rounded bg-white p-1 border shadow-sm object-fit-cover flex-shrink-0">
                        <div class="flex-grow-1 w-100">
                            <label for="principalPhotoInput" class="form-label small fw-bold mb-1">Foto Kepala Sekolah (PNG / JPG / WebP, Maks. 2 MB)</label>
                            <input type="file" id="principalPhotoInput" name="principal_photo" class="form-control form-control-sm mb-2" accept=".png,.jpg,.jpeg,.webp">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span class="form-text m-0 small">Tampil pada kartu Sambutan Kepala Sekolah di sidebar halaman depan.</span>
                                <div class="form-check form-check-inline m-0">
                                    <input class="form-check-input" type="checkbox" id="resetPrincipalPhoto" name="reset_principal_photo" value="1">
                                    <label class="form-check-label small text-muted" for="resetPrincipalPhoto">Kembalikan ke foto bawaan</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Ringkasan Sambutan (Sidebar)</label>
                    <textarea name="principal_excerpt" rows="2" class="form-control"><?= esc($settings['principal_excerpt'] ?? '') ?></textarea>
                </div>

                <!-- TinyMCE WYSIWYG Editor + Live Preview for Principal Welcome -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="principalWelcomeInput" class="form-label small fw-semibold mb-0">Sambutan Lengkap Kepala Sekolah (TinyMCE — Upload Gambar &amp; Tabel)</label>
                        <ul class="nav nav-pills small" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active py-1 px-3" id="welcome-editor-tab" data-bs-toggle="tab" data-bs-target="#welcome-editor-pane" type="button" role="tab">
                                    <i class="bi bi-fonts me-1"></i>Editor TinyMCE
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-1 px-3" id="welcome-preview-tab" data-bs-toggle="tab" data-bs-target="#welcome-preview-pane" type="button" role="tab">
                                    <i class="bi bi-eye me-1"></i>Pratinjau
                                </button>
                            </li>
                        </ul>
                    </div>
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="welcome-editor-pane" role="tabpanel">
                            <textarea name="principal_welcome" id="principalWelcomeInput" rows="10" class="form-control"><?= esc($settings['principal_welcome'] ?? '') ?></textarea>
                            <div class="form-text small">Mendukung format teks, penyisipan &amp; upload gambar, serta pembuatan tabel.</div>
                        </div>
                        <div class="tab-pane fade" id="welcome-preview-pane" role="tabpanel">
                            <div class="border rounded bg-white p-3 p-md-4" style="min-height: 300px;">
                                <h5 class="fw-bold text-success mb-1" id="previewPrincipalName"><?= esc($settings['principal_name'] ?? '') ?></h5>
                                <div class="small text-muted border-bottom pb-2 mb-3" id="previewPrincipalTitle"><?= esc($settings['principal_title'] ?? 'Kepala Sekolah') ?></div>
                                <div id="welcomePreviewBody" class="welcome-preview-body lh-lg"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Facebook URL</label>
                    <input type="url" name="social_facebook" class="form-control" value="<?= esc($settings['social_facebook'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Instagram URL</label>
                    <input type="url" name="social_instagram" class="form-control" value="<?= esc($settings['social_instagram'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">YouTube URL</label>
                    <input type="url" name="social_youtube" class="form-control" value="<?= esc($settings['social_youtube'] ?? '') ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Teks Copyright Footer</label>
                    <input type="text" name="footer_copyright" class="form-control" value="<?= esc($settings['footer_copyright'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label for="homePostsPerPage" class="form-label small fw-semibold">Batasan Tulisan Terbaru / Halaman</label>
                    <input type="number" id="homePostsPerPage" name="home_posts_per_page" class="form-control" min="1" max="30" value="<?= esc($settings['home_posts_per_page'] ?? '5') ?>" required>
                    <div class="form-text small">Jumlah item per halaman pada bagian Tulisan Terbaru (1–30).</div>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-sman9 px-4"><i class="bi bi-save me-1"></i>Simpan Pengaturan</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/tinymce@7.6.1/tinymce.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const uploadUrl = '<?= base_url('admin/editor/upload-image') ?>';
    const csrfName  = '<?= csrf_token() ?>';
    const csrfHash  = '<?= csrf_hash() ?>';

    tinymce.init({
        selector: '#principalWelcomeInput',
        license_key: 'gpl',
        height: 360,
        menubar: 'file edit view insert format tools table',
        plugins: 'table image media link lists code fullscreen wordcount autolink charmap searchreplace visualblocks',
        toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table image media link blockquote | removeformat code fullscreen',
        image_caption: true,
        automatic_uploads: true,
        relative_urls: false,
        remove_script_host: false,
        convert_urls: false,
        file_picker_types: 'image',
        table_default_attributes: { border: '1' },
        table_default_styles: { 'border-collapse': 'collapse', width: '100%' },
        content_style: 'body { font-family: "Segoe UI", Arial, sans-serif; font-size: 15px; line-height: 1.65; } img { max-width: 100%; height: auto; } table { border-collapse: collapse; width: 100%; } table td, table th { border: 1px solid #ced4da; padding: 6px 10px; }',
        images_upload_handler: (blobInfo) => new Promise((resolve, reject) => {
            const formData = new FormData();
            formData.append('file', blobInfo.blob(), blobInfo.filename());
            formData.append(csrfName, csrfHash);

            fetch(uploadUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfHash },
                body: formData
            })
            .then(async (res) => {
                const data = await res.json();
                if (!res.ok || !data.location) {
                    throw new Error(data.error || 'Gagal mengunggah gambar.');
                }
                resolve(data.location);
            })
            .catch((err) => reject(err.message || 'Gagal mengunggah gambar.'));
        })
    });

    function getWelcomeHtml() {
        const ed = tinymce.get('principalWelcomeInput');
        if (ed) {
            ed.save();
            return ed.getContent();
        }
        return document.getElementById('principalWelcomeInput').value;
    }

    document.getElementById('settingsForm').addEventListener('submit', getWelcomeHtml);

    function sanitizePreview(rawHtml) {
        const tpl = document.createElement('template');
        tpl.innerHTML = rawHtml;
        tpl.content.querySelectorAll('script, style, object, embed, form').forEach(el => el.remove());
        const safeFrameHosts = ['drive.google.com', 'docs.google.com', 'www.google.com', 'calendar.google.com', 'www.youtube.com', 'www.youtube-nocookie.com', 'www.canva.com'];
        tpl.content.querySelectorAll('iframe').forEach(el => {
            try {
                const u = new URL(el.getAttribute('src') || '');
                if (u.protocol !== 'https:' || !safeFrameHosts.includes(u.hostname.toLowerCase())) el.remove();
            } catch { el.remove(); }
        });
        tpl.content.querySelectorAll('*').forEach(el => {
            for (const attr of Array.from(el.attributes)) {
                const n = attr.name.toLowerCase();
                const v = attr.value.trim().toLowerCase();
                if (n.startsWith('on') || ((n === 'href' || n === 'src') && (v.startsWith('javascript:') || v.startsWith('vbscript:')))) {
                    el.removeAttribute(attr.name);
                }
            }
        });
        return tpl.innerHTML;
    }

    document.getElementById('welcome-preview-tab').addEventListener('shown.bs.tab', function () {
        const html = getWelcomeHtml();
        document.getElementById('previewPrincipalName').textContent = document.getElementById('principalNameInput').value || 'Kepala Sekolah';
        document.getElementById('previewPrincipalTitle').textContent = document.getElementById('principalTitleInput').value || 'Kepala Sekolah';
        document.getElementById('welcomePreviewBody').innerHTML = sanitizePreview(html || '<p class="text-muted">Belum ada sambutan.</p>');
    });

    // Live preview for school logo upload
    const logoInput = document.getElementById('schoolLogoInput');
    const logoPreview = document.getElementById('schoolLogoPreview');
    const resetLogoCb = document.getElementById('resetSchoolLogo');
    const defaultLogoSrc = '<?= base_url('assets/img/logo-sman9.svg') ?>';
    const currentLogoSrc = logoPreview ? logoPreview.src : defaultLogoSrc;

    logoInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (resetLogoCb) resetLogoCb.checked = false;
        const reader = new FileReader();
        reader.onload = function (ev) {
            logoPreview.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    resetLogoCb?.addEventListener('change', function () {
        if (this.checked) {
            if (logoInput) logoInput.value = '';
            logoPreview.src = defaultLogoSrc;
        } else {
            logoPreview.src = currentLogoSrc;
        }
    });

    // Live preview for principal photo upload
    const pPhotoInput = document.getElementById('principalPhotoInput');
    const pPhotoPreview = document.getElementById('principalPhotoPreview');
    const resetPPhotoCb = document.getElementById('resetPrincipalPhoto');
    const defaultPPhotoSrc = '<?= base_url('assets/img/kepala-sekolah.svg') ?>';
    const currentPPhotoSrc = pPhotoPreview ? pPhotoPreview.src : defaultPPhotoSrc;

    pPhotoInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (resetPPhotoCb) resetPPhotoCb.checked = false;
        const reader = new FileReader();
        reader.onload = function (ev) {
            pPhotoPreview.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    resetPPhotoCb?.addEventListener('change', function () {
        if (this.checked) {
            if (pPhotoInput) pPhotoInput.value = '';
            pPhotoPreview.src = defaultPPhotoSrc;
        } else {
            pPhotoPreview.src = currentPPhotoSrc;
        }
    });
});
</script>
<?= $this->endSection() ?>
