<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <h4 class="sman9-section-title"><?= esc($heading ?? 'Daftar Tulisan') ?></h4>

            <?php if (empty($posts)): ?>
                <div class="alert alert-info">Belum ada tulisan yang cocok dengan kriteria tersebut.</div>
            <?php else: ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($posts as $post): ?>
                        <?php $hasThumb = ! empty($post['thumbnail']); ?>
                        <article class="card sman9-card overflow-hidden">
                            <div class="row g-0">
                                <?php if ($hasThumb): ?>
                                <div class="col-12 col-sm-4">
                                    <img src="<?= base_url($post['thumbnail']) ?>" class="w-100 h-100 object-fit-cover" style="min-height:165px; max-height:210px;" alt="<?= esc($post['title']) ?>">
                                </div>
                                <?php endif; ?>
                                <div class="col-12 <?= $hasThumb ? 'col-sm-8' : '' ?>">
                                    <div class="card-body d-flex flex-column h-100">
                                        <h5 class="card-title fw-bold mb-2" style="font-size:1.05rem;">
                                            <a href="<?= base_url('read/' . $post['slug']) ?>" class="text-decoration-none text-reset"><?= esc($post['title']) ?></a>
                                        </h5>
                                        <p class="card-text small text-muted flex-grow-1"><?= esc(mb_strimwidth(strip_tags($post['excerpt'] ?: $post['content']), 0, 170, '...')) ?></p>
                                        <div class="d-flex justify-content-between align-items-center pt-2 border-top small text-muted">
                                            <span><i class="bi bi-calendar3 me-1"></i><?= esc(date('d M Y', strtotime($post['published_at'] ?? $post['created_at']))) ?> &bull; <i class="bi bi-eye me-1"></i><?= (int) $post['views'] ?></span>
                                            <a href="<?= base_url('read/' . $post['slug']) ?>" class="btn btn-sm btn-sman9">Baca</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
