<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<div class="container">

    <!-- Hero Carousel Slider -->
    <?php if (! empty($sliders)): ?>
    <section class="sman9-hero mb-3 shadow-sm rounded overflow-hidden">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5500">
            <div class="carousel-indicators mb-2">
                <?php foreach ($sliders as $idx => $sl): ?>
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-label="Slide <?= $idx + 1 ?>"></button>
                <?php endforeach; ?>
            </div>
            <div class="carousel-inner">
                <?php foreach ($sliders as $idx => $sl): ?>
                    <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                        <img src="<?= base_url($sl['image']) ?>" class="d-block w-100" alt="<?= esc($sl['title']) ?>">
                        <?php if ((int) ($sl['show_text'] ?? 1) === 1): ?>
                            <div class="carousel-caption-bar text-center">
                                <h5 class="fw-bold mb-1"><?= esc($sl['title']) ?></h5>
                                <?php if (! empty($sl['caption'])): ?>
                                    <p class="small mb-0 opacity-90"><?= esc($sl['caption']) ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Sebelumnya</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Berikutnya</span>
            </button>
        </div>
    </section>
    <?php endif; ?>

    <!-- Quote Ticker (KUTIPAN) -->
    <?php if (! empty($quotes)): ?>
    <section class="sman9-quote-bar rounded shadow-sm d-flex align-items-stretch mb-4">
        <div class="sman9-quote-label px-3 py-2 d-flex align-items-center">
            <i class="bi bi-chat-quote-fill me-2"></i>KUTIPAN
        </div>
        <div class="px-3 py-2 flex-grow-1 d-flex align-items-center">
            <div id="quoteCarousel" class="carousel slide w-100" data-bs-ride="carousel" data-bs-interval="6000">
                <div class="carousel-inner">
                    <?php foreach ($quotes as $idx => $qt): ?>
                        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                            <span><?= esc($qt['quote_text']) ?></span>
                            <span class="sman9-quote-author ms-2">— <?= esc($qt['author_name']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Main Two-Column Area -->
    <div class="row g-4">
        <!-- Left Column: Tulisan Terbaru, Foto Terbaru, Video Terbaru -->
        <div class="col-12 col-lg-8">

            <!-- Tulisan Terbaru (Terintegrasi dengan Kriteria Jenis Galeri, Urut Tanggal Terbaru Paling Atas + Paginasi) -->
            <?php
            $curFilter = $feedFilter ?? 'all';
            $pg        = $feedPagination ?? ['per_page' => 5, 'current_page' => 1, 'total_pages' => 1, 'total_items' => 0, 'start_item' => 0, 'end_item' => 0];
            $feedUrl   = static function (string $jenis, int $page = 1): string {
                $params = [];
                if ($jenis !== 'all') {
                    $params['jenis'] = $jenis;
                }
                if ($page > 1) {
                    $params['page'] = $page;
                }
                $qs = http_build_query($params);
                return base_url('/') . ($qs !== '' ? '?' . $qs : '') . '#tulisanTerbaru';
            };
            ?>
            <section class="mb-5" id="tulisanTerbaru">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h4 class="sman9-section-title mb-0 flex-grow-1">Tulisan Terbaru</h4>
                    <div class="btn-group btn-group-sm flex-wrap" role="group" aria-label="Filter Kriteria Tulisan & Galeri" id="homeFeedFilter">
                        <a href="<?= esc($feedUrl('all', 1)) ?>" class="btn <?= $curFilter === 'all' ? 'btn-sman9 active' : 'btn-outline-success' ?>">Semua</a>
                        <a href="<?= esc($feedUrl('berita', 1)) ?>" class="btn <?= $curFilter === 'berita' ? 'btn-sman9 active' : 'btn-outline-success' ?>"><i class="bi bi-newspaper me-1"></i>Berita</a>
                        <a href="<?= esc($feedUrl('foto', 1)) ?>" class="btn <?= $curFilter === 'foto' ? 'btn-sman9 active' : 'btn-outline-success' ?>"><i class="bi bi-images me-1"></i>Galeri Foto</a>
                        <a href="<?= esc($feedUrl('video', 1)) ?>" class="btn <?= $curFilter === 'video' ? 'btn-sman9 active' : 'btn-outline-success' ?>"><i class="bi bi-play-btn me-1"></i>Galeri Video</a>
                        <a href="<?= esc($feedUrl('sosmed', 1)) ?>" class="btn <?= $curFilter === 'sosmed' ? 'btn-sman9 active' : 'btn-outline-success' ?>"><i class="bi bi-share me-1"></i>Media Sosial</a>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3" id="homeFeedList">
                    <?php if (empty($latestFeed)): ?>
                        <div class="alert alert-info small">Belum ada postingan pada kategori ini.</div>
                    <?php else: foreach ($latestFeed as $item): ?>
                        <?php
                        $hasMedia = ! empty($item['youtube_id']) || ! empty($item['thumbnail']);
                        $thumbSrc = ! empty($item['thumbnail'])
                            ? (str_starts_with((string) $item['thumbnail'], 'http') ? $item['thumbnail'] : base_url($item['thumbnail']))
                            : '';
                        $targetAttr = ! empty($item['open_new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                        ?>
                        <article class="card sman9-card overflow-hidden home-feed-item" data-type="<?= esc($item['feed_type']) ?>">
                            <div class="row g-0">
                                <?php if ($hasMedia): ?>
                                <div class="col-12 col-sm-4 position-relative">
                                    <?php if (! empty($item['youtube_id'])): ?>
                                        <div class="ratio ratio-16x9 h-100">
                                            <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($item['youtube_id']) ?>" title="<?= esc($item['title']) ?>" allowfullscreen loading="lazy"></iframe>
                                        </div>
                                    <?php else: ?>
                                        <a href="<?= esc($item['url']) ?>"<?= $targetAttr ?> class="d-block h-100">
                                            <img src="<?= esc($thumbSrc) ?>" class="w-100 h-100 object-fit-cover" style="min-height:175px; max-height:220px;" alt="<?= esc($item['title']) ?>">
                                        </a>
                                    <?php endif; ?>
                                    <span class="badge <?= esc($item['badge_class']) ?> position-absolute top-0 start-0 m-2 shadow-sm" style="<?= esc($item['badge_style']) ?>">
                                        <i class="bi <?= esc($item['icon']) ?> me-1"></i><?= esc($item['badge_label']) ?>
                                    </span>
                                </div>
                                <?php endif; ?>
                                <div class="col-12 <?= $hasMedia ? 'col-sm-8' : '' ?>">
                                    <div class="card-body d-flex flex-column h-100">
                                        <?php if (! $hasMedia): ?>
                                            <div class="mb-2">
                                                <span class="badge <?= esc($item['badge_class']) ?>" style="<?= esc($item['badge_style']) ?>">
                                                    <i class="bi <?= esc($item['icon']) ?> me-1"></i><?= esc($item['badge_label']) ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                        <h5 class="card-title fw-bold mb-2" style="font-size:1.05rem;">
                                            <a href="<?= esc($item['url']) ?>"<?= $targetAttr ?> class="text-decoration-none text-reset">
                                                <?= esc($item['title']) ?>
                                            </a>
                                        </h5>
                                        <p class="card-text small text-muted flex-grow-1">
                                            <?= esc($item['excerpt']) ?>
                                        </p>
                                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 border-top small text-muted">
                                            <div>
                                                <i class="bi bi-calendar-event me-1"></i><?= esc(date('d M Y', strtotime((string) $item['sort_date']))) ?>
                                                &bull; <span><?= esc($item['meta_extra']) ?></span>
                                            </div>
                                            <a href="<?= esc($item['url']) ?>"<?= $targetAttr ?> class="btn btn-sm btn-sman9">
                                                <i class="bi <?= ! empty($item['open_new_tab']) ? 'bi-box-arrow-up-right' : 'bi-search' ?> me-1"></i><?= esc($item['action_label']) ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; endif; ?>
                </div>

                <!-- Paginasi Tulisan Terbaru -->
                <?php if ($pg['total_items'] > 0): ?>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                        <div class="small text-muted">
                            Menampilkan <strong><?= (int) $pg['start_item'] ?>–<?= (int) $pg['end_item'] ?></strong> dari <strong><?= (int) $pg['total_items'] ?></strong> postingan (Halaman <?= (int) $pg['current_page'] ?>/<?= (int) $pg['total_pages'] ?>)
                        </div>
                        <?php if ($pg['total_pages'] > 1): ?>
                            <nav aria-label="Paginasi Tulisan Terbaru">
                                <ul class="pagination pagination-sm mb-0">
                                    <li class="page-item <?= $pg['current_page'] <= 1 ? 'disabled' : '' ?>">
                                        <a class="page-link text-success" href="<?= esc($feedUrl($curFilter, max(1, $pg['current_page'] - 1))) ?>" aria-label="Sebelumnya">&laquo;</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $pg['total_pages']; $i++): ?>
                                        <li class="page-item <?= $i === $pg['current_page'] ? 'active' : '' ?>">
                                            <a class="page-link <?= $i === $pg['current_page'] ? 'bg-success border-success text-white' : 'text-success' ?>" href="<?= esc($feedUrl($curFilter, $i)) ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?= $pg['current_page'] >= $pg['total_pages'] ? 'disabled' : '' ?>">
                                        <a class="page-link text-success" href="<?= esc($feedUrl($curFilter, min($pg['total_pages'], $pg['current_page'] + 1))) ?>" aria-label="Berikutnya">&raquo;</a>
                                    </li>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- Foto Terbaru -->
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="sman9-section-title mb-0 flex-grow-1">Foto Terbaru</h4>
                    <a href="<?= base_url('galeri-foto') ?>" class="btn btn-sm btn-outline-success ms-3">Semua Album</a>
                </div>
                <div class="row g-3 mt-1">
                    <?php foreach ($latestAlbums as $album): ?>
                        <div class="col-12 col-md-6">
                            <div class="card sman9-card h-100 overflow-hidden">
                                <img src="<?= base_url($album['cover_image'] ?: 'assets/img/slider-2.svg') ?>" class="card-img-top object-fit-cover" style="height:190px;" alt="<?= esc($album['title']) ?>">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title fw-bold mb-2"><?= esc($album['title']) ?></h6>
                                    <p class="card-text small text-muted flex-grow-1"><?= esc(mb_strimwidth((string) $album['description'], 0, 100, '...')) ?></p>
                                    <div class="text-end">
                                        <a href="<?= base_url('galeri-foto/' . $album['slug']) ?>" class="btn btn-sm btn-sman9">
                                            <i class="bi bi-search me-1"></i>Lihat Album
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Video Terbaru -->
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="sman9-section-title mb-0 flex-grow-1">Video Terbaru</h4>
                    <a href="<?= base_url('galeri-video') ?>" class="btn btn-sm btn-outline-success ms-3">Semua Video</a>
                </div>
                <div class="row g-3 mt-1">
                    <?php foreach ($latestVideos as $vid): ?>
                        <div class="col-12 col-md-6">
                            <div class="card sman9-card h-100 overflow-hidden">
                                <div class="ratio ratio-16x9">
                                    <iframe src="https://www.youtube-nocookie.com/embed/<?= esc($vid['youtube_id']) ?>" title="<?= esc($vid['title']) ?>" allowfullscreen loading="lazy"></iframe>
                                </div>
                                <div class="card-body py-2">
                                    <h6 class="card-title fw-semibold small mb-0"><?= esc($vid['title']) ?></h6>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Media Sosial Sekolah (Instagram, TikTok, dsb.) -->
            <?php if (! empty($latestSocialPosts)): ?>
            <section class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="sman9-section-title mb-0 flex-grow-1">Media Sosial Sekolah</h4>
                    <a href="<?= base_url('galeri-media-sosial') ?>" class="btn btn-sm btn-outline-success ms-3">Semua Media Sosial</a>
                </div>
                <div class="row g-3 mt-1">
                    <?php foreach ($latestSocialPosts as $sp): ?>
                        <?php
                        $isIg = $sp['platform'] === 'Instagram';
                        $isTt = $sp['platform'] === 'TikTok';
                        $badgeStyle = $isIg
                            ? 'background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color:#fff;'
                            : ($isTt ? 'background:#111111; color:#fff;' : 'background:#32642d; color:#fff;');
                        $iconClass = $isIg ? 'bi-instagram' : ($isTt ? 'bi-tiktok' : ($sp['platform'] === 'Facebook' ? 'bi-facebook' : 'bi-youtube'));
                        ?>
                        <div class="col-12 col-md-6">
                            <a href="<?= esc($sp['post_url']) ?>" target="_blank" rel="noopener noreferrer" class="card sman9-card h-100 overflow-hidden text-decoration-none text-reset d-flex flex-column">
                                <div class="position-relative">
                                    <img src="<?= base_url($sp['thumbnail'] ?: 'assets/img/news-default.svg') ?>" class="card-img-top object-fit-cover" style="height:175px;" alt="<?= esc($sp['title']) ?>">
                                    <span class="badge position-absolute top-0 start-0 m-2 px-2 py-1 shadow-sm" style="<?= $badgeStyle ?>">
                                        <i class="bi <?= $iconClass ?> me-1"></i><?= esc($sp['platform']) ?>
                                    </span>
                                    <span class="badge text-bg-dark bg-opacity-75 position-absolute bottom-0 end-0 m-2">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column py-2 px-3">
                                    <h6 class="card-title fw-bold small mb-1"><?= esc($sp['title']) ?></h6>
                                    <?php if (! empty($sp['caption'])): ?>
                                        <p class="card-text text-muted mb-2 flex-grow-1" style="font-size:0.8rem;"><?= esc(mb_strimwidth($sp['caption'], 0, 95, '...')) ?></p>
                                    <?php endif; ?>
                                    <div class="small text-success fw-semibold mt-auto" style="font-size:0.78rem;">
                                        Lihat di <?= esc($sp['platform']) ?> <i class="bi bi-arrow-up-right ms-1"></i>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

        </div>

        <!-- Right Column: Sidebar -->
        <div class="col-12 col-lg-4">
            <?= $this->include('frontend/sidebar') ?>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
