<?= $this->extend('admin/layout') ?>

<?= $this->section('styles') ?>
<style>
    .tox-tinymce {
        border-radius: 0.375rem !important;
        border-color: #dee2e6 !important;
    }
    .preview-article-content img { max-width: 100%; height: auto; border-radius: 0.35rem; }
    .preview-article-content blockquote {
        border-left: 4px solid #fbbc05;
        padding: 0.5rem 1rem;
        background: rgba(50, 100, 45, 0.06);
        border-radius: 0.25rem;
    }
    .preview-article-content table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
        font-size: 0.92rem;
    }
    .preview-article-content table th,
    .preview-article-content table td {
        border: 1px solid #ced4da;
        padding: 0.5rem 0.75rem;
    }
    .preview-article-content table thead th {
        background-color: rgba(50, 100, 45, 0.12);
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php $isAdmin = session()->get('role') === 'admin'; ?>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-pencil-square text-success me-2"></i><?= $post ? 'Edit Tulisan' : 'Tulis Berita Baru' ?></h6>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-success" id="btnOpenPreviewTop">
                <i class="bi bi-eye-fill me-1"></i>Pratinjau
            </button>
            <a href="<?= base_url('admin/posts') ?>" class="btn btn-sm btn-outline-secondary">Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <form id="postForm" action="<?= base_url($post ? 'admin/posts/save/' . $post['id'] : 'admin/posts/save') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="postTitle" class="form-label small fw-semibold">Judul *</label>
                    <input type="text" id="postTitle" name="title" class="form-control" value="<?= esc(old('title') ?? ($post['title'] ?? '')) ?>" placeholder="Masukkan judul tulisan atau berita..." required>
                </div>
                <div class="col-md-4">
                    <label for="postStatus" class="form-label small fw-semibold">Status *</label>
                    <select id="postStatus" name="status" class="form-select">
                        <?php $st = old('status') ?? ($post['status'] ?? 'published'); ?>
                        <option value="published" <?= $st === 'published' ? 'selected' : '' ?>>Published (Tayang)</option>
                        <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft (Konsep)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="postCategory" class="form-label small fw-semibold">Kategori</label>
                    <select id="postCategory" name="category_id" class="form-select">
                        <option value="">-- Tanpa Kategori --</option>
                        <?php $cid = old('category_id') ?? ($post['category_id'] ?? ''); ?>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (string) $cid === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if ($isAdmin): ?>
                <div class="col-md-4">
                    <label for="postType" class="form-label small fw-semibold">Tipe Konten (Admin)</label>
                    <?php $pt = old('post_type') ?? ($post['post_type'] ?? 'post'); ?>
                    <select id="postType" name="post_type" class="form-select">
                        <option value="post" <?= $pt === 'post' ? 'selected' : '' ?>>Berita / Tulisan</option>
                        <option value="page" <?= $pt === 'page' ? 'selected' : '' ?>>Halaman Statis</option>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-md-4">
                    <label for="postTags" class="form-label small fw-semibold">Tags (pisahkan dengan koma)</label>
                    <input type="text" id="postTags" name="tags" class="form-control" value="<?= esc(old('tags') ?? ($post['tags'] ?? '')) ?>" placeholder="Berita, Pengumuman, SPMB">
                </div>
                <?php
                $currentPubDate = old('published_date') ?? (! empty($post['published_at']) ? date('Y-m-d', strtotime($post['published_at'])) : date('Y-m-d'));
                $currentPubTime = old('published_time') ?? (! empty($post['published_at']) ? date('H:i', strtotime($post['published_at'])) : date('H:i'));
                ?>
                <div class="col-md-4">
                    <label for="postPublishedDate" class="form-label small fw-semibold">Tanggal Postingan / Pelaksanaan *</label>
                    <input type="date" id="postPublishedDate" name="published_date" class="form-control" value="<?= esc($currentPubDate) ?>" required>
                    <div class="form-text small">Ubah tanggal, bulan, atau tahun sesuai tanggal pelaksanaan kegiatan.</div>
                </div>
                <div class="col-md-2">
                    <label for="postPublishedTime" class="form-label small fw-semibold">Waktu (WITA)</label>
                    <input type="time" id="postPublishedTime" name="published_time" class="form-control" value="<?= esc($currentPubTime) ?>">
                </div>
                <div class="col-12">
                    <label for="postExcerpt" class="form-label small fw-semibold">Ringkasan (Excerpt)</label>
                    <textarea id="postExcerpt" name="excerpt" rows="2" class="form-control" placeholder="Ringkasan singkat yang muncul di kartu berita beranda (opsional, otomatis diambil dari isi jika kosong)"><?= esc(old('excerpt') ?? ($post['excerpt'] ?? '')) ?></textarea>
                </div>

                <!-- TinyMCE WYSIWYG Editor + Live Preview Tab -->
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="contentInput" class="form-label small fw-semibold mb-0">Isi Tulisan (TinyMCE — Mendukung Upload Gambar &amp; Tabel) *</label>
                        <ul class="nav nav-pills nav-sm small" id="editorModeTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active py-1 px-3" id="tab-editor-btn" data-bs-toggle="tab" data-bs-target="#pane-editor" type="button" role="tab">
                                    <i class="bi bi-fonts me-1"></i>Editor TinyMCE
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link py-1 px-3" id="tab-preview-btn" data-bs-toggle="tab" data-bs-target="#pane-preview" type="button" role="tab">
                                    <i class="bi bi-eye me-1"></i>Pratinjau Langsung
                                </button>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="pane-editor" role="tabpanel">
                            <textarea name="content" id="contentInput" rows="14" class="form-control"><?= esc(old('content') ?? ($post['content'] ?? '')) ?></textarea>
                            <div class="form-text small">Gunakan ikon <strong>Gambar</strong> untuk mengunggah/menyisipkan foto (JPG/PNG/WebP maks. 3MB) dan menu <strong>Tabel</strong> untuk membuat atau mengatur tabel.</div>
                        </div>
                        <div class="tab-pane fade" id="pane-preview" role="tabpanel">
                            <div class="border rounded bg-white p-3 p-md-4" style="min-height: 400px;">
                                <div class="small text-muted mb-2"><i class="bi bi-layout-text-window me-1"></i>Pratinjau Tampilan Artikel di Halaman Publik</div>
                                <h3 class="fw-bold mb-2" id="inlinePreviewTitle">-</h3>
                                <div class="d-flex flex-wrap gap-3 text-muted small border-bottom pb-2 mb-3">
                                    <span><i class="bi bi-calendar-event me-1"></i><span id="inlinePreviewDate"><?= esc(date('d M Y', strtotime($currentPubDate))) ?></span></span>
                                    <span><i class="bi bi-person-fill me-1"></i><?= esc(session()->get('full_name')) ?></span>
                                    <span id="inlinePreviewCategory"></span>
                                </div>
                                <div id="inlinePreviewThumbWrap" class="mb-3">
                                    <img id="inlinePreviewThumb" src="<?= base_url($post['thumbnail'] ?? 'assets/img/news-default.svg') ?>" alt="Thumbnail" class="img-fluid rounded w-100" style="max-height:300px; object-fit:cover;">
                                </div>
                                <div id="inlinePreviewBody" class="preview-article-content lh-lg"></div>
                                <div id="inlinePreviewTags" class="mt-3 pt-2 border-top d-flex flex-wrap gap-1"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $isThumbHidden = $post ? empty($post['thumbnail']) : (old('hide_thumbnail') === '1'); ?>
                <div class="col-md-6">
                    <label for="postThumbnail" class="form-label small fw-semibold">Gambar Thumbnail (JPG/PNG/WebP, Maks 2MB)</label>
                    <input type="file" id="postThumbnail" name="thumbnail" class="form-control" accept=".jpg,.jpeg,.png,.webp" <?= $isThumbHidden ? 'disabled' : '' ?>>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="hideThumbnailCheck" name="hide_thumbnail" value="1" <?= $isThumbHidden ? 'checked' : '' ?>>
                        <label class="form-check-label small fw-semibold text-muted" for="hideThumbnailCheck">
                            Jangan tampilkan gambar thumbnail pada tulisan/berita ini
                        </label>
                    </div>
                    <div class="mt-2 <?= $isThumbHidden ? 'd-none' : '' ?>" id="thumbMiniWrap">
                        <img id="thumbMiniPreview" src="<?= base_url(! empty($post['thumbnail']) ? $post['thumbnail'] : 'assets/img/news-default.svg') ?>" alt="Preview Thumbnail" class="rounded border" style="height:82px; width:140px; object-fit:cover;">
                    </div>
                </div>

                <div class="col-12 d-flex flex-wrap gap-2 pt-2 border-top">
                    <button type="submit" class="btn btn-sman9 px-4"><i class="bi bi-save me-1"></i>Simpan Tulisan</button>
                    <button type="button" class="btn btn-outline-success px-4" id="btnOpenPreviewModal">
                        <i class="bi bi-eye-fill me-1"></i>Pratinjau Layar Penuh
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Fullscreen / Large Preview Modal -->
<div class="modal fade" id="articlePreviewModal" tabindex="-1" aria-labelledby="articlePreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header text-white" style="background-color:#224820; border-bottom:3px solid #fbbc05;">
                <h5 class="modal-title fw-bold" id="articlePreviewModalLabel">
                    <i class="bi bi-eye-fill text-warning me-2"></i>Pratinjau Artikel — SMA NEGERI 20 BALIKPAPAN
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body bg-light p-3 p-md-4">
                <div class="card border-0 shadow-sm p-3 p-md-4 mx-auto" style="max-width: 860px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge text-bg-success" id="modalPreviewCategory">Berita</span>
                        <span class="badge text-bg-warning text-dark" id="modalPreviewStatus">Published</span>
                    </div>
                    <h2 class="fw-bold mb-2" id="modalPreviewTitle">Judul Artikel</h2>
                    <div class="d-flex flex-wrap gap-3 text-muted small border-bottom pb-3 mb-3">
                        <span><i class="bi bi-calendar-event me-1"></i><span id="modalPreviewDate"><?= esc(date('d M Y', strtotime($currentPubDate))) ?></span></span>
                        <span><i class="bi bi-person-fill me-1"></i><?= esc(session()->get('full_name')) ?></span>
                    </div>
                    <div class="mb-3" id="modalPreviewThumbWrap">
                        <img id="modalPreviewThumb" src="<?= base_url(! empty($post['thumbnail']) ? $post['thumbnail'] : 'assets/img/news-default.svg') ?>" alt="Thumbnail" class="img-fluid rounded w-100" style="max-height:360px; object-fit:cover;">
                    </div>
                    <div id="modalPreviewExcerpt" class="alert alert-light border-start border-4 border-success small fst-italic mb-3 d-none"></div>
                    <div id="modalPreviewBody" class="preview-article-content lh-lg"></div>
                    <div id="modalPreviewTags" class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center gap-2"></div>
                </div>
            </div>
            <div class="modal-footer bg-white">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup Pratinjau</button>
                <button type="button" class="btn btn-sman9 btn-sm" id="btnSubmitFromPreview"><i class="bi bi-save me-1"></i>Simpan Sekarang</button>
            </div>
        </div>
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
        selector: '#contentInput',
        license_key: 'gpl',
        height: 440,
        menubar: 'file edit view insert format tools table',
        plugins: 'table image media link lists code fullscreen wordcount autolink charmap searchreplace visualblocks',
        toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | table image media link blockquote | removeformat code fullscreen',
        image_caption: true,
        image_advtab: true,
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

    function getEditorHtml() {
        const ed = tinymce.get('contentInput');
        if (ed) {
            ed.save();
            return ed.getContent();
        }
        return document.getElementById('contentInput').value;
    }

    function getEditorPlainText() {
        const ed = tinymce.get('contentInput');
        if (ed) {
            return ed.getContent({ format: 'text' }).trim();
        }
        return document.getElementById('contentInput').value.replace(/<[^>]*>/g, '').trim();
    }

    const postForm = document.getElementById('postForm');
    postForm.addEventListener('submit', function (e) {
        getEditorHtml();
        if (getEditorPlainText().length < 10) {
            e.preventDefault();
            alert('Isi tulisan minimal 10 karakter.');
            tinymce.get('contentInput')?.focus();
        }
    });

    // Thumbnail live preview & hide toggle
    let currentThumbSrc = document.getElementById('thumbMiniPreview').src;
    const postThumbInput = document.getElementById('postThumbnail');
    const hideThumbCheck = document.getElementById('hideThumbnailCheck');
    const thumbMiniWrap  = document.getElementById('thumbMiniWrap');

    hideThumbCheck?.addEventListener('change', function () {
        const hidden = this.checked;
        if (postThumbInput) {
            postThumbInput.disabled = hidden;
            if (hidden) postThumbInput.value = '';
        }
        thumbMiniWrap?.classList.toggle('d-none', hidden);
    });

    postThumbInput.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;
        if (hideThumbCheck) hideThumbCheck.checked = false;
        thumbMiniWrap?.classList.remove('d-none');
        const reader = new FileReader();
        reader.onload = function (ev) {
            currentThumbSrc = ev.target.result;
            document.getElementById('thumbMiniPreview').src = currentThumbSrc;
            document.getElementById('inlinePreviewThumb').src = currentThumbSrc;
            document.getElementById('modalPreviewThumb').src = currentThumbSrc;
        };
        reader.readAsDataURL(file);
    });

    function sanitizePreviewHtml(rawHtml) {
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
                const name = attr.name.toLowerCase();
                const val = attr.value.trim().toLowerCase();
                if (name.startsWith('on') || ((name === 'href' || name === 'src') && (val.startsWith('javascript:') || val.startsWith('vbscript:')))) {
                    el.removeAttribute(attr.name);
                }
            }
        });
        return tpl.innerHTML;
    }

    function renderTagsHtml(tagsStr) {
        const parts = tagsStr.split(',').map(s => s.trim()).filter(Boolean);
        if (!parts.length) return '';
        return parts.map(t => {
            const span = document.createElement('span');
            span.className = 'badge rounded-pill text-bg-success';
            span.textContent = '#' + t;
            return span.outerHTML;
        }).join(' ');
    }

    function updatePreviews() {
        const htmlContent = getEditorHtml();
        const title = document.getElementById('postTitle').value.trim() || '(Belum ada judul)';
        const excerpt = document.getElementById('postExcerpt').value.trim();
        const catSel = document.getElementById('postCategory');
        const catText = catSel.value ? catSel.options[catSel.selectedIndex].text : 'Umum';
        const statusSel = document.getElementById('postStatus');
        const statusText = statusSel.options[statusSel.selectedIndex].text;
        const tagsStr = document.getElementById('postTags').value;
        const safeBody = sanitizePreviewHtml(htmlContent || '<p class="text-muted">Belum ada isi tulisan.</p>');

        document.getElementById('inlinePreviewTitle').textContent = title;
        const pubDateVal = document.getElementById('postPublishedDate').value;
        if (pubDateVal) {
            const dObj = new Date(pubDateVal + 'T00:00:00');
            const fmtDate = dObj.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            document.getElementById('inlinePreviewDate').textContent = fmtDate;
            document.getElementById('modalPreviewDate').textContent = fmtDate;
        }
        document.getElementById('inlinePreviewCategory').innerHTML = '<i class="bi bi-folder2 me-1"></i>' + catText.replace(/</g, '&lt;');
        const hideThumb = hideThumbCheck && hideThumbCheck.checked;
        document.getElementById('inlinePreviewThumbWrap').classList.toggle('d-none', hideThumb);
        document.getElementById('modalPreviewThumbWrap').classList.toggle('d-none', hideThumb);
        if (!hideThumb) {
            document.getElementById('inlinePreviewThumb').src = currentThumbSrc;
            document.getElementById('modalPreviewThumb').src = currentThumbSrc;
        }
        document.getElementById('inlinePreviewBody').innerHTML = safeBody;
        document.getElementById('inlinePreviewTags').innerHTML = renderTagsHtml(tagsStr);

        document.getElementById('modalPreviewTitle').textContent = title;
        document.getElementById('modalPreviewCategory').textContent = catText;
        document.getElementById('modalPreviewStatus').textContent = statusText;
        const exBox = document.getElementById('modalPreviewExcerpt');
        if (excerpt) {
            exBox.textContent = excerpt;
            exBox.classList.remove('d-none');
        } else {
            exBox.classList.add('d-none');
        }
        document.getElementById('modalPreviewBody').innerHTML = safeBody;
        document.getElementById('modalPreviewTags').innerHTML = renderTagsHtml(tagsStr);
    }

    document.getElementById('tab-preview-btn').addEventListener('shown.bs.tab', updatePreviews);

    const previewModal = new bootstrap.Modal(document.getElementById('articlePreviewModal'));
    function openModalPreview() {
        updatePreviews();
        previewModal.show();
    }
    document.getElementById('btnOpenPreviewTop').addEventListener('click', openModalPreview);
    document.getElementById('btnOpenPreviewModal').addEventListener('click', openModalPreview);

    document.getElementById('btnSubmitFromPreview').addEventListener('click', function () {
        previewModal.hide();
        postForm.requestSubmit();
    });
});
</script>
<?= $this->endSection() ?>
