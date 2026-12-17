<?php

namespace App\Controllers;

use App\Libraries\AuditLogger;
use App\Libraries\HtmlSanitizer;
use App\Libraries\SchoolData;
use App\Models\SettingModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Setup Wizard CMS Sekolahmu
 * PERINGATAN: Hapus file ini (app/Controllers/InstallWizardController.php) dan folder app/Views/install/
 * segera setelah instalasi awal selesai karena wizard ini dapat mereset seluruh data website!
 */
class InstallWizardController extends BaseController
{
    private function checkLocked(): void
    {
        if (is_file(WRITEPATH . 'install.lock')) {
            throw PageNotFoundException::forPageNotFound('Setup Wizard telah dinonaktifkan/dihapus demi keamanan.');
        }
    }

    public function index()
    {
        $this->checkLocked();
        $shared = SchoolData::getSharedData();

        return view('install/wizard', [
            'title'    => 'Setup Wizard - CMS Sekolahmu',
            'settings' => $shared['settings'],
        ]);
    }

    public function run()
    {
        $this->checkLocked();

        $rules = [
            'school_name'      => 'required|min_length[3]|max_length[160]',
            'school_tagline'   => 'required|min_length[3]|max_length[200]',
            'school_address'   => 'required|min_length[5]|max_length[300]',
            'school_phone'     => 'required|max_length[40]',
            'school_email'     => 'required|valid_email|max_length[120]',
            'principal_name'   => 'required|min_length[3]|max_length[150]',
            'principal_welcome'=> 'required|min_length[10]',
            'school_vision'    => 'required|min_length[10]',
            'school_mission'   => 'required|min_length[10]',
            'confirm_reset'    => 'required|in_list[1]',
        ];

        $logoFile = $this->request->getFile('school_logo');
        if ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
            $rules['school_logo'] = 'is_image[school_logo]|mime_in[school_logo,image/jpg,image/jpeg,image/png,image/webp]|max_size[school_logo,2048]';
        }

        $principalPhotoFile = $this->request->getFile('principal_photo');
        if ($principalPhotoFile && $principalPhotoFile->isValid() && ! $principalPhotoFile->hasMoved()) {
            $rules['principal_photo'] = 'is_image[principal_photo]|mime_in[principal_photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[principal_photo,2048]';
        }

