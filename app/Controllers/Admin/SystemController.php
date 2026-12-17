<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\HtmlSanitizer;
use App\Libraries\SchoolData;
use App\Models\AuditLogModel;
use App\Models\LinkModel;
use App\Models\SettingModel;
use App\Models\SliderModel;
use App\Models\UserModel;

/**
 * Controller khusus Administrator (dilindungi filter role:admin)
 */
class SystemController extends BaseController
{
    // ==================== USER MANAGEMENT ====================
    public function users()
    {
        return view('admin/users', [
            'title'      => 'Manajemen Pengguna (Admin)',
            'activeMenu' => 'users',
            'users'      => (new UserModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function storeUser()
    {
        $rules = [
            'username'  => 'required|alpha_dash|min_length[3]|max_length[60]|is_unique[users.username]',
            'email'     => 'required|valid_email|max_length[120]|is_unique[users.email]',
            'full_name' => 'required|min_length[3]|max_length[120]',
            'password'  => 'required|min_length[8]|max_length[128]',
            'role'      => 'required|in_list[admin,editor]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = strtolower(trim((string) $this->request->getPost('username')));
        (new UserModel())->insert([
            'username'      => $username,
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'full_name'     => strip_tags(trim((string) $this->request->getPost('full_name'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'          => $this->request->getPost('role'),
            'is_active'     => 1,
        ]);

        AuditLogger::log('USER_CREATE', 'Admin membuat pengguna baru: ' . $username . ' (' . $this->request->getPost('role') . ')');
        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function toggleUser(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }
        $model = new UserModel();
        $user  = $model->find($id);
        if ($user) {
            $next = (int) $user['is_active'] === 1 ? 0 : 1;
            $model->update($id, ['is_active' => $next]);
            AuditLogger::log('USER_TOGGLE', 'Mengubah status aktif user ' . $user['username'] . ' menjadi ' . $next);
        }
        return redirect()->to('/admin/users')->with('success', 'Status pengguna berhasil diperbarui.');
    }

    public function deleteUser(int $id)
    {
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }
        $model = new UserModel();
        $user  = $model->find($id);
        if ($user) {
            $model->delete($id);
            AuditLogger::log('USER_DELETE', 'Admin menghapus pengguna: ' . $user['username']);
        }
        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }

    // ==================== SCHOOL SETTINGS ====================
    public function settings()
    {
        $shared = SchoolData::getSharedData();
        return view('admin/settings', [
            'title'      => 'Pengaturan Website & Sekolah',
            'activeMenu' => 'settings',
            'settings'   => $shared['settings'],
        ]);
    }

    public function saveSettings()
    {
        $rules = [];
        $logoFile = $this->request->getFile('school_logo');
        if ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
            $rules['school_logo'] = 'is_image[school_logo]|mime_in[school_logo,image/jpg,image/jpeg,image/png,image/webp]|max_size[school_logo,2048]';
        }
        $principalPhotoFile = $this->request->getFile('principal_photo');
        if ($principalPhotoFile && $principalPhotoFile->isValid() && ! $principalPhotoFile->hasMoved()) {
            $rules['principal_photo'] = 'is_image[principal_photo]|mime_in[principal_photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[principal_photo,2048]';
        }
        if (! empty($rules) && ! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $settingModel = new SettingModel();
        $textKeys = [
            'school_name', 'school_tagline', 'school_npsn', 'school_accreditation',
            'school_address', 'school_phone', 'school_email',
            'principal_name', 'principal_title', 'principal_excerpt',
            'social_facebook', 'social_instagram', 'social_youtube', 'footer_copyright',
        ];

        foreach ($textKeys as $k) {
            $val = $this->request->getPost($k);
            if ($val !== null) {
                $settingModel->upsertSetting($k, strip_tags(trim((string) $val)));
            }
        }

        if ($this->request->getPost('home_posts_per_page') !== null) {
            $perPage = max(1, min(30, (int) $this->request->getPost('home_posts_per_page')));
            $settingModel->upsertSetting('home_posts_per_page', (string) $perPage, 'general');
        }

        if ($this->request->getPost('principal_welcome') !== null) {
            $settingModel->upsertSetting('principal_welcome', HtmlSanitizer::clean((string) $this->request->getPost('principal_welcome')), 'principal');
        }

        $brandDir = FCPATH . 'uploads/branding';
        if ($this->request->getPost('reset_school_logo') === '1') {
            $settingModel->upsertSetting('school_logo', 'assets/img/logo-sman9.svg', 'general');
            AuditLogger::log('LOGO_RESET', 'Administrator mengembalikan logo sekolah ke bawaan.');
        } elseif ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
            if (! is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }
            $newName = $logoFile->getRandomName();
            $logoFile->move($brandDir, $newName);
            $settingModel->upsertSetting('school_logo', 'uploads/branding/' . $newName, 'general');
            AuditLogger::log('LOGO_UPDATE', 'Administrator mengganti logo sekolah.');
        }

        if ($this->request->getPost('reset_principal_photo') === '1') {
            $settingModel->upsertSetting('principal_photo', 'assets/img/kepala-sekolah.svg', 'principal');
            AuditLogger::log('PRINCIPAL_PHOTO_RESET', 'Administrator mengembalikan foto kepala sekolah ke bawaan.');
        } elseif ($principalPhotoFile && $principalPhotoFile->isValid() && ! $principalPhotoFile->hasMoved()) {
            if (! is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }
            $newName = $principalPhotoFile->getRandomName();
            $principalPhotoFile->move($brandDir, $newName);
            $settingModel->upsertSetting('principal_photo', 'uploads/branding/' . $newName, 'principal');
            AuditLogger::log('PRINCIPAL_PHOTO_UPDATE', 'Administrator mengganti foto kepala sekolah.');
        }

        AuditLogger::log('SETTINGS_UPDATE', 'Administrator memperbarui pengaturan website sekolah.');
        return redirect()->to('/admin/settings')->with('success', 'Pengaturan website berhasil disimpan.');
    }

    // ==================== SLIDERS ====================
    public function sliders()
    {
        return view('admin/sliders', [
            'title'      => 'Kelola Slider Beranda',
            'activeMenu' => 'sliders',
            'sliders'    => (new SliderModel())->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function storeSlider()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[180]',
            'image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $file = $this->request->getFile('image');
        $dir  = FCPATH . 'uploads/sliders';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        (new SliderModel())->insert([
            'title'      => strip_tags(trim((string) $this->request->getPost('title'))),
            'caption'    => strip_tags(trim((string) $this->request->getPost('caption'))),
            'image'      => 'uploads/sliders/' . $newName,
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => 1,
            'show_text'  => $this->request->getPost('show_text') === '1' ? 1 : 0,
        ]);

        AuditLogger::log('SLIDER_CREATE', 'Menambahkan slider baru.');
        return redirect()->to('/admin/sliders')->with('success', 'Slider berhasil ditambahkan.');
    }

    public function updateSlider(int $id)
    {
        $model  = new SliderModel();
        $slider = $model->find($id);
        if (! $slider) {
            return redirect()->to('/admin/sliders')->with('error', 'Slider tidak ditemukan.');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[180]',
        ];
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $rules['image'] = 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $imgPath = $slider['image'];
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads/sliders';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $newName = $file->getRandomName();
            $file->move($dir, $newName);
            $imgPath = 'uploads/sliders/' . $newName;
        }

        $title = strip_tags(trim((string) $this->request->getPost('title')));
        $model->update($id, [
            'title'      => $title,
            'caption'    => strip_tags(trim((string) $this->request->getPost('caption'))),
            'image'      => $imgPath,
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') === '0' ? 0 : 1,
            'show_text'  => $this->request->getPost('show_text') === '1' ? 1 : 0,
        ]);

        AuditLogger::log('SLIDER_UPDATE', 'Mengubah slider #' . $id . ': ' . $title);
        return redirect()->to('/admin/sliders')->with('success', 'Slider berhasil diperbarui.');
    }

    public function toggleSliderText(int $id)
    {
        $model  = new SliderModel();
        $slider = $model->find($id);
        if (! $slider) {
            return redirect()->to('/admin/sliders')->with('error', 'Slider tidak ditemukan.');
        }

        $next = ((int) ($slider['show_text'] ?? 1) === 1) ? 0 : 1;
        $model->update($id, ['show_text' => $next]);
        AuditLogger::log('SLIDER_TOGGLE_TEXT', 'Mengubah tampil teks slider #' . $id . ' menjadi ' . $next);

        return redirect()->to('/admin/sliders')->with('success', $next ? 'Judul & keterangan slider ditampilkan di halaman publik.' : 'Judul & keterangan slider disembunyikan di halaman publik.');
    }

    public function deleteSlider(int $id)
    {
        (new SliderModel())->delete($id);
        return redirect()->to('/admin/sliders')->with('success', 'Slider berhasil dihapus.');
    }

    // ==================== LINKS ====================
    public function links()
    {
        return view('admin/links', [
            'title'      => 'Kelola Tautan & Portal',
            'activeMenu' => 'links',
            'links'      => (new LinkModel())->orderBy('group_name', 'ASC')->orderBy('sort_order', 'ASC')->findAll(),
        ]);
    }

    public function storeLink()
    {
        $rules = [
            'title'      => 'required|min_length[2]|max_length[160]',
            'url'        => 'required|valid_url_strict|max_length[255]',
            'group_name' => 'required|in_list[tautan,portal_siswa,portal_guru]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }
        (new LinkModel())->insert([
            'title'      => strip_tags(trim((string) $this->request->getPost('title'))),
            'url'        => trim((string) $this->request->getPost('url')),
            'group_name' => $this->request->getPost('group_name'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => 1,
        ]);
        AuditLogger::log('LINK_CREATE', 'Menambahkan tautan: ' . strip_tags(trim((string) $this->request->getPost('title'))));
        return redirect()->to('/admin/links')->with('success', 'Tautan berhasil ditambahkan.');
    }

    public function updateLink(int $id)
    {
        $linkModel = new LinkModel();
        $link = $linkModel->find($id);
        if (! $link) {
            return redirect()->to('/admin/links')->with('error', 'Tautan tidak ditemukan.');
        }

        $rules = [
            'title'      => 'required|min_length[2]|max_length[160]',
            'url'        => 'required|valid_url_strict|max_length[255]',
            'group_name' => 'required|in_list[tautan,portal_siswa,portal_guru]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $title = strip_tags(trim((string) $this->request->getPost('title')));
        $linkModel->update($id, [
            'title'      => $title,
            'url'        => trim((string) $this->request->getPost('url')),
            'group_name' => $this->request->getPost('group_name'),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') === '0' ? 0 : 1,
        ]);

        AuditLogger::log('LINK_UPDATE', 'Mengubah tautan ID #' . $id . ': ' . $title);
        return redirect()->to('/admin/links')->with('success', 'Tautan berhasil diperbarui.');
    }

    public function deleteLink(int $id)
    {
        (new LinkModel())->delete($id);
        return redirect()->to('/admin/links')->with('success', 'Tautan berhasil dihapus.');
    }

    // ==================== AUDIT LOGS ====================
    public function auditLogs()
    {
        return view('admin/audit_logs', [
            'title'      => 'Log Audit Keamanan',
            'activeMenu' => 'audit',
            'logs'       => (new AuditLogModel())->orderBy('id', 'DESC')->findAll(100),
        ]);
    }
}
