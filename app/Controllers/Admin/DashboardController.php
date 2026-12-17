<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\HtmlSanitizer;
use App\Models\AlumniModel;
use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\MessageModel;
use App\Models\PhotoAlbumModel;
use App\Models\PhotoModel;
use App\Models\PostModel;
use App\Models\QuoteModel;
use App\Models\SocialPostModel;
use App\Models\SubscriberModel;
use App\Models\UserModel;
use App\Models\VideoModel;

class DashboardController extends BaseController
{
    private function isAdmin(): bool
    {
        return session()->get('role') === 'admin';
    }

    public function index()
    {
        $db = db_connect();
        $stats = [
            'posts'       => $db->table('posts')->where('post_type', 'post')->countAllResults(),
            'pages'       => $db->table('posts')->where('post_type', 'page')->countAllResults(),
            'comments'    => $db->table('comments')->where('status', 'pending')->countAllResults(),
            'messages'    => $db->table('messages')->where('is_read', 0)->countAllResults(),
            'albums'      => $db->table('photo_albums')->countAllResults(),
            'videos'      => $db->table('videos')->countAllResults(),
            'alumni'      => $db->table('alumni')->countAllResults(),
            'subscribers' => $db->table('subscribers')->countAllResults(),
            'users'       => $db->table('users')->countAllResults(),
        ];

        $recentPosts = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->orderBy('posts.created_at', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return view('admin/dashboard', [
            'title'       => 'Dashboard Pengelola',
            'activeMenu'  => 'dashboard',
            'stats'       => $stats,
            'recentPosts' => $recentPosts,
        ]);
    }

    // ==================== POSTS / BERITA ====================
    public function posts()
    {
        $q           = trim((string) $this->request->getGet('q'));
        $typeFilter  = trim((string) $this->request->getGet('type'));
        $statusFilter = trim((string) $this->request->getGet('status'));
        $perPage     = 10;
        $currentPage = max(1, (int) ($this->request->getGet('page') ?? 1));

        $db = db_connect();
        $builder = $db->table('posts')
            ->select('posts.*, users.full_name AS author_name, categories.name AS category_name')
            ->join('users', 'users.id = posts.author_id', 'left')
            ->join('categories', 'categories.id = posts.category_id', 'left');

        // Pengelola web biasa hanya melihat berita (post) miliknya sendiri
        if (! $this->isAdmin()) {
            $builder->where('posts.post_type', 'post')->where('posts.author_id', session()->get('user_id'));
        } elseif (in_array($typeFilter, ['post', 'page'], true)) {
            $builder->where('posts.post_type', $typeFilter);
        }

        if (in_array($statusFilter, ['published', 'draft'], true)) {
            $builder->where('posts.status', $statusFilter);
        }

        if ($q !== '') {
            $builder->groupStart()
                ->like('posts.title', $q)
                ->orLike('posts.slug', $q)
                ->orLike('posts.tags', $q)
                ->orLike('users.full_name', $q)
                ->groupEnd();
        }

        $totalItems = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        $posts = $builder
            ->orderBy('COALESCE(posts.published_at, posts.created_at)', 'DESC', false)
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        return view('admin/posts', [
            'title'        => 'Kelola Tulisan & Halaman',
            'activeMenu'   => 'posts',
            'posts'        => $posts,
            'categories'   => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
            'query'        => $q,
            'typeFilter'   => $typeFilter,
            'statusFilter' => $statusFilter,
            'pagination'   => [
                'per_page'     => $perPage,
                'current_page' => $currentPage,
                'total_pages'  => $totalPages,
                'total_items'  => $totalItems,
                'start_item'   => $totalItems > 0 ? ($offset + 1) : 0,
                'end_item'     => min($totalItems, $offset + $perPage),
            ],
        ]);
    }

    public function postForm(?int $id = null)
    {
        $post = null;
        if ($id !== null) {
            $post = (new PostModel())->find($id);
            if (! $post) {
                return redirect()->to('/admin/posts')->with('error', 'Tulisan tidak ditemukan.');
            }
            if (! $this->isAdmin() && ((int) $post['author_id'] !== (int) session()->get('user_id') || $post['post_type'] === 'page')) {
                AuditLogger::log('ACCESS_DENIED', 'Editor mencoba mengedit tulisan bukan miliknya ID #' . $id);
                return $this->response->setStatusCode(403)->setBody(view('errors/forbidden', [
                    'message' => 'Anda hanya diperbolehkan mengedit berita yang Anda buat sendiri.',
                ]));
            }
        }

        return view('admin/post_form', [
            'title'      => $post ? 'Edit Tulisan' : 'Tulis Berita Baru',
            'activeMenu' => 'posts',
            'post'       => $post,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function savePost(?int $id = null)
    {
        $postModel = new PostModel();
        $existing  = $id ? $postModel->find($id) : null;

        if ($existing && ! $this->isAdmin() && ((int) $existing['author_id'] !== (int) session()->get('user_id') || $existing['post_type'] === 'page')) {
            return $this->response->setStatusCode(403)->setBody(view('errors/forbidden'));
        }

        $rules = [
            'title'          => 'required|min_length[4]|max_length[220]',
            'content'        => 'required|min_length[10]',
            'status'         => 'required|in_list[published,draft]',
            'published_date' => 'permit_empty|valid_date[Y-m-d]',
        ];

        $thumbFile = $this->request->getFile('thumbnail');
        if ($thumbFile && $thumbFile->isValid() && ! $thumbFile->hasMoved()) {
            $rules['thumbnail'] = 'is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|max_size[thumbnail,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title     = strip_tags(trim((string) $this->request->getPost('title')));
        $cleanHtml = HtmlSanitizer::clean((string) $this->request->getPost('content'));
        $excerpt   = strip_tags(trim((string) $this->request->getPost('excerpt')));
        if ($excerpt === '') {
            $excerpt = mb_strimwidth(strip_tags($cleanHtml), 0, 180, '...');
        }

        $postType = $this->isAdmin() && $this->request->getPost('post_type') === 'page' ? 'page' : 'post';

        $hideThumbnail = $this->request->getPost('hide_thumbnail') === '1';
        if ($hideThumbnail) {
            $thumbPath = null;
        } else {
            $thumbPath = $existing ? $existing['thumbnail'] : 'assets/img/news-default.svg';
            if ($thumbFile && $thumbFile->isValid() && ! $thumbFile->hasMoved()) {
                $dir = FCPATH . 'uploads/posts';
                if (! is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $newName = $thumbFile->getRandomName();
                $thumbFile->move($dir, $newName);
                $thumbPath = 'uploads/posts/' . $newName;
            } elseif ($thumbPath === null) {
                $thumbPath = 'assets/img/news-default.svg';
            }
        }

        $slugBase = url_title($title, '-', true);
        $slug     = $existing ? $existing['slug'] : ($slugBase . '-' . substr(md5(uniqid('', true)), 0, 5));

        $pubDateInput = trim((string) $this->request->getPost('published_date'));
        $pubTimeInput = trim((string) $this->request->getPost('published_time'));
        if ($pubDateInput !== '') {
            $timePart = preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $pubTimeInput)
                ? (strlen($pubTimeInput) === 5 ? $pubTimeInput . ':00' : $pubTimeInput)
                : ($existing && ! empty($existing['published_at']) ? date('H:i:s', strtotime($existing['published_at'])) : date('H:i:s'));
            $publishedAt = $pubDateInput . ' ' . $timePart;
        } else {
            $publishedAt = $existing['published_at'] ?? date('Y-m-d H:i:s');
        }

        $payload = [
            'title'        => $title,
            'slug'         => $slug,
            'excerpt'      => $excerpt,
            'content'      => $cleanHtml,
            'post_type'    => $postType,
            'category_id'  => $this->request->getPost('category_id') ?: null,
            'tags'         => strip_tags(trim((string) $this->request->getPost('tags'))),
            'thumbnail'    => $thumbPath,
            'status'       => $this->request->getPost('status'),
            'published_at' => $publishedAt,
        ];

        if ($existing) {
            $postModel->update($id, $payload);
            AuditLogger::log('POST_UPDATE', 'Mengubah tulisan: ' . $title);
            return redirect()->to('/admin/posts')->with('success', 'Tulisan berhasil diperbarui.');
        }

        $payload['author_id'] = (int) session()->get('user_id');
        $postModel->insert($payload);
        AuditLogger::log('POST_CREATE', 'Membuat tulisan baru: ' . $title);
        return redirect()->to('/admin/posts')->with('success', 'Tulisan baru berhasil disimpan.');
    }

    public function deletePost(int $id)
    {
        $postModel = new PostModel();
        $post = $postModel->find($id);
        if (! $post) {
            return redirect()->to('/admin/posts')->with('error', 'Tulisan tidak ditemukan.');
        }
        if (! $this->isAdmin() && ((int) $post['author_id'] !== (int) session()->get('user_id') || $post['post_type'] === 'page')) {
            return $this->response->setStatusCode(403)->setBody(view('errors/forbidden'));
        }

        $postModel->delete($id);
        AuditLogger::log('POST_DELETE', 'Menghapus tulisan: ' . $post['title']);
        return redirect()->to('/admin/posts')->with('success', 'Tulisan berhasil dihapus.');
    }

    /**
     * Endpoint upload gambar khusus TinyMCE (dilindungi auth & CSRF)
     */
    public function uploadEditorImage()
    {
        $file = $this->request->getFile('file');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'File gambar tidak valid.']);
        }

        $rules = [
            'file' => 'uploaded[file]|is_image[file]|mime_in[file,image/jpg,image/jpeg,image/png,image/webp]|max_size[file,3072]',
        ];
        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON([
                'error' => implode(' ', $this->validator->getErrors()),
            ]);
        }

        $dir = FCPATH . 'uploads/editor';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        $url = base_url('uploads/editor/' . $newName);
        AuditLogger::log('EDITOR_IMAGE_UPLOAD', 'Mengunggah gambar di TinyMCE: ' . $newName);

        return $this->response->setJSON(['location' => $url]);
    }

    // ==================== GALLERY (FOTO, VIDEO, MEDIA SOSIAL TERPISAH) ====================
    public function gallery()
    {
        return redirect()->to('/admin/gallery/photos');
    }

    public function galleryPhotos()
    {
        $q           = trim((string) $this->request->getGet('q'));
        $perPage     = 10;
        $currentPage = max(1, (int) ($this->request->getGet('page') ?? 1));

        $db = db_connect();
        $countBuilder = $db->table('photo_albums');
        if ($q !== '') {
            $countBuilder->groupStart()
                ->like('title', $q)
                ->orLike('description', $q)
                ->orLike('slug', $q)
                ->groupEnd();
        }
        $totalItems = (int) $countBuilder->countAllResults();
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        $builder = $db->table('photo_albums')
            ->select('photo_albums.*, COUNT(photos.id) AS photo_count')
            ->join('photos', 'photos.album_id = photo_albums.id', 'left')
            ->groupBy('photo_albums.id');

        if ($q !== '') {
            $builder->groupStart()
                ->like('photo_albums.title', $q)
                ->orLike('photo_albums.description', $q)
                ->orLike('photo_albums.slug', $q)
                ->groupEnd();
        }

        $albums = $builder
            ->orderBy('photo_albums.created_at', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        $allAlbums = (new PhotoAlbumModel())->select('id, title')->orderBy('created_at', 'DESC')->findAll();

        return view('admin/gallery_photos', [
            'title'      => 'Kelola Galeri Foto',
            'activeMenu' => 'gallery_photos',
            'albums'     => $albums,
            'allAlbums'  => $allAlbums,
            'query'      => $q,
            'pagination' => [
                'per_page'     => $perPage,
                'current_page' => $currentPage,
                'total_pages'  => $totalPages,
                'total_items'  => $totalItems,
                'start_item'   => $totalItems > 0 ? ($offset + 1) : 0,
                'end_item'     => min($totalItems, $offset + $perPage),
            ],
        ]);
    }

    public function galleryVideos()
    {
        $q            = trim((string) $this->request->getGet('q'));
        $statusFilter = trim((string) $this->request->getGet('status'));
        $perPage      = 10;
        $currentPage  = max(1, (int) ($this->request->getGet('page') ?? 1));

        $db = db_connect();
        $builder = $db->table('videos');

        if (in_array($statusFilter, ['0', '1'], true)) {
            $builder->where('is_active', (int) $statusFilter);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('title', $q)
                ->orLike('youtube_id', $q)
                ->orLike('description', $q)
                ->groupEnd();
        }

        $totalItems = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        $videos = $builder
            ->orderBy('created_at', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        return view('admin/gallery_videos', [
            'title'        => 'Kelola Galeri Video',
            'activeMenu'   => 'gallery_videos',
            'videos'       => $videos,
            'query'        => $q,
            'statusFilter' => $statusFilter,
            'pagination'   => [
                'per_page'     => $perPage,
                'current_page' => $currentPage,
                'total_pages'  => $totalPages,
                'total_items'  => $totalItems,
                'start_item'   => $totalItems > 0 ? ($offset + 1) : 0,
                'end_item'     => min($totalItems, $offset + $perPage),
            ],
        ]);
    }

    public function gallerySocial()
    {
        $q              = trim((string) $this->request->getGet('q'));
        $platformFilter = trim((string) $this->request->getGet('platform'));
        $perPage        = 10;
        $currentPage    = max(1, (int) ($this->request->getGet('page') ?? 1));

        $db = db_connect();
        $builder = $db->table('social_posts');

        if (in_array($platformFilter, ['Instagram', 'TikTok', 'Facebook', 'YouTube'], true)) {
            $builder->where('platform', $platformFilter);
        }
        if ($q !== '') {
            $builder->groupStart()
                ->like('title', $q)
                ->orLike('caption', $q)
                ->orLike('post_url', $q)
                ->groupEnd();
        }

        $totalItems = (int) $builder->countAllResults(false);
        $totalPages = max(1, (int) ceil($totalItems / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        $socialPosts = $builder
            ->orderBy('posted_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit($perPage, $offset)
            ->get()
            ->getResultArray();

        return view('admin/gallery_social', [
            'title'          => 'Kelola Galeri Media Sosial',
            'activeMenu'     => 'gallery_social',
            'socialPosts'    => $socialPosts,
            'query'          => $q,
            'platformFilter' => $platformFilter,
            'pagination'     => [
                'per_page'     => $perPage,
                'current_page' => $currentPage,
                'total_pages'  => $totalPages,
                'total_items'  => $totalItems,
                'start_item'   => $totalItems > 0 ? ($offset + 1) : 0,
                'end_item'     => min($totalItems, $offset + $perPage),
            ],
        ]);
    }

    public function manageAlbum(int $id)
    {
        $album = (new PhotoAlbumModel())->find($id);
        if (! $album) {
            return redirect()->to('/admin/gallery/photos')->with('error', 'Album foto tidak ditemukan.');
        }

        $photos = (new PhotoModel())
            ->where('album_id', $id)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('admin/album_manage', [
            'title'      => 'Edit Album & Kelola Foto',
            'activeMenu' => 'gallery_photos',
            'album'      => $album,
            'photos'     => $photos,
        ]);
    }

    public function updateAlbum(int $id)
    {
        $albumModel = new PhotoAlbumModel();
        $album = $albumModel->find($id);
        if (! $album) {
            return redirect()->to('/admin/gallery')->with('error', 'Album foto tidak ditemukan.');
        }

        $rules = [
            'title'       => 'required|min_length[3]|max_length[180]',
            'description' => 'permit_empty|max_length[500]',
            'posted_date' => 'permit_empty|valid_date[Y-m-d]',
        ];
        $cover = $this->request->getFile('cover_image');
        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            $rules['cover_image'] = 'is_image[cover_image]|mime_in[cover_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[cover_image,2048]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $coverPath = $album['cover_image'];
        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            $dir = FCPATH . 'uploads/gallery';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $cover->getRandomName();
            $cover->move($dir, $newName);
            $coverPath = 'uploads/gallery/' . $newName;
        }

        $title = strip_tags(trim((string) $this->request->getPost('title')));
        $postedDate = trim((string) $this->request->getPost('posted_date'));
        $updatePayload = [
            'title'       => $title,
            'description' => strip_tags(trim((string) $this->request->getPost('description'))),
            'cover_image' => $coverPath,
        ];
        if ($postedDate !== '') {
            $timePart = ! empty($album['created_at']) ? date('H:i:s', strtotime($album['created_at'])) : date('H:i:s');
            $updatePayload['created_at'] = $postedDate . ' ' . $timePart;
        }
        $albumModel->update($id, $updatePayload);

        AuditLogger::log('ALBUM_UPDATE', 'Mengubah album foto ID #' . $id . ': ' . $title);
        return redirect()->to('/admin/gallery/album/' . $id)->with('success', 'Informasi album berhasil diperbarui.');
    }

    public function storeAlbumPhotos(int $albumId)
    {
        $album = (new PhotoAlbumModel())->find($albumId);
        if (! $album) {
            return redirect()->to('/admin/gallery')->with('error', 'Album foto tidak ditemukan.');
        }

        $files = $this->request->getFileMultiple('photos');
        if (empty($files)) {
            return redirect()->back()->with('error', 'Pilih minimal satu file foto untuk diunggah.');
        }

        $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        $dir = FCPATH . 'uploads/gallery';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $photoModel   = new PhotoModel();
        $baseTitle    = strip_tags(trim((string) $this->request->getPost('title')));
        $caption      = strip_tags(trim((string) $this->request->getPost('caption')));
        $uploaded     = 0;
        $skippedError = [];

        foreach ($files as $idx => $file) {
            if (! $file->isValid() || $file->hasMoved()) {
                continue;
            }
            $mime = (string) $file->getMimeType();
            if (! in_array($mime, $allowedMimes, true)) {
                $skippedError[] = $file->getClientName() . ' (format harus JPG/PNG/WebP)';
                continue;
            }
            if ($file->getSizeByUnit('kb') > 2048) {
                $skippedError[] = $file->getClientName() . ' (ukuran melebihi 2MB)';
                continue;
            }

            $newName = $file->getRandomName();
            $file->move($dir, $newName);
            $path = 'uploads/gallery/' . $newName;

            $photoTitle = $baseTitle !== ''
                ? (count($files) > 1 ? $baseTitle . ' #' . ($idx + 1) : $baseTitle)
                : pathinfo($file->getClientName(), PATHINFO_FILENAME);

            $photoModel->insert([
                'album_id' => $albumId,
                'title'    => substr(strip_tags($photoTitle), 0, 180),
                'image'    => $path,
                'caption'  => $caption,
            ]);
            $uploaded++;
        }

        $redirectTo = $this->request->getPost('redirect_to') === 'gallery'
            ? '/admin/gallery/photos'
            : '/admin/gallery/album/' . $albumId;

        if ($uploaded === 0) {
            $msg = 'Tidak ada foto yang berhasil diunggah.';
            if (! empty($skippedError)) {
                $msg .= ' ' . implode(', ', $skippedError);
            }
            return redirect()->to($redirectTo)->with('error', $msg);
        }

        AuditLogger::log('PHOTO_UPLOAD', "Mengunggah {$uploaded} foto ke album #{$albumId} ({$album['title']})");
        $msg = "{$uploaded} foto berhasil diunggah ke album \"" . $album['title'] . '".';
        if (! empty($skippedError)) {
            $msg .= ' Dilewati: ' . implode(', ', $skippedError);
        }
        return redirect()->to($redirectTo)->with('success', $msg);
    }

    public function updatePhoto(int $photoId)
    {
        $photoModel = new PhotoModel();
        $photo = $photoModel->find($photoId);
        if (! $photo) {
            return redirect()->to('/admin/gallery/photos')->with('error', 'Foto tidak ditemukan.');
        }

        $rules = [
            'title'   => 'required|min_length[1]|max_length[180]',
            'caption' => 'permit_empty|max_length[1000]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $albumId = (int) $photo['album_id'];
        $title   = strip_tags(trim((string) $this->request->getPost('title')));
        $caption = strip_tags(trim((string) $this->request->getPost('caption')));

        $photoModel->update($photoId, [
            'title'   => $title,
            'caption' => $caption,
        ]);

        AuditLogger::log('PHOTO_UPDATE', 'Mengubah judul/caption foto ID #' . $photoId . ' di album #' . $albumId);
        return redirect()->to('/admin/gallery/album/' . $albumId)->with('success', 'Judul dan caption foto berhasil diperbarui.');
    }

    public function deletePhoto(int $photoId)
    {
        $photoModel = new PhotoModel();
        $photo = $photoModel->find($photoId);
        if (! $photo) {
            return redirect()->to('/admin/gallery')->with('error', 'Foto tidak ditemukan.');
        }

        $albumId = (int) $photo['album_id'];
        $photoModel->delete($photoId);
        AuditLogger::log('PHOTO_DELETE', 'Menghapus foto ID #' . $photoId . ' dari album #' . $albumId);
        return redirect()->to('/admin/gallery/album/' . $albumId)->with('success', 'Foto berhasil dihapus dari album.');
    }

    public function setAlbumCover(int $photoId)
    {
        $photo = (new PhotoModel())->find($photoId);
        if (! $photo) {
            return redirect()->to('/admin/gallery')->with('error', 'Foto tidak ditemukan.');
        }

        $albumId = (int) $photo['album_id'];
        (new PhotoAlbumModel())->update($albumId, ['cover_image' => $photo['image']]);
        AuditLogger::log('ALBUM_COVER_UPDATE', 'Mengubah sampul album #' . $albumId . ' dari foto #' . $photoId);
        return redirect()->to('/admin/gallery/album/' . $albumId)->with('success', 'Foto berhasil dijadikan sampul album.');
    }

    public function storeAlbum()
    {
        $rules = [
            'title'       => 'required|min_length[3]|max_length[180]',
            'description' => 'permit_empty|max_length[500]',
            'posted_date' => 'permit_empty|valid_date[Y-m-d]',
        ];
        $cover = $this->request->getFile('cover_image');
        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            $rules['cover_image'] = 'is_image[cover_image]|mime_in[cover_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[cover_image,2048]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $coverPath = 'assets/img/slider-2.svg';
        if ($cover && $cover->isValid() && ! $cover->hasMoved()) {
            $dir = FCPATH . 'uploads/gallery';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $cover->getRandomName();
            $cover->move($dir, $newName);
            $coverPath = 'uploads/gallery/' . $newName;
        }

        $title = strip_tags(trim((string) $this->request->getPost('title')));
        $postedDate = trim((string) $this->request->getPost('posted_date'));
        $createdAt  = $postedDate !== '' ? ($postedDate . ' ' . date('H:i:s')) : date('Y-m-d H:i:s');

        $albumId = (new PhotoAlbumModel())->insert([
            'title'       => $title,
            'slug'        => url_title($title, '-', true) . '-' . substr(md5(uniqid('', true)), 0, 4),
            'description' => strip_tags(trim((string) $this->request->getPost('description'))),
            'cover_image' => $coverPath,
            'author_id'   => (int) session()->get('user_id'),
            'created_at'  => $createdAt,
        ]);

        // Also add cover as first photo in the album
        (new PhotoModel())->insert([
            'album_id' => $albumId,
            'title'    => $title,
            'image'    => $coverPath,
            'caption'  => strip_tags(trim((string) $this->request->getPost('description'))),
        ]);

        AuditLogger::log('ALBUM_CREATE', 'Menambahkan album foto: ' . $title);
        return redirect()->to('/admin/gallery/photos')->with('success', 'Album foto berhasil ditambahkan.');
    }

    public function deleteAlbum(int $id)
    {
        (new PhotoAlbumModel())->delete($id);
        AuditLogger::log('ALBUM_DELETE', 'Menghapus album foto ID #' . $id);
        return redirect()->to('/admin/gallery/photos')->with('success', 'Album foto berhasil dihapus.');
    }

    public function storeVideo()
    {
        $rules = [
            'title'       => 'required|min_length[3]|max_length[180]',
            'youtube_id'  => 'required|min_length[5]|max_length[255]',
            'posted_date' => 'permit_empty|valid_date[Y-m-d]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $ytId       = HtmlSanitizer::extractYoutubeId((string) $this->request->getPost('youtube_id'));
        $title      = strip_tags(trim((string) $this->request->getPost('title')));
        $postedDate = trim((string) $this->request->getPost('posted_date'));
        $createdAt  = $postedDate !== '' ? ($postedDate . ' ' . date('H:i:s')) : date('Y-m-d H:i:s');

        (new VideoModel())->insert([
            'title'       => $title,
            'youtube_id'  => $ytId,
            'description' => strip_tags(trim((string) $this->request->getPost('description'))),
            'author_id'   => (int) session()->get('user_id'),
            'is_active'   => 1,
            'created_at'  => $createdAt,
        ]);

        AuditLogger::log('VIDEO_CREATE', 'Menambahkan video YouTube: ' . $title);
        return redirect()->to('/admin/gallery/videos')->with('success', 'Video berhasil ditambahkan.');
    }

    public function updateVideo(int $id)
    {
        $videoModel = new VideoModel();
        $video = $videoModel->find($id);
        if (! $video) {
            return redirect()->to('/admin/gallery')->with('error', 'Video tidak ditemukan.');
        }

        $rules = [
            'title'       => 'required|min_length[3]|max_length[180]',
            'youtube_id'  => 'required|min_length[5]|max_length[255]',
            'posted_date' => 'permit_empty|valid_date[Y-m-d]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $ytId       = HtmlSanitizer::extractYoutubeId((string) $this->request->getPost('youtube_id'));
        $title      = strip_tags(trim((string) $this->request->getPost('title')));
        $postedDate = trim((string) $this->request->getPost('posted_date'));

        $payload = [
            'title'       => $title,
            'youtube_id'  => $ytId,
            'description' => strip_tags(trim((string) $this->request->getPost('description'))),
            'is_active'   => $this->request->getPost('is_active') === '0' ? 0 : 1,
        ];
        if ($postedDate !== '') {
            $timePart = ! empty($video['created_at']) ? date('H:i:s', strtotime($video['created_at'])) : date('H:i:s');
            $payload['created_at'] = $postedDate . ' ' . $timePart;
        }

        $videoModel->update($id, $payload);

        AuditLogger::log('VIDEO_UPDATE', 'Mengubah video YouTube ID #' . $id . ': ' . $title);
        return redirect()->to('/admin/gallery/videos')->with('success', 'Video berhasil diperbarui.');
    }

    public function deleteVideo(int $id)
    {
        (new VideoModel())->delete($id);
        AuditLogger::log('VIDEO_DELETE', 'Menghapus video ID #' . $id);
        return redirect()->to('/admin/gallery/videos')->with('success', 'Video berhasil dihapus.');
    }

    // ==================== SOCIAL MEDIA GALLERY (INSTAGRAM, TIKTOK, ETC.) ====================
    public function storeSocialPost()
    {
        $rules = [
            'platform'  => 'required|in_list[Instagram,TikTok,Facebook,YouTube]',
            'title'     => 'required|min_length[3]|max_length[180]',
            'post_url'  => 'required|valid_url_strict|max_length[255]',
            'caption'   => 'permit_empty|max_length[1000]',
            'posted_at' => 'permit_empty|valid_date[Y-m-d]',
        ];
        $thumb = $this->request->getFile('thumbnail');
        if ($thumb && $thumb->isValid() && ! $thumb->hasMoved()) {
            $rules['thumbnail'] = 'is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|max_size[thumbnail,2048]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $thumbPath = null;
        if ($thumb && $thumb->isValid() && ! $thumb->hasMoved()) {
            $dir = FCPATH . 'uploads/social';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $thumb->getRandomName();
            $thumb->move($dir, $newName);
            $thumbPath = 'uploads/social/' . $newName;
        }

        $title    = strip_tags(trim((string) $this->request->getPost('title')));
        $platform = (string) $this->request->getPost('platform');

        (new SocialPostModel())->insert([
            'platform'  => $platform,
            'title'     => $title,
            'post_url'  => trim((string) $this->request->getPost('post_url')),
            'thumbnail' => $thumbPath,
            'caption'   => strip_tags(trim((string) $this->request->getPost('caption'))),
            'posted_at' => $this->request->getPost('posted_at') ?: date('Y-m-d'),
            'author_id' => (int) session()->get('user_id'),
            'is_active' => 1,
        ]);

        AuditLogger::log('SOCIAL_CREATE', "Menambahkan postingan {$platform}: {$title}");
        return redirect()->to('/admin/gallery/social')->with('success', 'Postingan media sosial berhasil ditambahkan.');
    }

    public function updateSocialPost(int $id)
    {
        $model = new SocialPostModel();
        $row   = $model->find($id);
        if (! $row) {
            return redirect()->to('/admin/gallery')->with('error', 'Postingan media sosial tidak ditemukan.');
        }

        $rules = [
            'platform'  => 'required|in_list[Instagram,TikTok,Facebook,YouTube]',
            'title'     => 'required|min_length[3]|max_length[180]',
            'post_url'  => 'required|valid_url_strict|max_length[255]',
            'caption'   => 'permit_empty|max_length[1000]',
            'posted_at' => 'permit_empty|valid_date[Y-m-d]',
        ];
        $thumb = $this->request->getFile('thumbnail');
        if ($thumb && $thumb->isValid() && ! $thumb->hasMoved()) {
            $rules['thumbnail'] = 'is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|max_size[thumbnail,2048]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $thumbPath = $row['thumbnail'];
        if ($thumb && $thumb->isValid() && ! $thumb->hasMoved()) {
            $dir = FCPATH . 'uploads/social';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $thumb->getRandomName();
            $thumb->move($dir, $newName);
            $thumbPath = 'uploads/social/' . $newName;
        }

        $title    = strip_tags(trim((string) $this->request->getPost('title')));
        $platform = (string) $this->request->getPost('platform');

        $model->update($id, [
            'platform'  => $platform,
            'title'     => $title,
            'post_url'  => trim((string) $this->request->getPost('post_url')),
            'thumbnail' => $thumbPath,
            'caption'   => strip_tags(trim((string) $this->request->getPost('caption'))),
            'posted_at' => $this->request->getPost('posted_at') ?: $row['posted_at'],
            'is_active' => $this->request->getPost('is_active') === '0' ? 0 : 1,
        ]);

        AuditLogger::log('SOCIAL_UPDATE', "Mengubah postingan {$platform} ID #{$id}: {$title}");
        return redirect()->to('/admin/gallery/social')->with('success', 'Postingan media sosial berhasil diperbarui.');
    }

    public function deleteSocialPost(int $id)
    {
        (new SocialPostModel())->delete($id);
        AuditLogger::log('SOCIAL_DELETE', 'Menghapus postingan media sosial ID #' . $id);
        return redirect()->to('/admin/gallery/social')->with('success', 'Postingan media sosial berhasil dihapus.');
    }

    // ==================== QUOTES ====================
    public function quotes()
    {
        return view('admin/quotes', [
            'title'      => 'Kelola Kutipan',
            'activeMenu' => 'quotes',
            'quotes'     => (new QuoteModel())->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function storeQuote()
    {
        if (! $this->validate(['quote_text' => 'required|min_length[5]|max_length[500]'])) {
            return redirect()->back()->with('error', 'Teks kutipan wajib diisi (min 5 karakter).');
        }
        (new QuoteModel())->insert([
            'quote_text'  => strip_tags(trim((string) $this->request->getPost('quote_text'))),
            'author_name' => strip_tags(trim((string) $this->request->getPost('author_name'))) ?: 'Anonim',
            'is_active'   => 1,
        ]);
        return redirect()->to('/admin/quotes')->with('success', 'Kutipan berhasil ditambahkan.');
    }

    public function deleteQuote(int $id)
    {
        (new QuoteModel())->delete($id);
        return redirect()->to('/admin/quotes')->with('success', 'Kutipan berhasil dihapus.');
    }

    // ==================== COMMENTS MODERATION ====================
    public function comments()
    {
        $db = db_connect();
        $comments = $db->table('comments')
            ->select('comments.*, posts.title AS post_title, posts.slug AS post_slug')
            ->join('posts', 'posts.id = comments.post_id', 'left')
            ->orderBy('comments.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('admin/comments', [
            'title'      => 'Moderasi Komentar',
            'activeMenu' => 'comments',
            'comments'   => $comments,
        ]);
    }

    public function moderateComment(int $id)
    {
        $status = (string) $this->request->getPost('status');
        if ($status === 'delete') {
            (new CommentModel())->delete($id);
            return redirect()->to('/admin/comments')->with('success', 'Komentar dihapus.');
        }
        if (in_array($status, ['approved', 'rejected', 'pending'], true)) {
            (new CommentModel())->update($id, ['status' => $status]);
        }
        return redirect()->to('/admin/comments')->with('success', 'Status komentar diperbarui.');
    }

    // ==================== MESSAGES & ALUMNI ====================
    public function messages()
    {
        return view('admin/messages', [
            'title'       => 'Pesan Masuk & Data Alumni',
            'activeMenu'  => 'messages',
            'messages'    => (new MessageModel())->orderBy('created_at', 'DESC')->findAll(),
            'alumni'      => (new AlumniModel())->orderBy('created_at', 'DESC')->findAll(),
            'subscribers' => (new SubscriberModel())->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    public function markMessageRead(int $id)
    {
        (new MessageModel())->update($id, ['is_read' => 1]);
        return redirect()->to('/admin/messages')->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function deleteMessage(int $id)
    {
        (new MessageModel())->delete($id);
        return redirect()->to('/admin/messages')->with('success', 'Pesan berhasil dihapus.');
    }

    // ==================== PROFILE & PASSWORD ====================
    public function profile()
    {
        $user = (new UserModel())->find(session()->get('user_id'));
        return view('admin/profile', [
            'title'      => 'Profil Saya',
            'activeMenu' => 'profile',
            'user'       => $user,
        ]);
    }

    public function updateProfile()
    {
        $userId = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        $rules = [
            'full_name' => 'required|min_length[3]|max_length[120]',
            'email'     => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'full_name' => strip_tags(trim((string) $this->request->getPost('full_name'))),
            'email'     => trim((string) $this->request->getPost('email')),
        ];

        $newPwd = (string) $this->request->getPost('new_password');
        if ($newPwd !== '') {
            $currentPwd = (string) $this->request->getPost('current_password');
            if (! password_verify($currentPwd, $user['password_hash'])) {
                return redirect()->back()->with('error', 'Kata sandi saat ini tidak sesuai.');
            }
            if (strlen($newPwd) < 8) {
                return redirect()->back()->with('error', 'Kata sandi baru minimal 8 karakter.');
            }
            $data['password_hash'] = password_hash($newPwd, PASSWORD_BCRYPT);
        }

        $userModel->update($userId, $data);
        session()->set('full_name', $data['full_name']);
        session()->set('email', $data['email']);
        AuditLogger::log('PROFILE_UPDATE', 'Memperbarui profil akun sendiri.');

        return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