        $newAdminPwd = (string) $this->request->getPost('admin_password');
        if ($newAdminPwd !== '') {
            $rules['admin_password'] = 'min_length[8]|max_length[128]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db = db_connect();
        $now = date('Y-m-d H:i:s');
        $settingModel = new SettingModel();
        $brandDir = FCPATH . 'uploads/branding';

        // Handle Logo Upload
        $logoPath = 'assets/img/logo-sman9.svg';
        if ($logoFile && $logoFile->isValid() && ! $logoFile->hasMoved()) {
            if (! is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }
            $newName = $logoFile->getRandomName();
            $logoFile->move($brandDir, $newName);
            $logoPath = 'uploads/branding/' . $newName;
        }

        // Handle Principal Photo Upload
        $principalPhotoPath = 'assets/img/kepala-sekolah.svg';
        if ($principalPhotoFile && $principalPhotoFile->isValid() && ! $principalPhotoFile->hasMoved()) {
            if (! is_dir($brandDir)) {
                mkdir($brandDir, 0755, true);
            }
            $newName = $principalPhotoFile->getRandomName();
            $principalPhotoFile->move($brandDir, $newName);
            $principalPhotoPath = 'uploads/branding/' . $newName;
        }

        $schoolName    = strip_tags(trim((string) $this->request->getPost('school_name')));
        $schoolTagline = strip_tags(trim((string) $this->request->getPost('school_tagline')));
        $schoolNpsn    = strip_tags(trim((string) $this->request->getPost('school_npsn')));
        $schoolAccred  = strip_tags(trim((string) $this->request->getPost('school_accreditation'))) ?: 'A';
        $schoolAddress = strip_tags(trim((string) $this->request->getPost('school_address')));
        $schoolPhone   = strip_tags(trim((string) $this->request->getPost('school_phone')));
        $schoolEmail   = trim((string) $this->request->getPost('school_email'));
        $principalName = strip_tags(trim((string) $this->request->getPost('principal_name')));
        $principalRole = strip_tags(trim((string) $this->request->getPost('principal_title'))) ?: 'Kepala Sekolah';

        $welcomeRaw    = (string) $this->request->getPost('principal_welcome');
        $welcomeHtml   = HtmlSanitizer::clean(str_contains($welcomeRaw, '<p') ? $welcomeRaw : ('<p>' . nl2br(esc($welcomeRaw)) . '</p>'));
        $welcomeExcerpt = strip_tags(trim((string) $this->request->getPost('principal_excerpt')));
        if ($welcomeExcerpt === '') {
            $welcomeExcerpt = mb_strimwidth(strip_tags($welcomeHtml), 0, 220, '...');
        }

        $copyright = strip_tags(trim((string) $this->request->getPost('footer_copyright')));
        if ($copyright === '') {
            $copyright = 'Copyright © ' . date('Y') . ' ' . strtoupper($schoolName) . '. All rights reserved.';
        }

        // 1. RESET ALL CONTENT TABLES (artikel, berita, komentar, galeri, video, sosmed, slider, kutipan, link, pesan, alumni, subscriber, GTK)
        $db->query('SET FOREIGN_KEY_CHECKS = 0');
        $resetTables = [
            'comments', 'posts', 'photos', 'photo_albums', 'videos',
            'social_posts', 'sliders', 'quotes', 'links', 'messages',
            'subscribers', 'alumni', 'gtk_directory',
        ];
        foreach ($resetTables as $tbl) {
            if ($db->tableExists($tbl)) {
                $db->table($tbl)->truncate();
            }
        }
        $db->query('SET FOREIGN_KEY_CHECKS = 1');

        // 2. SAVE SCHOOL SETTINGS
        $newSettings = [
            'school_name'          => [$schoolName, 'general'],
            'school_tagline'       => [$schoolTagline, 'general'],
            'school_npsn'          => [$schoolNpsn, 'general'],
            'school_accreditation' => [$schoolAccred, 'general'],
            'school_logo'          => [$logoPath, 'general'],
            'school_address'       => [$schoolAddress, 'contact'],
            'school_phone'         => [$schoolPhone, 'contact'],
            'school_email'         => [$schoolEmail, 'contact'],
            'principal_name'       => [$principalName, 'principal'],
            'principal_title'      => [$principalRole, 'principal'],
            'principal_photo'      => [$principalPhotoPath, 'principal'],
            'principal_excerpt'    => [$welcomeExcerpt, 'principal'],
            'principal_welcome'    => [$welcomeHtml, 'principal'],
            'social_facebook'      => [trim((string) $this->request->getPost('social_facebook')), 'social'],
            'social_instagram'     => [trim((string) $this->request->getPost('social_instagram')), 'social'],
            'social_youtube'       => [trim((string) $this->request->getPost('social_youtube')), 'social'],
            'footer_copyright'     => [$copyright, 'general'],
        ];
        foreach ($newSettings as $k => [$v, $grp]) {
            $settingModel->upsertSetting($k, $v, $grp);
        }

        // 3. OPTIONAL: UPDATE ADMIN PASSWORD / EMAIL
        $userModel = new UserModel();
        $adminUser = $userModel->where('role', 'admin')->orderBy('id', 'ASC')->first();
        $adminId   = $adminUser ? (int) $adminUser['id'] : 1;
        if ($adminUser) {
            $adminUpdate = [];
            $adminEmail = trim((string) $this->request->getPost('admin_email'));
            if ($adminEmail !== '' && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                $adminUpdate['email'] = $adminEmail;
            }
            if ($newAdminPwd !== '') {
                $adminUpdate['password_hash'] = password_hash($newAdminPwd, PASSWORD_BCRYPT);
            }
            if (! empty($adminUpdate)) {
                $userModel->update($adminId, $adminUpdate);
            }
        }

        // 4. CREATE CLEAN CORE STATIC PAGES (Profil, Visi & Misi, Direktori Prestasi)
        $profileText = trim((string) $this->request->getPost('school_profile'));
        $profileHtml = $profileText !== ''
            ? '<p>' . nl2br(esc($profileText)) . '</p>'
            : '<p>Selamat datang di website resmi <strong>' . esc($schoolName) . '</strong>.</p>';
        $profileHtml .= '<ul>'
            . '<li><strong>Nama Sekolah:</strong> ' . esc($schoolName) . '</li>'
            . ($schoolNpsn !== '' ? '<li><strong>NPSN:</strong> ' . esc($schoolNpsn) . '</li>' : '')
            . '<li><strong>Akreditasi:</strong> ' . esc($schoolAccred) . '</li>'
            . '<li><strong>Alamat:</strong> ' . esc($schoolAddress) . '</li>'
            . '<li><strong>Email:</strong> ' . esc($schoolEmail) . '</li>'
            . '</ul>';

        $visionText = strip_tags(trim((string) $this->request->getPost('school_vision')));
        $missionLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $this->request->getPost('school_mission')) ?: [])));
        $missionHtml = '<ol>';
        foreach ($missionLines as $line) {
            $cleanLine = preg_replace('/^\d+[\.\)]\s*/', '', strip_tags($line));
            $missionHtml .= '<li>' . esc($cleanLine) . '</li>';
        }
        $missionHtml .= '</ol>';
        $visionMissionHtml = '<h3>Visi</h3><blockquote><p><em>"' . esc($visionText) . '"</em></p></blockquote><h3>Misi</h3>' . $missionHtml;

        $corePages = [
            [
                'title'        => 'Profil ' . $schoolName,
                'slug'         => 'profil',
                'excerpt'      => 'Profil resmi ' . $schoolName . '.',
                'content'      => $profileHtml,
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Profil,Sekolah',
                'thumbnail'    => 'assets/img/slider-2.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 0,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Visi dan Misi',
                'slug'         => 'visi-dan-misi',
                'excerpt'      => 'Visi dan Misi ' . $schoolName . '.',
                'content'      => $visionMissionHtml,
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Visi,Misi',
                'thumbnail'    => 'assets/img/slider-2.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 0,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Prestasi Guru ' . $schoolName,
                'slug'         => 'prestasi-guru',
                'excerpt'      => 'Direktori prestasi guru ' . $schoolName . '.',
                'content'      => '<p>Daftar prestasi guru dapat dikelola melalui Dashboard Administrator.</p>',
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Prestasi,Guru',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 0,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Prestasi Tenaga Kependidikan ' . $schoolName,
                'slug'         => 'prestasi-tenaga-kependidikan',
                'excerpt'      => 'Direktori prestasi tenaga kependidikan ' . $schoolName . '.',
                'content'      => '<p>Daftar prestasi tenaga kependidikan dapat dikelola melalui Dashboard Administrator.</p>',
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Prestasi,Tendik',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 0,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Prestasi Murid ' . $schoolName,
                'slug'         => 'prestasi-murid',
                'excerpt'      => 'Direktori prestasi murid ' . $schoolName . '.',
                'content'      => '<p>Daftar prestasi murid dapat dikelola melalui Dashboard Administrator.</p>',
                'post_type'    => 'page',
                'category_id'  => null,
                'tags'         => 'Prestasi,Murid',
                'thumbnail'    => 'assets/img/news-default.svg',
                'author_id'    => $adminId,
                'status'       => 'published',
                'views'        => 0,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];
        $db->table('posts')->insertBatch($corePages);

        // 5. INITIAL SLIDER & QUOTE
        $db->table('sliders')->insert([
            'title'      => 'Selamat Datang di ' . $schoolName,
            'caption'    => $schoolTagline,
            'image'      => 'assets/img/slider-2.svg',
            'link_url'   => '/read/profil',
            'sort_order' => 1,
            'is_active'  => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $db->table('quotes')->insert([
            'quote_text'  => $schoolTagline,
            'author_name' => $schoolName,
            'is_active'   => 1,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        AuditLogger::log('WIZARD_RESET_COMPLETE', 'Setup Wizard CMS Sekolahmu selesai dijalankan untuk ' . $schoolName . '. Semua data konten lama telah direset.');

        return redirect()->to('/install/complete')->with('wizard_done', $schoolName);
    }

    public function complete()
    {
        $this->checkLocked();
        return view('install/complete', [
            'title'      => 'Setup Selesai — Hapus Wizard! | CMS Sekolahmu',
            'schoolName' => session()->getFlashdata('wizard_done') ?: (SchoolData::getSharedData()['settings']['school_name'] ?? 'Sekolah Anda'),
        ]);
    }

    /**
     * Menghapus file wizard & mengunci akses /install secara permanen demi keamanan
     */
    public function selfDestruct()
    {
        $this->checkLocked();

        // Create permanent lock file first
        file_put_contents(WRITEPATH . 'install.lock', 'Wizard removed at ' . date('Y-m-d H:i:s') . "\n");

        // Remove install views & controller files
        $viewFiles = [
            APPPATH . 'Views/install/wizard.php',
            APPPATH . 'Views/install/complete.php',
        ];
        foreach ($viewFiles as $vf) {
            if (is_file($vf)) {
                @unlink($vf);
            }
        }
        if (is_dir(APPPATH . 'Views/install')) {
            @rmdir(APPPATH . 'Views/install');
        }

        $controllerFile = APPPATH . 'Controllers/InstallWizardController.php';
        if (is_file($controllerFile)) {
            @unlink($controllerFile);
        }

        AuditLogger::log('WIZARD_REMOVED', 'File Setup Wizard telah dihapus dan dikunci permanen.');

        return redirect()->to('/')->with('success', 'Setup Wizard telah dihapus demi keamanan.');
    }
}
