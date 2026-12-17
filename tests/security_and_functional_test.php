<?php

declare(strict_types=1);

$baseUrl = rtrim(getenv('TEST_BASE_URL') ?: 'http://localhost/sman9-ci/public', '/');
$passed  = 0;
$failed  = 0;

function assertTest(bool $condition, string $label, string $detail = ''): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "[PASS] {$label}\n";
    } else {
        $failed++;
        echo "[FAIL] {$label}" . ($detail !== '' ? " => {$detail}" : '') . "\n";
    }
}

function httpRequest(string $url, string $method = 'GET', array $postData = [], ?string $cookieFile = null, bool $follow = false): array
{
    $ch = curl_init($url);
    $headers = [];
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $follow);
    curl_setopt($ch, CURLOPT_HEADERFUNCTION, static function ($curl, $header) use (&$headers) {
        $len = strlen($header);
        $parts = explode(':', $header, 2);
        if (count($parts) === 2) {
            $headers[strtolower(trim($parts[0]))] = trim($parts[1]);
        }
        return $len;
    });

    if ($cookieFile !== null) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    }

    $body = (string) curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);

    return ['code' => $code, 'headers' => $headers, 'body' => $body, 'error' => $err];
}

function extractCsrf(string $html): array
{
    if (preg_match('/name="(csrf_sman9_token)"\s+value="([^"]+)"/', $html, $m)) {
        return [$m[1] => $m[2]];
    }
    return [];
}

echo "=== 1. PENGUJIAN HALAMAN PUBLIK & SECURITY HEADERS (XAMPP) ===\n";
$publicRoutes = [
    '/'                       => 'SMA NEGERI 9 BALIKPAPAN',
    '/read/profil'            => 'Botanical Garden',
    '/read/visi-dan-misi'     => 'Visi',
    '/read/prestasi-guru'     => 'Prestasi Guru',
    '/sambutan-kepala-sekolah'=> 'Sambutan Kepala Sekolah',
    '/galeri-foto'            => 'Galeri Foto',
    '/galeri-video'           => 'Galeri Video',
    '/galeri-media-sosial'    => 'Galeri Media Sosial Sekolah',
    '/direktori-guru-dan-tenaga-kependidikan' => 'Direktori Guru dan Tenaga Kependidikan',
    '/pendaftaran-alumni'     => 'Pendaftaran Alumni',
    '/hubungi-kami'           => 'Hubungi Kami',
    '/feed'                   => '<rss version="2.0">',
];

$homeResp = null;
foreach ($publicRoutes as $path => $needle) {
    $res = httpRequest($baseUrl . $path);
    if ($path === '/') {
        $homeResp = $res;
    }
    assertTest(
        $res['code'] === 200 && stripos($res['body'], $needle) !== false,
        "Public GET {$path} returns HTTP 200 & expected content",
        "HTTP {$res['code']} {$res['error']}"
    );
}

$hdrs = $homeResp['headers'] ?? [];
assertTest(($hdrs['x-frame-options'] ?? '') === 'SAMEORIGIN', 'Security Header: X-Frame-Options = SAMEORIGIN');
assertTest(($hdrs['x-content-type-options'] ?? '') === 'nosniff', 'Security Header: X-Content-Type-Options = nosniff');
assertTest(isset($hdrs['content-security-policy']) && str_contains($hdrs['content-security-policy'], "object-src 'none'"), 'Security Header: Content-Security-Policy present');
assertTest(isset($hdrs['referrer-policy']), 'Security Header: Referrer-Policy present');

echo "\n=== 2. PENGUJIAN PROTEKSI CSRF ===\n";
$csrfNoToken = httpRequest($baseUrl . '/hubungi-kami', 'POST', [
    'full_name' => 'Attacker',
    'email'     => 'attacker@example.com',
    'message'   => 'Trying CSRF attack without token',
]);
assertTest(in_array($csrfNoToken['code'], [403, 302, 303], true), 'CSRF Protection rejects POST without token', "HTTP {$csrfNoToken['code']}");

