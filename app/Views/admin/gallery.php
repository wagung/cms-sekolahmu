<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <!-- Kolom Kiri: Album Foto & Unggah Foto -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-folder-plus text-success me-2"></i>Tambah Album Foto Baru
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/gallery/album') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Judul Album *</label>
                        <input type="text" name="title" class="form-control form-control-sm" placeholder="Contoh: Kegiatan Adiwiyata 2026" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Tanggal Postingan / Kegiatan</label>
                        <input type="date" name="posted_date" class="form-control form-control-sm" value="<?= esc(date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Deskripsi</label>
                        <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Deskripsi singkat kegiatan..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Foto Sampul (JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" name="cover_image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-save me-1"></i>Simpan Album</button>
                </form>
            </div>
        </div>

        <!-- Unggah Foto Cepat ke Album yang Ada -->
        <?php if (! empty($albums)): ?>
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-cloud-upload text-success me-2"></i>Unggah Foto ke Album
            </div>
            <div class="card-body">
                <form id="quickUploadForm" action="<?= base_url('admin/gallery/album/' . (int) $albums[0]['id'] . '/photos') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="redirect_to" value="gallery">
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pilih Album Tujuan *</label>
                        <select id="quickAlbumSelect" class="form-select form-select-sm" required>
                            <?php foreach ($albums as $al): ?>
                                <option value="<?= (int) $al['id'] ?>"><?= esc($al['title']) ?> (<?= (int) $al['photo_count'] ?> foto)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Pilih File Foto (Bisa pilih banyak, JPG/PNG/WebP, Maks 2MB/foto) *</label>
                        <input type="file" name="photos[]" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp" multiple required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Judul Foto (Opsional)</label>
                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Otomatis dari nama file jika kosong">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Keterangan (Opsional)</label>
                            <input type="text" name="caption" class="form-control form-control-sm" placeholder="Keterangan singkat foto">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-sm btn-sman9"><i class="bi bi-upload me-1"></i>Unggah Foto</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <!-- Daftar Album Foto -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-images text-success me-2"></i>Daftar Album Foto (<?= count($albums) ?>)
            </div>
            <div class="list-group list-group-flush small">
                <?php if (empty($albums)): ?>
                    <div class="list-group-item text-muted text-center py-3">Belum ada album foto.</div>
                <?php else: foreach ($albums as $al): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <img src="<?= base_url($al['cover_image'] ?: 'assets/img/slider-2.svg') ?>" alt="" width="64" height="46" class="rounded object-fit-cover flex-shrink-0 border">
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold text-truncate"><?= esc($al['title']) ?></div>
                            <div class="text-muted">
                                <span class="badge text-bg-success"><?= (int) $al['photo_count'] ?> foto</span>
                                <span class="ms-1"><i class="bi bi-calendar-event me-1"></i><?= esc(! empty($al['created_at']) ? date('d M Y', strtotime($al['created_at'])) : '-') ?></span>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <a href="<?= base_url('admin/gallery/album/' . (int) $al['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit Album &amp; Kelola Foto">
                                <i class="bi bi-pencil-square me-1"></i>Kelola
                            </a>
                            <form action="<?= base_url('admin/gallery/album/delete/' . (int) $al['id']) ?>" method="post" onsubmit="return confirm('Hapus album ini beserta seluruh foto di dalamnya?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Album"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Galeri Video -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm mb-3" id="videoFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="videoFormHeading"><i class="bi bi-play-btn text-success me-2"></i>Tambah Video YouTube</span>
                <button type="button" id="btnCancelEditVideo" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal Edit
                </button>
            </div>
            <div class="card-body">
                <form id="videoForm" action="<?= base_url('admin/gallery/video') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label for="videoTitle" class="form-label small fw-semibold">Judul Video *</label>
                        <input type="text" id="videoTitle" name="title" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label for="videoYoutubeId" class="form-label small fw-semibold">URL atau ID YouTube *</label>
                        <input type="text" id="videoYoutubeId" name="youtube_id" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=... atau ID 11 karakter" required>
                    </div>
                    <div class="mb-2">
                        <label for="videoPostedDate" class="form-label small fw-semibold">Tanggal Postingan / Kegiatan</label>
                        <input type="date" id="videoPostedDate" name="posted_date" class="form-control form-control-sm" value="<?= esc(date('Y-m-d')) ?>">
                    </div>
                    <div class="mb-2">
                        <label for="videoDescription" class="form-label small fw-semibold">Deskripsi</label>
                        <textarea id="videoDescription" name="description" rows="2" class="form-control form-control-sm"></textarea>
                    </div>
                    <div class="mb-3 d-none" id="videoStatusWrap">
                        <label for="videoIsActive" class="form-label small fw-semibold">Status Tampil</label>
                        <select id="videoIsActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Website)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" id="videoSubmitBtn" class="btn btn-sm btn-sman9">
                            <i class="bi bi-save me-1"></i>Simpan Video
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-collection-play text-success me-2"></i>Daftar Video (<?= count($videos) ?>)
            </div>
            <div class="list-group list-group-flush small">
                <?php if (empty($videos)): ?>
                    <div class="list-group-item text-muted text-center py-3">Belum ada video.</div>
                <?php else: foreach ($videos as $v): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        <div class="min-w-0">
                            <div class="fw-semibold text-truncate">
                                <?= esc($v['title']) ?>
                                <?php if ((int) $v['is_active'] === 0): ?>
                                    <span class="badge text-bg-secondary ms-1">Nonaktif</span>
                                <?php endif; ?>
                            </div>
                            <div class="text-muted">
                                YouTube ID: <code><?= esc($v['youtube_id']) ?></code>
                                &bull; <i class="bi bi-calendar-event me-1"></i><?= esc(! empty($v['created_at']) ? date('d M Y', strtotime($v['created_at'])) : '-') ?>
                            </div>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary btn-edit-video"
                                data-id="<?= (int) $v['id'] ?>"
                                data-title="<?= esc($v['title'], 'attr') ?>"
                                data-youtube="<?= esc($v['youtube_id'], 'attr') ?>"
                                data-description="<?= esc($v['description'] ?? '', 'attr') ?>"
                                data-date="<?= esc(! empty($v['created_at']) ? date('Y-m-d', strtotime($v['created_at'])) : date('Y-m-d'), 'attr') ?>"
                                data-active="<?= (int) $v['is_active'] ?>"
                                title="Edit Video">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('admin/gallery/video/delete/' . (int) $v['id']) ?>" method="post" onsubmit="return confirm('Hapus video ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Video"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Bagian Khusus: Kelola Galeri Media Sosial (Instagram, TikTok, dsb.) -->
<div class="row g-4 mt-1" id="socialSection">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm" id="socialFormCard">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span id="socialFormHeading"><i class="bi bi-share-fill text-success me-2"></i>Tambah Postingan Media Sosial</span>
                <button type="button" id="btnCancelEditSocial" class="btn btn-xs btn-outline-secondary py-0 px-2 small d-none">
                    <i class="bi bi-x-lg me-1"></i>Batal Edit
                </button>
            </div>
            <div class="card-body">
                <form id="socialForm" action="<?= base_url('admin/gallery/social') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label for="socialPlatform" class="form-label small fw-semibold">Platform *</label>
                            <select id="socialPlatform" name="platform" class="form-select form-select-sm" required>
                                <option value="Instagram">Instagram</option>
                                <option value="TikTok">TikTok</option>
                                <option value="Facebook">Facebook</option>
                                <option value="YouTube">YouTube</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="socialDate" class="form-label small fw-semibold">Tanggal Posting</label>
                            <input type="date" id="socialDate" name="posted_at" class="form-control form-control-sm" value="<?= esc(date('Y-m-d')) ?>">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="socialTitle" class="form-label small fw-semibold">Judul Postingan *</label>
                        <input type="text" id="socialTitle" name="title" class="form-control form-control-sm" placeholder="Contoh: Kegiatan Adiwiyata SMAN 20 di Instagram" required>
                    </div>
                    <div class="mb-2">
                        <label for="socialUrl" class="form-label small fw-semibold">Tautan / URL Postingan (Dibuka di tab baru) *</label>
                        <input type="url" id="socialUrl" name="post_url" class="form-control form-control-sm" placeholder="https://www.instagram.com/p/... atau https://www.tiktok.com/@..." required>
                    </div>
                    <div class="mb-2">
                        <label for="socialCaption" class="form-label small fw-semibold">Keterangan Singkat</label>
                        <textarea id="socialCaption" name="caption" rows="2" class="form-control form-control-sm" placeholder="Deskripsi singkat konten postingan..."></textarea>
                    </div>
                    <div class="mb-2">
                        <label for="socialThumb" class="form-label small fw-semibold">Gambar Cuplikan / Thumbnail (Opsional, JPG/PNG/WebP, Maks 2MB)</label>
                        <input type="file" id="socialThumb" name="thumbnail" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                    <div class="mb-3 d-none" id="socialStatusWrap">
                        <label for="socialIsActive" class="form-label small fw-semibold">Status Tampil</label>
                        <select id="socialIsActive" name="is_active" class="form-select form-select-sm">
                            <option value="1">Aktif (Tampil di Website)</option>
                            <option value="0">Nonaktif (Disembunyikan)</option>
                        </select>
                    </div>
                    <button type="submit" id="socialSubmitBtn" class="btn btn-sm btn-sman9 w-100">
                        <i class="bi bi-save me-1"></i>Simpan Postingan Media Sosial
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-instagram text-danger me-1"></i><i class="bi bi-tiktok text-dark me-2"></i>Daftar Postingan Media Sosial (<?= count($socialPosts ?? []) ?>)</span>
                <a href="<?= base_url('galeri-media-sosial') ?>" target="_blank" class="btn btn-xs btn-outline-success py-0 px-2 small" style="font-size:0.78rem;">
                    <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Halaman Publik
                </a>
            </div>
            <div class="list-group list-group-flush small">
                <?php if (empty($socialPosts)): ?>
                    <div class="list-group-item text-muted text-center py-4">Belum ada postingan media sosial.</div>
                <?php else: foreach ($socialPosts as $sp): ?>
                    <?php
                    $platBadge = match ($sp['platform']) {
                        'Instagram' => 'text-bg-danger',
                        'TikTok'    => 'text-bg-dark',
                        'Facebook'  => 'text-bg-primary',
                        default     => 'text-bg-secondary',
                    };
                    ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-3">
                        <img src="<?= base_url($sp['thumbnail'] ?: 'assets/img/news-default.svg') ?>" alt="" width="64" height="48" class="rounded object-fit-cover border flex-shrink-0">
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex align-items-center gap-1 mb-1">
                                <span class="badge <?= $platBadge ?>"><?= esc($sp['platform']) ?></span>
                                <?php if ((int) $sp['is_active'] === 0): ?>
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                <?php endif; ?>
                                <span class="text-muted" style="font-size:0.75rem;"><?= esc($sp['posted_at'] ?? '') ?></span>
                            </div>
                            <div class="fw-semibold text-truncate"><?= esc($sp['title']) ?></div>
                            <a href="<?= esc($sp['post_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-truncate d-block text-success text-decoration-none" style="font-size:0.76rem;">
                                <i class="bi bi-box-arrow-up-right me-1"></i><?= esc($sp['post_url']) ?>
                            </a>
                        </div>
                        <div class="d-flex gap-1 flex-shrink-0">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary btn-edit-social"
                                data-id="<?= (int) $sp['id'] ?>"
                                data-platform="<?= esc($sp['platform'], 'attr') ?>"
                                data-title="<?= esc($sp['title'], 'attr') ?>"
                                data-url="<?= esc($sp['post_url'], 'attr') ?>"
                                data-caption="<?= esc($sp['caption'] ?? '', 'attr') ?>"
                                data-date="<?= esc($sp['posted_at'] ?? '', 'attr') ?>"
                                data-active="<?= (int) $sp['is_active'] ?>"
                                title="Edit Postingan">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="<?= base_url('admin/gallery/social/delete/' . (int) $sp['id']) ?>" method="post" onsubmit="return confirm('Hapus postingan media sosial ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const albumSelect = document.getElementById('quickAlbumSelect');
    const quickForm = document.getElementById('quickUploadForm');
    if (albumSelect && quickForm) {
        const baseAction = '<?= base_url('admin/gallery/album') ?>';
        albumSelect.addEventListener('change', function () {
            quickForm.action = baseAction + '/' + encodeURIComponent(this.value) + '/photos';
        });
    }

    // Edit Video YouTube toggle in the Add/Edit Video form
    const videoForm = document.getElementById('videoForm');
    const videoHeading = document.getElementById('videoFormHeading');
    const videoSubmitBtn = document.getElementById('videoSubmitBtn');
    const btnCancelEdit = document.getElementById('btnCancelEditVideo');
    const videoStatusWrap = document.getElementById('videoStatusWrap');
    const videoCreateUrl = '<?= base_url('admin/gallery/video') ?>';
    const videoUpdateBaseUrl = '<?= base_url('admin/gallery/video/update') ?>';

    function resetVideoForm() {
        videoForm.action = videoCreateUrl;
        videoForm.reset();
        videoHeading.innerHTML = '<i class="bi bi-play-btn text-success me-2"></i>Tambah Video YouTube';
        videoSubmitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Video';
        btnCancelEdit.classList.add('d-none');
        videoStatusWrap.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-video').forEach(btn => {
        btn.addEventListener('click', function () {
            videoForm.action = videoUpdateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('videoTitle').value = this.dataset.title || '';
            document.getElementById('videoYoutubeId').value = this.dataset.youtube || '';
            document.getElementById('videoPostedDate').value = this.dataset.date || '<?= esc(date('Y-m-d')) ?>';
            document.getElementById('videoDescription').value = this.dataset.description || '';
            document.getElementById('videoIsActive').value = this.dataset.active === '0' ? '0' : '1';

            videoHeading.innerHTML = '<i class="bi bi-pencil-square text-primary me-2"></i>Edit Video YouTube';
            videoSubmitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancelEdit.classList.remove('d-none');
            videoStatusWrap.classList.remove('d-none');
            document.getElementById('videoFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('videoTitle').focus();
        });
    });

    btnCancelEdit?.addEventListener('click', resetVideoForm);

    // Edit Social Media Post toggle
    const socialForm = document.getElementById('socialForm');
    const socialHeading = document.getElementById('socialFormHeading');
    const socialSubmitBtn = document.getElementById('socialSubmitBtn');
    const btnCancelSocial = document.getElementById('btnCancelEditSocial');
    const socialStatusWrap = document.getElementById('socialStatusWrap');
    const socialCreateUrl = '<?= base_url('admin/gallery/social') ?>';
    const socialUpdateBaseUrl = '<?= base_url('admin/gallery/social/update') ?>';

    function resetSocialForm() {
        socialForm.action = socialCreateUrl;
        socialForm.reset();
        socialHeading.innerHTML = '<i class="bi bi-share-fill text-success me-2"></i>Tambah Postingan Media Sosial';
        socialSubmitBtn.innerHTML = '<i class="bi bi-save me-1"></i>Simpan Postingan Media Sosial';
        btnCancelSocial.classList.add('d-none');
        socialStatusWrap.classList.add('d-none');
    }

    document.querySelectorAll('.btn-edit-social').forEach(btn => {
        btn.addEventListener('click', function () {
            socialForm.action = socialUpdateBaseUrl + '/' + encodeURIComponent(this.dataset.id);
            document.getElementById('socialPlatform').value = this.dataset.platform || 'Instagram';
            document.getElementById('socialTitle').value = this.dataset.title || '';
            document.getElementById('socialUrl').value = this.dataset.url || '';
            document.getElementById('socialCaption').value = this.dataset.caption || '';
            document.getElementById('socialDate').value = this.dataset.date || '';
            document.getElementById('socialIsActive').value = this.dataset.active === '0' ? '0' : '1';

            socialHeading.innerHTML = '<i class="bi bi-pencil-square text-primary me-2"></i>Edit Postingan Media Sosial';
            socialSubmitBtn.innerHTML = '<i class="bi bi-check2-circle me-1"></i>Simpan Perubahan';
            btnCancelSocial.classList.remove('d-none');
            socialStatusWrap.classList.remove('d-none');
            document.getElementById('socialFormCard').scrollIntoView({ behavior: 'smooth', block: 'center' });
            document.getElementById('socialTitle').focus();
        });
    });

    btnCancelSocial?.addEventListener('click', resetSocialForm);
</script>
<?= $this->endSection() ?>
