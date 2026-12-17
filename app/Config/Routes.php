<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==================== PUBLIC FRONTEND ====================
$routes->get('/', 'FrontendController::index');
$routes->get('read/(:segment)', 'FrontendController::read/$1');
$routes->get('sambutan-kepala-sekolah', 'FrontendController::sambutan');
$routes->get('kategori/(:segment)', 'FrontendController::category/$1');
$routes->get('tag/(:segment)', 'FrontendController::tag/$1');
$routes->get('arsip/(:num)/(:num)', 'FrontendController::archive/$1/$2');
$routes->get('cari', 'FrontendController::search');
$routes->get('galeri-foto', 'FrontendController::galleryPhoto');
$routes->get('galeri-foto/(:segment)', 'FrontendController::galleryPhotoDetail/$1');
$routes->get('galeri-video', 'FrontendController::galleryVideo');
$routes->get('galeri-media-sosial', 'FrontendController::gallerySocial');
$routes->get('direktori-guru-dan-tenaga-kependidikan', 'FrontendController::gtkDirectory');
$routes->get('pendaftaran-alumni', 'FrontendController::alumni');
$routes->post('pendaftaran-alumni', 'FrontendController::storeAlumni');
$routes->get('hubungi-kami', 'FrontendController::contact');
$routes->post('hubungi-kami', 'FrontendController::storeContact');
$routes->post('komentar/(:num)', 'FrontendController::storeComment/$1');
$routes->post('berlangganan', 'FrontendController::subscribe');
$routes->get('feed', 'FrontendController::feed');

// ==================== SETUP WIZARD (HAPUS SETELAH INSTALASI SELESAI) ====================
$routes->get('install', 'InstallWizardController::index');
$routes->get('wizard', static fn () => redirect()->to('/install'));
$routes->post('install/run', 'InstallWizardController::run');
$routes->get('install/complete', 'InstallWizardController::complete');
$routes->post('install/self-destruct', 'InstallWizardController::selfDestruct');

// ==================== AUTHENTICATION ====================
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->post('logout', 'AuthController::logout');