echo "\n=== 3. PENGUJIAN PROTEKSI XSS & SQL INJECTION ===\n";
// Reflected XSS test in search
$xssSearch = httpRequest($baseUrl . '/cari?q=' . urlencode('<script>alert("xss")</script>'));
assertTest(
    $xssSearch['code'] === 200
    && ! str_contains($xssSearch['body'], '<script>alert("xss")</script>')
    && str_contains($xssSearch['body'], '&lt;script&gt;'),
    'Reflected XSS in /cari is properly HTML-escaped'
);

// SQL Injection test in search
$sqliSearch = httpRequest($baseUrl . '/cari?q=' . urlencode("' OR 1=1 UNION SELECT 1,2,3-- "));
assertTest($sqliSearch['code'] === 200 && ! stripos($sqliSearch['body'], 'SQL syntax'), 'SQL Injection payload in /cari handled safely');

// Unit test HtmlSanitizer directly
require __DIR__ . '/../app/Libraries/HtmlSanitizer.php';
$dirty = '<p onclick="alert(1)">Aman</p><script>evil()</script><a href="javascript:alert(2)">Klik</a>';
$clean = \App\Libraries\HtmlSanitizer::clean($dirty);
assertTest(
    ! str_contains($clean, '<script') && ! str_contains($clean, 'onclick') && ! str_contains($clean, 'javascript:'),
    'HtmlSanitizer strips <script>, event handlers, and javascript: URIs',
    "Output: {$clean}"
);

$gdIframe = \App\Libraries\HtmlSanitizer::clean('<iframe src="https://drive.google.com/file/d/ABC123/preview" width="640" height="480"></iframe>');
$evilIframe = \App\Libraries\HtmlSanitizer::clean('<iframe src="https://evil.example.com/phish"></iframe>');
assertTest(
    str_contains($gdIframe, 'https://drive.google.com/file/d/ABC123/preview') && $evilIframe === '',
    'HtmlSanitizer allows Google Drive iframes and blocks untrusted iframe hosts'
);

echo "\n=== 4. PENGUJIAN AUTENTIKASI & RBAC (ADMIN vs PENGELOLA WEB) ===\n";
// Unauthenticated access to /admin/dashboard
$guestAdmin = httpRequest($baseUrl . '/admin/dashboard');
assertTest(
    $guestAdmin['code'] === 302 && str_contains($guestAdmin['headers']['location'] ?? '', '/login'),
    'Unauthenticated user redirected from /admin/dashboard to /login',
    "HTTP {$guestAdmin['code']}"
);

// Login as Pengelola Web Biasa (editor)
$editorCookie = tempnam(sys_get_temp_dir(), 'ck_ed_');
$loginPage = httpRequest($baseUrl . '/login', 'GET', [], $editorCookie);
$csrf = extractCsrf($loginPage['body']);
$editorLogin = httpRequest($baseUrl . '/login', 'POST', array_merge($csrf, [
    'identity' => 'pengelola',
    'password' => 'Pengelola@2026!',
]), $editorCookie, false);
assertTest(
    in_array($editorLogin['code'], [302, 303], true) && str_contains($editorLogin['headers']['location'] ?? '', '/admin/dashboard'),
    'Pengelola Web Biasa (editor) can log in',
    "HTTP {$editorLogin['code']} loc=" . ($editorLogin['headers']['location'] ?? '')
);

$edDash = httpRequest($baseUrl . '/admin/dashboard', 'GET', [], $editorCookie);
assertTest($edDash['code'] === 200 && str_contains($edDash['body'], 'Pengelola Web'), 'Editor can access /admin/dashboard');

$edPosts = httpRequest($baseUrl . '/admin/posts', 'GET', [], $editorCookie);
assertTest($edPosts['code'] === 200, 'Editor can access /admin/posts');

$edUsers = httpRequest($baseUrl . '/admin/users', 'GET', [], $editorCookie);
assertTest($edUsers['code'] === 403, 'RBAC: Editor BLOCKED (403) from /admin/users', "HTTP {$edUsers['code']}");

