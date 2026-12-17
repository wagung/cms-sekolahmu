<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <article class="card sman9-card shadow-sm p-3 p-md-4 mb-4">
                <nav aria-label="breadcrumb" class="small mb-2">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>" class="text-success text-decoration-none">Beranda</a></li>
                        <?php if (! empty($post['category_name'])): ?>
                            <li class="breadcrumb-item"><a href="<?= base_url('kategori/' . $post['category_slug']) ?>" class="text-success text-decoration-none"><?= esc($post['category_name']) ?></a></li>
                        <?php endif; ?>
                        <li class="breadcrumb-item active" aria-current="page">Baca</li>
                    </ol>
                </nav>

                <h1 class="h3 fw-bold mb-2"><?= esc($post['title']) ?></h1>
                <div class="d-flex flex-wrap gap-3 text-muted small border-bottom pb-3 mb-3">
                    <span><i class="bi bi-calendar-event me-1"></i><?= esc(date('d M Y, H:i', strtotime($post['published_at'] ?? $post['created_at']))) ?></span>
                    <span><i class="bi bi-person-fill me-1"></i><?= esc($post['author_name'] ?? 'Admin') ?></span>
                    <span><i class="bi bi-eye-fill me-1"></i><?= number_format((int) $post['views']) ?> kali dibaca</span>
                </div>

                <?php if (! empty($post['thumbnail'])): ?>
                    <div class="mb-3">
                        <img src="<?= base_url($post['thumbnail']) ?>" alt="<?= esc($post['title']) ?>" class="img-fluid rounded w-100" style="max-height:380px; object-fit:cover;">
                    </div>
                <?php endif; ?>

                <div class="article-content lh-lg">
                    <?= \App\Libraries\HtmlSanitizer::clean($post['content']) ?>
                </div>

                <?php if (! empty($post['tags'])): ?>
                    <div class="mt-4 pt-3 border-top d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-bold text-muted"><i class="bi bi-tags-fill me-1"></i>Tags:</span>
                        <?php foreach (explode(',', $post['tags']) as $tg): $tg = trim($tg); if ($tg === '') continue; ?>
                            <a href="<?= base_url('tag/' . urlencode($tg)) ?>" class="badge rounded-pill text-bg-success text-decoration-none">#<?= esc($tg) ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <!-- Comments Section -->
            <section class="card sman9-card shadow-sm p-3 p-md-4">
                <h5 class="sman9-section-title">Komentar (<?= count($comments) ?>)</h5>

                <?php if (session()->getFlashdata('comment_success')): ?>
                    <div class="alert alert-success small"><?= esc(session()->getFlashdata('comment_success')) ?></div>
                <?php endif; ?>
                <?php if ($errs = session()->getFlashdata('comment_errors')): ?>
                    <div class="alert alert-danger small">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errs as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('komentar/' . (int) $post['id']) ?>" method="post" class="mb-4">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap *</label>
                            <input type="text" name="author_name" class="form-control" value="<?= esc(old('author_name') ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Email *</label>
                            <input type="email" name="author_email" class="form-control" value="<?= esc(old('author_email') ?? '') ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Komentar *</label>
                            <textarea name="content" rows="3" class="form-control" required><?= esc(old('content') ?? '') ?></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sman9"><i class="bi bi-send me-1"></i>Kirim Komentar</button>
                        </div>
                    </div>
                </form>

                <?php if (empty($comments)): ?>
                    <p class="text-muted small mb-0">Belum ada komentar yang disetujui.</p>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($comments as $cm): ?>
                            <div class="border rounded p-3 bg-body-tertiary">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small"><?= esc($cm['author_name']) ?></strong>
                                    <span class="text-muted" style="font-size:0.78rem;"><?= esc(date('d M Y H:i', strtotime($cm['created_at']))) ?></span>
                                </div>
                                <p class="small mb-0"><?= nl2br(esc($cm['content'])) ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>

        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