// ==================== ADMIN & PENGELOLA WEB (AUTH REQUIRED) ====================
$routes->group('admin', ['filter' => 'auth'], static function ($routes) {
    // Accessible by both Administrator (admin) & Pengelola Web Biasa (editor)
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('posts', 'Admin\DashboardController::posts');
    $routes->get('posts/create', 'Admin\DashboardController::postForm');
    $routes->get('posts/edit/(:num)', 'Admin\DashboardController::postForm/$1');
    $routes->post('posts/save', 'Admin\DashboardController::savePost');
    $routes->post('posts/save/(:num)', 'Admin\DashboardController::savePost/$1');
    $routes->post('posts/delete/(:num)', 'Admin\DashboardController::deletePost/$1');
    $routes->post('editor/upload-image', 'Admin\DashboardController::uploadEditorImage');

    $routes->get('gallery', 'Admin\DashboardController::gallery');
    $routes->get('gallery/photos', 'Admin\DashboardController::galleryPhotos');
    $routes->get('gallery/videos', 'Admin\DashboardController::galleryVideos');
    $routes->get('gallery/social', 'Admin\DashboardController::gallerySocial');
    $routes->post('gallery/album', 'Admin\DashboardController::storeAlbum');
    $routes->get('gallery/album/(:num)', 'Admin\DashboardController::manageAlbum/$1');
    $routes->post('gallery/album/update/(:num)', 'Admin\DashboardController::updateAlbum/$1');
    $routes->post('gallery/album/(:num)/photos', 'Admin\DashboardController::storeAlbumPhotos/$1');
    $routes->post('gallery/album/delete/(:num)', 'Admin\DashboardController::deleteAlbum/$1');
    $routes->post('gallery/photo/update/(:num)', 'Admin\DashboardController::updatePhoto/$1');
    $routes->post('gallery/photo/delete/(:num)', 'Admin\DashboardController::deletePhoto/$1');
    $routes->post('gallery/photo/set-cover/(:num)', 'Admin\DashboardController::setAlbumCover/$1');
    $routes->post('gallery/video', 'Admin\DashboardController::storeVideo');
    $routes->post('gallery/video/update/(:num)', 'Admin\DashboardController::updateVideo/$1');
    $routes->post('gallery/video/delete/(:num)', 'Admin\DashboardController::deleteVideo/$1');
    $routes->post('gallery/social', 'Admin\DashboardController::storeSocialPost');
    $routes->post('gallery/social/update/(:num)', 'Admin\DashboardController::updateSocialPost/$1');
    $routes->post('gallery/social/delete/(:num)', 'Admin\DashboardController::deleteSocialPost/$1');

    $routes->get('quotes', 'Admin\DashboardController::quotes');
    $routes->post('quotes', 'Admin\DashboardController::storeQuote');
    $routes->post('quotes/delete/(:num)', 'Admin\DashboardController::deleteQuote/$1');

    $routes->get('comments', 'Admin\DashboardController::comments');
    $routes->post('comments/moderate/(:num)', 'Admin\DashboardController::moderateComment/$1');

    $routes->get('messages', 'Admin\DashboardController::messages');
    $routes->post('messages/read/(:num)', 'Admin\DashboardController::markMessageRead/$1');
    $routes->post('messages/delete/(:num)', 'Admin\DashboardController::deleteMessage/$1');

    $routes->get('profile', 'Admin\DashboardController::profile');
    $routes->post('profile', 'Admin\DashboardController::updateProfile');

    // ==================== ADMINISTRATOR ONLY (RBAC: role:admin) ====================
    $routes->group('', ['filter' => 'role:admin'], static function ($routes) {
        $routes->get('users', 'Admin\SystemController::users');
        $routes->post('users', 'Admin\SystemController::storeUser');
        $routes->post('users/toggle/(:num)', 'Admin\SystemController::toggleUser/$1');
        $routes->post('users/delete/(:num)', 'Admin\SystemController::deleteUser/$1');

        $routes->get('settings', 'Admin\SystemController::settings');
        $routes->post('settings', 'Admin\SystemController::saveSettings');

        $routes->get('sliders', 'Admin\SystemController::sliders');
        $routes->post('sliders', 'Admin\SystemController::storeSlider');
        $routes->post('sliders/update/(:num)', 'Admin\SystemController::updateSlider/$1');
        $routes->post('sliders/toggle-text/(:num)', 'Admin\SystemController::toggleSliderText/$1');
        $routes->post('sliders/delete/(:num)', 'Admin\SystemController::deleteSlider/$1');

        $routes->get('menus', 'Admin\MenuController::index');
        $routes->post('menus', 'Admin\MenuController::store');
        $routes->post('menus/update/(:num)', 'Admin\MenuController::update/$1');
        $routes->post('menus/status/(:num)', 'Admin\MenuController::setStatus/$1');
        $routes->post('menus/delete/(:num)', 'Admin\MenuController::delete/$1');

        $routes->get('links', 'Admin\SystemController::links');
        $routes->post('links', 'Admin\SystemController::storeLink');
        $routes->post('links/update/(:num)', 'Admin\SystemController::updateLink/$1');
        $routes->post('links/delete/(:num)', 'Admin\SystemController::deleteLink/$1');

        $routes->get('gtk', 'Admin\GtkController::index');
        $routes->post('gtk', 'Admin\GtkController::store');
        $routes->post('gtk/update/(:segment)', 'Admin\GtkController::update/$1');
        $routes->post('gtk/delete/(:segment)', 'Admin\GtkController::delete/$1');
        $routes->post('gtk/import', 'Admin\GtkController::import');
        $routes->get('gtk/export-csv', 'Admin\GtkController::exportCsv');
        $routes->get('gtk/export-excel', 'Admin\GtkController::exportExcel');
        $routes->get('gtk/template', 'Admin\GtkController::downloadTemplate');

        $routes->get('backup', 'Admin\BackupController::index');
        $routes->post('backup/create', 'Admin\BackupController::create');
        $routes->get('backup/download/(:segment)', 'Admin\BackupController::download/$1');
        $routes->post('backup/delete/(:segment)', 'Admin\BackupController::delete/$1');

        $routes->get('audit-logs', 'Admin\SystemController::auditLogs');
    });
});
