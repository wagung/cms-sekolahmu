<?php

namespace App\Controllers;

use App\Libraries\SchoolData;
use App\Models\AlumniModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\MessageModel;
use App\Models\PhotoAlbumModel;
use App\Models\PhotoModel;
use App\Models\PostModel;
use App\Models\SliderModel;
use App\Models\SocialPostModel;
use App\Models\SubscriberModel;
use App\Models\VideoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class FrontendController extends BaseController
{
    private function baseData(string $title, string $activeMenu = 'home'): array
    {
        if (SchoolData::isPathInactive(uri_string())) {
            throw PageNotFoundException::forPageNotFound('Halaman ini sedang tidak aktif.');
        }

        $shared = SchoolData::getSharedData();
        return array_merge($shared, [
            'title'      => $title . ' - ' . ($shared['settings']['school_name'] ?? 'SMA NEGERI 20 BALIKPAPAN'),
            'activeMenu' => $activeMenu,
        ]);
    }

    public function index()
    {
        $db = db_connect();

        $sliders = (new SliderModel())
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->findAll();

        $shared = SchoolData::getSharedData();
        $perPage = max(1, min(30, (int) ($shared['settings']['home_posts_per_page'] ?? 5)));
        $feedFilter = trim((string) $this->request->getGet('jenis'));
        if (! in_array($feedFilter, ['all', 'berita', 'foto', 'video', 'sosmed'], true)) {
            $feedFilter = 'all';
        }
        $currentPage = max(1, (int) ($this->request->getGet('page') ?? 1));

        $latestPosts = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name, categories.name AS category_name, categories.slug AS category_slug')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.post_type', 'post')
            ->where('posts.status', 'published')
            ->orderBy('COALESCE(posts.published_at, posts.created_at)', 'DESC', false)
            ->get()
            ->getResultArray();

        $latestAlbums = (new PhotoAlbumModel())
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $latestVideos = (new VideoModel())
            ->where('is_active', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $latestSocialPosts = (new SocialPostModel())
            ->where('is_active', 1)
            ->orderBy('posted_at', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Gabungkan Tulisan Terbaru dengan kriteria jenis galeri (Berita, Galeri Foto, Galeri Video, Media Sosial)
        // Diurutkan berdasarkan tanggal postingan terbaru paling atas
        $allFeed = [];

        foreach ($latestPosts as $p) {
            $dt = $p['published_at'] ?: $p['created_at'];
            $allFeed[] = [
                'feed_type'    => 'berita',
                'badge_label'  => $p['category_name'] ?: 'Berita',
                'badge_class'  => 'text-bg-success',
                'badge_style'  => '',
                'icon'         => 'bi-newspaper',
                'title'        => $p['title'],
                'excerpt'      => mb_strimwidth(strip_tags($p['excerpt'] ?: $p['content']), 0, 170, '...'),
                'thumbnail'    => ! empty($p['thumbnail']) ? $p['thumbnail'] : null,
                'youtube_id'   => null,
                'url'          => base_url('read/' . $p['slug']),
                'open_new_tab' => false,
                'action_label' => 'Baca',
                'meta_extra'   => ($p['author_name'] ?? 'Admin') . ' • ' . (int) $p['views'] . 'x dibaca',
                'sort_date'    => $dt,
            ];
        }

        foreach ($latestAlbums as $al) {
            $allFeed[] = [
                'feed_type'    => 'foto',
                'badge_label'  => 'Galeri Foto',
                'badge_class'  => 'text-bg-primary',
                'badge_style'  => '',
                'icon'         => 'bi-images',
                'title'        => $al['title'],
                'excerpt'      => mb_strimwidth((string) ($al['description'] ?: 'Album dokumentasi foto kegiatan SMA NEGERI 20 BALIKPAPAN.'), 0, 170, '...'),
                'thumbnail'    => $al['cover_image'] ?: 'assets/img/slider-2.svg',
                'youtube_id'   => null,
                'url'          => base_url('galeri-foto/' . $al['slug']),
                'open_new_tab' => false,
                'action_label' => 'Lihat Album',
                'meta_extra'   => 'Album Foto',
                'sort_date'    => $al['created_at'],
            ];
        }

        foreach ($latestVideos as $vid) {
            $allFeed[] = [
                'feed_type'    => 'video',
                'badge_label'  => 'Galeri Video',
                'badge_class'  => 'text-bg-danger',
                'badge_style'  => '',
                'icon'         => 'bi-play-btn-fill',
                'title'        => $vid['title'],
                'excerpt'      => mb_strimwidth((string) ($vid['description'] ?: 'Video dokumentasi kegiatan SMA NEGERI 20 BALIKPAPAN.'), 0, 170, '...'),
                'thumbnail'    => 'https://i.ytimg.com/vi/' . $vid['youtube_id'] . '/hqdefault.jpg',
                'youtube_id'   => $vid['youtube_id'],
                'url'          => base_url('galeri-video'),
                'open_new_tab' => false,
                'action_label' => 'Tonton Video',
                'meta_extra'   => 'YouTube',
                'sort_date'    => $vid['created_at'],
            ];
        }

        foreach ($latestSocialPosts as $sp) {
            $isIg = $sp['platform'] === 'Instagram';
            $isTt = $sp['platform'] === 'TikTok';
            $dt   = $sp['posted_at'] ? ($sp['posted_at'] . ' ' . date('H:i:s', strtotime((string) $sp['created_at']))) : $sp['created_at'];
            $allFeed[] = [
                'feed_type'    => 'sosmed',
                'badge_label'  => 'Media Sosial • ' . $sp['platform'],
                'badge_class'  => '',
                'badge_style'  => $isIg
                    ? 'background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888); color:#fff;'
                    : ($isTt ? 'background:#111111; color:#fff;' : 'background:#32642d; color:#fff;'),
                'icon'         => $isIg ? 'bi-instagram' : ($isTt ? 'bi-tiktok' : 'bi-share-fill'),
                'title'        => $sp['title'],
                'excerpt'      => mb_strimwidth((string) ($sp['caption'] ?: 'Postingan resmi media sosial SMA NEGERI 20 BALIKPAPAN.'), 0, 170, '...'),
                'thumbnail'    => $sp['thumbnail'] ?: 'assets/img/news-default.svg',
                'youtube_id'   => null,
                'url'          => $sp['post_url'],
                'open_new_tab' => true,
                'action_label' => 'Buka ' . $sp['platform'],
                'meta_extra'   => $sp['platform'],
                'sort_date'    => $dt,
            ];
        }

        usort($allFeed, static fn (array $a, array $b): int => strtotime((string) $b['sort_date']) <=> strtotime((string) $a['sort_date']));

        // Filter by jenis if selected
        $filteredFeed = $feedFilter === 'all'
            ? $allFeed
            : array_values(array_filter($allFeed, static fn (array $item): bool => $item['feed_type'] === $feedFilter));

        $totalItems = count($filteredFeed);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;
        $latestFeed = array_slice($filteredFeed, $offset, $perPage);

        $data = $this->baseData('Beranda', 'home');
        $data['sliders']           = $sliders;
        $data['latestPosts']       = array_slice($latestPosts, 0, 5);
        $data['latestFeed']        = $latestFeed;
        $data['feedFilter']        = $feedFilter;
        $data['feedPagination']    = [
            'per_page'     => $perPage,
            'current_page' => $currentPage,
            'total_pages'  => $totalPages,
            'total_items'  => $totalItems,
            'start_item'   => $totalItems > 0 ? ($offset + 1) : 0,
            'end_item'     => min($totalItems, $offset + $perPage),
        ];
        $data['latestAlbums']      = array_slice($latestAlbums, 0, 2);
        $data['latestVideos']      = array_slice($latestVideos, 0, 2);
        $data['latestSocialPosts'] = array_slice($latestSocialPosts, 0, 4);

        return view('frontend/home', $data);
    }

    public function read(string $slug)
    {
        $db = db_connect();
        $post = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name, categories.name AS category_name, categories.slug AS category_slug')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.slug', $slug)
            ->where('posts.status', 'published')
            ->get()
            ->getRowArray();

        if (! $post) {
            throw PageNotFoundException::forPageNotFound('Halaman atau berita tidak ditemukan.');
        }

        // Increment views safely
        (new PostModel())->set('views', 'views + 1', false)->where('id', $post['id'])->update();
        $post['views'] = (int) $post['views'] + 1;

        $comments = (new CommentModel())
            ->where('post_id', $post['id'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'DESC')
            ->findAll();

        $activeMenu = 'berita';
        if ($slug === 'profil') {
            $activeMenu = 'profil';
        } elseif ($slug === 'visi-dan-misi') {
            $activeMenu = 'visi-misi';
        } elseif (str_starts_with($slug, 'prestasi-')) {
            $activeMenu = 'prestasi';
        }

        $data = $this->baseData($post['title'], $activeMenu);
        $data['post']     = $post;
        $data['comments'] = $comments;

        return view('frontend/read', $data);
    }

    public function sambutan()
    {
        $data = $this->baseData('Sambutan Kepala Sekolah', 'profil');
        $data['hidePrincipalCard'] = true;
        return view('frontend/sambutan', $data);
    }

    public function category(string $slug)
    {
        $cat = (new CategoryModel())->where('slug', $slug)->first();
        if (! $cat) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $db = db_connect();
        $posts = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name, categories.name AS category_name, categories.slug AS category_slug')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.post_type', 'post')
            ->where('posts.status', 'published')
            ->where('posts.category_id', $cat['id'])
            ->orderBy('posts.published_at', 'DESC')
            ->get()
            ->getResultArray();

        $data = $this->baseData('Kategori: ' . $cat['name'], 'berita');
        $data['heading'] = 'Kategori: ' . $cat['name'];
        $data['posts']   = $posts;

        return view('frontend/list_posts', $data);
    }

    public function tag(string $tag)
    {
        $tag = urldecode(trim($tag));
        $db = db_connect();
        $posts = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name, categories.name AS category_name, categories.slug AS category_slug')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.status', 'published')
            ->like('posts.tags', $tag)
            ->orderBy('posts.published_at', 'DESC')
            ->get()
            ->getResultArray();

        $data = $this->baseData('Tag: ' . $tag, 'berita');
        $data['heading'] = 'Tag: #' . $tag;
        $data['posts']   = $posts;

        return view('frontend/list_posts', $data);
    }

    public function archive(int $year, int $month)
    {
        $db = db_connect();
        $posts = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name, categories.name AS category_name, categories.slug AS category_slug')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left')
            ->where('posts.post_type', 'post')
            ->where('posts.status', 'published')
            ->where('YEAR(posts.published_at)', $year)
            ->where('MONTH(posts.published_at)', $month)
            ->orderBy('posts.published_at', 'DESC')
            ->get()
            ->getResultArray();

        $label = SchoolData::indonesianMonth($month) . ' ' . $year;
        $data = $this->baseData('Arsip ' . $label, 'berita');
        $data['heading'] = 'Arsip Berita: ' . $label;
        $data['posts']   = $posts;

        return view('frontend/list_posts', $data);
    }

    public function search()
    {
        $q = trim((string) $this->request->getGet('q'));
        $posts = [];

        if ($q !== '') {
            $db = db_connect();
            $posts = $db->table('posts')
                ->select('posts.*, users.full_name AS author_name, categories.name AS category_name, categories.slug AS category_slug')
                ->join('users', 'users.id = posts.author_id', 'left')
                ->join('categories', 'categories.id = posts.category_id', 'left')
                ->where('posts.status', 'published')
                ->groupStart()
                    ->like('posts.title', $q)
                    ->orLike('posts.excerpt', $q)
                    ->orLike('posts.content', $q)
                    ->orLike('posts.tags', $q)
                ->groupEnd()
                ->orderBy('posts.published_at', 'DESC')
                ->limit(30)
                ->get()
                ->getResultArray();
        }

        $data = $this->baseData('Pencarian: ' . $q, 'home');
        $data['heading'] = $q !== '' ? 'Hasil Pencarian: "' . $q . '"' : 'Pencarian Berita & Informasi';
        $data['posts']   = $posts;
        $data['query']   = $q;

        return view('frontend/list_posts', $data);
    }

    public function galleryPhoto()
    {
        $albums = (new PhotoAlbumModel())->orderBy('created_at', 'DESC')->findAll();
        $data = $this->baseData('Galeri Foto', 'galeri');
        $data['albums'] = $albums;
        return view('frontend/gallery_photo', $data);
    }

    public function galleryPhotoDetail(string $slug)
    {
        $album = (new PhotoAlbumModel())->where('slug', $slug)->first();
        if (! $album) {
            throw PageNotFoundException::forPageNotFound('Album foto tidak ditemukan.');
        }

        $photos = (new PhotoModel())->where('album_id', $album['id'])->orderBy('id', 'DESC')->findAll();
        $data = $this->baseData($album['title'], 'galeri');
        $data['album']  = $album;
        $data['photos'] = $photos;
        return view('frontend/gallery_photo_detail', $data);
    }

    public function galleryVideo()
    {
        $videos = (new VideoModel())->where('is_active', 1)->orderBy('created_at', 'DESC')->findAll();
        $data = $this->baseData('Galeri Video', 'galeri');
        $data['videos'] = $videos;
        return view('frontend/gallery_video', $data);
    }

    public function gallerySocial()
    {
        $platform = trim((string) $this->request->getGet('platform'));
        $model = (new SocialPostModel())->where('is_active', 1);

        if (in_array($platform, ['Instagram', 'TikTok', 'Facebook', 'YouTube'], true)) {
            $model->where('platform', $platform);
        } else {
            $platform = '';
        }

        $socialPosts = $model->orderBy('posted_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        $db = db_connect();
        $counts = [
            'all'       => $db->table('social_posts')->where('is_active', 1)->countAllResults(),
            'Instagram' => $db->table('social_posts')->where('is_active', 1)->where('platform', 'Instagram')->countAllResults(),
            'TikTok'    => $db->table('social_posts')->where('is_active', 1)->where('platform', 'TikTok')->countAllResults(),
        ];

        $data = $this->baseData('Galeri Media Sosial', 'galeri');
        $data['socialPosts'] = $socialPosts;
        $data['platform']    = $platform;
        $data['counts']      = $counts;

        return view('frontend/gallery_social', $data);
    }

    public function gtkDirectory()
    {
        $typeFilter = trim((string) $this->request->getGet('jenis'));
        $q          = trim((string) $this->request->getGet('q'));

        $db = db_connect();
        // SECURITY: Secara eksplisit TIDAK mengambil kolom `nik` untuk halaman publik
        $builder = $db->table('gtk_directory')
            ->select('full_name, gender, gtk_type, subject_or_role, photo')
            ->where('is_active', 1);

        if (in_array($typeFilter, ['Guru', 'Tenaga Kependidikan'], true)) {
            $builder->where('gtk_type', $typeFilter);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('full_name', $q)
                ->orLike('subject_or_role', $q)
                ->groupEnd();
        }

        $gtkList = $builder
            ->orderBy('gtk_type', 'ASC')
            ->orderBy('full_name', 'ASC')
            ->get()
            ->getResultArray();

        $totalGuru   = $db->table('gtk_directory')->where('is_active', 1)->where('gtk_type', 'Guru')->countAllResults();
        $totalTendik = $db->table('gtk_directory')->where('is_active', 1)->where('gtk_type', 'Tenaga Kependidikan')->countAllResults();

        $data = $this->baseData('Direktori Guru dan Tenaga Kependidikan', 'gtk');
        $data['gtkList']     = $gtkList;
        $data['typeFilter']  = $typeFilter;
        $data['query']       = $q;
        $data['totalGuru']   = $totalGuru;
        $data['totalTendik'] = $totalTendik;

        return view('frontend/gtk_directory', $data);
    }

    public function alumni()
    {
        $data = $this->baseData('Pendaftaran Alumni', 'alumni');
        return view('frontend/alumni', $data);
    }

    public function storeAlumni()
    {
        $rules = [
            'full_name'        => 'required|min_length[3]|max_length[120]',
            'nis'              => 'permit_empty|max_length[40]',
            'gender'           => 'required|in_list[L,P]',
            'birth_place'      => 'required|max_length[80]',
            'birth_date'       => 'required|valid_date[Y-m-d]',
            'graduation_year'  => 'required|integer|greater_than_equal_to[1990]|less_than_equal_to[2030]',
            'phone'            => 'required|max_length[30]',
            'email'            => 'required|valid_email|max_length[120]',
            'address'          => 'required|max_length[500]',
            'current_activity' => 'permit_empty|max_length[180]',
        ];

        $photoFile = $this->request->getFile('photo');
        if ($photoFile && $photoFile->isValid() && ! $photoFile->hasMoved()) {
            $rules['photo'] = 'is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png]|max_size[photo,1024]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $photoPath = null;
        if ($photoFile && $photoFile->isValid() && ! $photoFile->hasMoved()) {
            $newName = $photoFile->getRandomName();
            $uploadDir = FCPATH . 'uploads/alumni';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $photoFile->move($uploadDir, $newName);
            $photoPath = 'uploads/alumni/' . $newName;
        }

        (new AlumniModel())->insert([
            'full_name'        => strip_tags(trim((string) $this->request->getPost('full_name'))),
            'nis'              => strip_tags(trim((string) $this->request->getPost('nis'))),
            'gender'           => $this->request->getPost('gender'),
            'birth_place'      => strip_tags(trim((string) $this->request->getPost('birth_place'))),
            'birth_date'       => $this->request->getPost('birth_date'),
            'graduation_year'  => (int) $this->request->getPost('graduation_year'),
            'phone'            => strip_tags(trim((string) $this->request->getPost('phone'))),
            'email'            => trim((string) $this->request->getPost('email')),
            'address'          => strip_tags(trim((string) $this->request->getPost('address'))),
            'current_activity' => strip_tags(trim((string) $this->request->getPost('current_activity'))),
            'photo'            => $photoPath,
            'status'           => 'pending',
        ]);

        return redirect()->to('/pendaftaran-alumni')->with('success', 'Terima kasih! Data pendaftaran alumni Anda telah diterima dan menunggu verifikasi.');
    }

    public function contact()
    {
        $data = $this->baseData('Hubungi Kami', 'kontak');
        return view('frontend/contact', $data);
    }

    public function storeContact()
    {
        $throttler = service('throttler');
        if ($throttler->check('contact_' . md5((string) $this->request->getIPAddress()), 5, MINUTE) === false) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak pengiriman pesan. Coba lagi beberapa saat.');
        }

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[120]',
            'email'     => 'required|valid_email|max_length[120]',
            'website'   => 'permit_empty|valid_url_strict|max_length[255]',
            'message'   => 'required|min_length[10]|max_length[2000]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MessageModel())->insert([
            'full_name'  => strip_tags(trim((string) $this->request->getPost('full_name'))),
            'email'      => trim((string) $this->request->getPost('email')),
            'website'    => trim((string) $this->request->getPost('website')),
            'message'    => strip_tags(trim((string) $this->request->getPost('message'))),
            'is_read'    => 0,
            'ip_address' => $this->request->getIPAddress(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/hubungi-kami')->with('success', 'Pesan Anda telah berhasil dikirim. Terima kasih telah menghubungi kami.');
    }

    public function storeComment(int $postId)
    {
        $post = (new PostModel())->where('id', $postId)->where('status', 'published')->first();
        if (! $post) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'author_name'  => 'required|min_length[2]|max_length[120]',
            'author_email' => 'required|valid_email|max_length[120]',
            'content'      => 'required|min_length[5]|max_length[1500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('comment_errors', $this->validator->getErrors());
        }

        (new CommentModel())->insert([
            'post_id'      => $postId,
            'author_name'  => strip_tags(trim((string) $this->request->getPost('author_name'))),
            'author_email' => trim((string) $this->request->getPost('author_email')),
            'content'      => strip_tags(trim((string) $this->request->getPost('content'))),
            'status'       => 'pending',
            'ip_address'   => $this->request->getIPAddress(),
        ]);

        return redirect()->to('/read/' . $post['slug'])->with('comment_success', 'Komentar Anda telah dikirim dan menunggu moderasi pengelola.');
    }

    public function subscribe()
    {
        $rules = ['email' => 'required|valid_email|max_length[120]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('sub_error', 'Masukkan alamat email yang valid.');
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $model = new SubscriberModel();
        if ($model->where('email', $email)->first()) {
            return redirect()->back()->with('sub_success', 'Email Anda sudah terdaftar dalam layanan berita kami.');
        }

        $model->insert([
            'email'      => $email,
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('sub_success', 'Terima kasih telah berlangganan informasi sekolah!');
    }

    public function feed()
    {
        $shared = SchoolData::getSharedData();
        $posts = (new PostModel())
            ->where('post_type', 'post')
            ->where('status', 'published')
            ->orderBy('published_at', 'DESC')
            ->limit(15)
            ->findAll();

        $xmlEsc = static fn (string $v): string => htmlspecialchars($v, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0"><channel>';
        $xml .= '<title>' . $xmlEsc($shared['settings']['school_name'] ?? 'SMA NEGERI 20 BALIKPAPAN') . '</title>';
        $xml .= '<link>' . $xmlEsc(base_url('/')) . '</link>';
        $xml .= '<description>' . $xmlEsc($shared['settings']['school_tagline'] ?? '') . '</description>';
        foreach ($posts as $p) {
            $xml .= '<item>';
            $xml .= '<title>' . $xmlEsc($p['title']) . '</title>';
            $xml .= '<link>' . $xmlEsc(base_url('read/' . $p['slug'])) . '</link>';
            $xml .= '<description>' . $xmlEsc(strip_tags($p['excerpt'] ?? '')) . '</description>';
            $xml .= '<pubDate>' . date(DATE_RSS, strtotime($p['published_at'] ?? 'now')) . '</pubDate>';
            $xml .= '</item>';
        }
        $xml .= '</channel></rss>';

        return $this->response->setContentType('application/rss+xml', 'UTF-8')->setBody($xml);
    }
}