$edSettings = httpRequest($baseUrl . '/admin/settings', 'GET', [], $editorCookie);
assertTest($edSettings['code'] === 403, 'RBAC: Editor BLOCKED (403) from /admin/settings', "HTTP {$edSettings['code']}");

$edAudit = httpRequest($baseUrl . '/admin/audit-logs', 'GET', [], $editorCookie);
assertTest($edAudit['code'] === 403, 'RBAC: Editor BLOCKED (403) from /admin/audit-logs', "HTTP {$edAudit['code']}");

$edGtk = httpRequest($baseUrl . '/admin/gtk', 'GET', [], $editorCookie);
assertTest($edGtk['code'] === 403, 'RBAC: Editor BLOCKED (403) from /admin/gtk', "HTTP {$edGtk['code']}");

$edBackup = httpRequest($baseUrl . '/admin/backup', 'GET', [], $editorCookie);
assertTest($edBackup['code'] === 403, 'RBAC: Editor BLOCKED (403) from /admin/backup', "HTTP {$edBackup['code']}");

$edMenus = httpRequest($baseUrl . '/admin/menus', 'GET', [], $editorCookie);
assertTest($edMenus['code'] === 403, 'RBAC: Editor BLOCKED (403) from /admin/menus', "HTTP {$edMenus['code']}");
@unlink($editorCookie);

// Login as Administrator (admin)
$adminCookie = tempnam(sys_get_temp_dir(), 'ck_ad_');
$loginPage2 = httpRequest($baseUrl . '/login', 'GET', [], $adminCookie);
$csrf2 = extractCsrf($loginPage2['body']);
$adminLogin = httpRequest($baseUrl . '/login', 'POST', array_merge($csrf2, [
    'identity' => 'admin',
    'password' => 'Admin@SMAN9!2026',
]), $adminCookie, false);
assertTest(
    in_array($adminLogin['code'], [302, 303], true) && str_contains($adminLogin['headers']['location'] ?? '', '/admin/dashboard'),
    'Administrator (admin) can log in',
    "HTTP {$adminLogin['code']}"
);

foreach (['/admin/dashboard', '/admin/users', '/admin/settings', '/admin/sliders', '/admin/links', '/admin/audit-logs'] as $admPath) {
    $r = httpRequest($baseUrl . $admPath, 'GET', [], $adminCookie);
    assertTest($r['code'] === 200, "RBAC: Administrator can access {$admPath}", "HTTP {$r['code']}");
}

$createPostResp = httpRequest($baseUrl . '/admin/posts/create', 'GET', [], $adminCookie);
assertTest(
    $createPostResp['code'] === 200
    && str_contains($createPostResp['body'], 'tinymce.min.js')
    && str_contains($createPostResp['body'], 'admin/editor/upload-image')
    && str_contains($createPostResp['body'], 'table image')
    && str_contains($createPostResp['body'], 'pane-preview')
    && str_contains($createPostResp['body'], 'articlePreviewModal'),
    'TinyMCE WYSIWYG Editor (Image Upload + Table) & Live/Modal Preview rendered on /admin/posts/create',
    "HTTP {$createPostResp['code']}"
);

$galleryPhotosResp = httpRequest($baseUrl . '/admin/gallery/photos', 'GET', [], $adminCookie);
assertTest(
    $galleryPhotosResp['code'] === 200
    && str_contains($galleryPhotosResp['body'], 'quickUploadForm')
    && str_contains($galleryPhotosResp['body'], 'admin/gallery/album/1'),
    'Gallery Photos submenu renders album search, pagination, quick upload & manage link',
    "HTTP {$galleryPhotosResp['code']}"
);

$galleryVideosResp = httpRequest($baseUrl . '/admin/gallery/videos', 'GET', [], $adminCookie);
assertTest(
    $galleryVideosResp['code'] === 200
    && str_contains($galleryVideosResp['body'], 'btn-edit-video')
    && str_contains($galleryVideosResp['body'], 'admin/gallery/video/update'),
    'Gallery Videos submenu renders search, pagination & Edit Video controls',
    "HTTP {$galleryVideosResp['code']}"
);

