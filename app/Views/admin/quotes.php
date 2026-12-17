<?= $this->extend('admin/layout') ?>

<?= $this->section('content') ?>
<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Tambah Kutipan Baru</div>
            <div class="card-body">
                <form action="<?= base_url('admin/quotes') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Isi Kutipan *</label>
                        <textarea name="quote_text" rows="3" class="form-control" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tokoh / Penulis</label>
                        <input type="text" name="author_name" class="form-control" placeholder="Anonim">
                    </div>
                    <button type="submit" class="btn btn-sman9 btn-sm">Simpan Kutipan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold py-3">Daftar Kutipan Aktif</div>
            <div class="list-group list-group-flush small">
                <?php foreach ($quotes as $q): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div>"<?= esc($q['quote_text']) ?>"</div>
                            <strong class="text-success">— <?= esc($q['author_name']) ?></strong>
                        </div>
                        <form action="<?= base_url('admin/quotes/delete/' . $q['id']) ?>" method="post">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
