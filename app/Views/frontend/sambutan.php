<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card sman9-card shadow-sm p-3 p-md-4">
                <h4 class="sman9-section-title">Sambutan Kepala Sekolah</h4>
                <div class="article-content lh-lg">
                    <?= \App\Libraries\HtmlSanitizer::clean($settings['principal_welcome'] ?? '') ?>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