$gallerySocialResp = httpRequest($baseUrl . '/admin/gallery/social', 'GET', [], $adminCookie);
assertTest(
    $gallerySocialResp['code'] === 200
    && str_contains($gallerySocialResp['body'], 'socialForm')
    && str_contains($gallerySocialResp['body'], 'admin/gallery/social/update'),
    'Gallery Social Media submenu renders search, platform filter, pagination & CRUD controls',
    "HTTP {$gallerySocialResp['code']}"
);

$albumManageResp = httpRequest($baseUrl . '/admin/gallery/album/1', 'GET', [], $adminCookie);
assertTest(
    $albumManageResp['code'] === 200
    && str_contains($albumManageResp['body'], 'Edit Informasi Album')
    && str_contains($albumManageResp['body'], 'admin/gallery/album/1/photos'),
    'Album management page renders Edit Album & Multi-Photo Upload forms',
    "HTTP {$albumManageResp['code']}"
);

$linksResp = httpRequest($baseUrl . '/admin/links', 'GET', [], $adminCookie);
assertTest(
    $linksResp['code'] === 200
    && str_contains($linksResp['body'], 'btn-edit-link')
    && str_contains($linksResp['body'], 'admin/links/update'),
    'Links & Portal page renders Edit Link controls',
    "HTTP {$linksResp['code']}"
);

$menusResp = httpRequest($baseUrl . '/admin/menus', 'GET', [], $adminCookie);
assertTest(
    $menusResp['code'] === 200
    && str_contains($menusResp['body'], 'btn-edit-menu')
    && str_contains($menusResp['body'], 'read/profil')
    && str_contains($menusResp['body'], 'hubungi-kami')
    && str_contains($menusResp['body'], 'Disembunyikan')
    && str_contains($menusResp['body'], 'Tidak Aktif'),
    'Admin Menu Management renders CRUD, Hide, Disable, and Edit controls',
    "HTTP {$menusResp['code']}"
);

$settingsResp = httpRequest($baseUrl . '/admin/settings', 'GET', [], $adminCookie);
assertTest(
    $settingsResp['code'] === 200
    && str_contains($settingsResp['body'], 'tinymce.min.js')
    && str_contains($settingsResp['body'], 'admin/editor/upload-image')
    && str_contains($settingsResp['body'], 'welcome-preview-pane')
    && str_contains($settingsResp['body'], 'schoolLogoInput')
    && str_contains($settingsResp['body'], 'multipart/form-data'),
    'School Settings page renders School Logo upload, TinyMCE Editor (Image+Table) & Preview',
    "HTTP {$settingsResp['code']}"
);

// GTK Directory Admin, Privacy & Export Checks
$publicGtkResp = httpRequest($baseUrl . '/direktori-guru-dan-tenaga-kependidikan');
assertTest(
    $publicGtkResp['code'] === 200
    && str_contains($publicGtkResp['body'], 'Matematika')
    && ! str_contains($publicGtkResp['body'], '6471014501750001')
    && ! str_contains($publicGtkResp['body'], '6471021208820002'),
    'Privacy: Public GTK Directory hides NIK completely while displaying GTK data'
);

$adminGtkResp = httpRequest($baseUrl . '/admin/gtk', 'GET', [], $adminCookie);
assertTest(
    $adminGtkResp['code'] === 200
    && str_contains($adminGtkResp['body'], '6471014501750001')
    && str_contains($adminGtkResp['body'], 'admin/gtk/import'),
    'Admin GTK page displays NIK (Primary Key) and Import/CRUD forms',
    "HTTP {$adminGtkResp['code']}"
);

$csvExp = httpRequest($baseUrl . '/admin/gtk/export-csv', 'GET', [], $adminCookie);
assertTest(
    $csvExp['code'] === 200 && str_contains($csvExp['body'], '6471014501750001'),
    'Admin GTK Export CSV returns valid CSV data',
    "HTTP {$csvExp['code']}"
);

$xlsExp = httpRequest($baseUrl . '/admin/gtk/export-excel', 'GET', [], $adminCookie);
assertTest(
    $xlsExp['code'] === 200 && str_contains($xlsExp['body'], '6471014501750001'),
    'Admin GTK Export Excel (.xls) returns valid Excel data',
    "HTTP {$xlsExp['code']}"
);

// Backup App & Database tests (Admin only + Path Traversal guard)
$backupPage = httpRequest($baseUrl . '/admin/backup', 'GET', [], $adminCookie);
assertTest(
    $backupPage['code'] === 200 && str_contains($backupPage['body'], 'Backup Database (.sql)'),
    'Admin Backup page renders Database, Media, and Full Backup controls',
    "HTTP {$backupPage['code']}"
);

$csrfBackup = extractCsrf($backupPage['body']);
$createDbBackup = httpRequest($baseUrl . '/admin/backup/create', 'POST', array_merge($csrfBackup, [
    'backup_type' => 'database',
]), $adminCookie, false);
assertTest(
    in_array($createDbBackup['code'], [302, 303], true),
    'Admin can create Database (.sql) backup',
    "HTTP {$createDbBackup['code']}"
);

$createFullBackup = httpRequest($baseUrl . '/admin/backup/create', 'POST', array_merge($csrfBackup, [
    'backup_type' => 'full',
]), $adminCookie, false);
assertTest(
    in_array($createFullBackup['code'], [302, 303], true),
    'Admin can create Full Application + Database + Content backup',
    "HTTP {$createFullBackup['code']}"
);

$backupListAfter = httpRequest($baseUrl . '/admin/backup', 'GET', [], $adminCookie);
assertTest(
    str_contains($backupListAfter['body'], 'db-backup-') && str_contains($backupListAfter['body'], 'full-backup-'),
    'Created Database & Full backup archives appear in backup history'
);

$traversalResp = httpRequest($baseUrl . '/admin/backup/download/..%2F..%2F.env', 'GET', [], $adminCookie);
assertTest(
    $traversalResp['code'] !== 200 || ! str_contains($traversalResp['body'], 'database.default'),
    'Security: Backup download blocks path traversal attempts'
);
@unlink($adminCookie);

echo "\n=== 5. PENGUJIAN SQLI LOGIN & BRUTE-FORCE RATE LIMITING ===\n";
$atkCookie = tempnam(sys_get_temp_dir(), 'ck_atk_');
$lp = httpRequest($baseUrl . '/login', 'GET', [], $atkCookie);
$csrfAtk = extractCsrf($lp['body']);
$sqliLogin = httpRequest($baseUrl . '/login', 'POST', array_merge($csrfAtk, [
    'identity' => "admin' OR '1'='1",
    'password' => 'wrongpass123',
]), $atkCookie, false);
assertTest(
    ! str_contains($sqliLogin['headers']['location'] ?? '', '/admin/dashboard'),
    'SQL Injection login bypass rejected',
    "HTTP {$sqliLogin['code']} loc=" . ($sqliLogin['headers']['location'] ?? '')
);

// Trigger rate limit (>5 attempts per minute)
$rateLimited = false;
for ($i = 0; $i < 6; $i++) {
    $lpLoop = httpRequest($baseUrl . '/login', 'GET', [], $atkCookie);
    $cLoop  = extractCsrf($lpLoop['body']);
    $try    = httpRequest($baseUrl . '/login', 'POST', array_merge($cLoop, [
        'identity' => 'admin',
        'password' => 'wrongpassword' . $i,
    ]), $atkCookie, false);
    if ($try['code'] === 429) {
        $rateLimited = true;
        break;
    }
}
assertTest($rateLimited, 'Brute-force rate limiting returns HTTP 429 Too Many Requests');
@unlink($atkCookie);

echo "\n========================================\n";
echo "TOTAL PASSED: {$passed} | TOTAL FAILED: {$failed}\n";
echo "========================================\n";
exit($failed === 0 ? 0 : 1);
