<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AuditLogger;
use App\Libraries\BackupService;

/**
 * Controller khusus Administrator (filter role:admin) untuk Backup Aplikasi, Database & Konten
 */
class BackupController extends BaseController
{
    public function index()
    {
        return view('admin/backup', [
            'title'      => 'Backup Aplikasi & Database',
            'activeMenu' => 'backup',
            'backups'    => BackupService::listBackups(),
            'hasZip'     => class_exists(\ZipArchive::class),
        ]);
    }

    public function create()
    {
        $type = (string) $this->request->getPost('backup_type');
        if (! in_array($type, ['database', 'media', 'full'], true)) {
            return redirect()->to('/admin/backup')->with('error', 'Jenis backup tidak valid.');
        }

        try {
            if ($type === 'database') {
                $filename = BackupService::createDatabaseBackup();
                AuditLogger::log('BACKUP_DB', 'Administrator membuat backup database: ' . $filename);
            } elseif ($type === 'media') {
                $filename = BackupService::createMediaBackup();
                AuditLogger::log('BACKUP_MEDIA', 'Administrator membuat backup konten/media: ' . $filename);
            } else {
                $filename = BackupService::createFullBackup();
                AuditLogger::log('BACKUP_FULL', 'Administrator membuat backup penuh aplikasi + database + konten: ' . $filename);
            }
        } catch (\Throwable $e) {
            return redirect()->to('/admin/backup')->with('error', 'Gagal membuat backup: ' . $e->getMessage());
        }

        return redirect()->to('/admin/backup')->with('success', 'Backup berhasil dibuat: ' . $filename);
    }

    public function download(string $filename)
    {
        $path = BackupService::resolveSafePath($filename);
        if ($path === null) {
            return redirect()->to('/admin/backup')->with('error', 'File backup tidak ditemukan atau tidak valid.');
        }

        AuditLogger::log('BACKUP_DOWNLOAD', 'Administrator mengunduh file backup: ' . $filename);
        return $this->response->download($path, null)->setFileName($filename);
    }

    public function delete(string $filename)
    {
        $path = BackupService::resolveSafePath($filename);
        if ($path === null) {
            return redirect()->to('/admin/backup')->with('error', 'File backup tidak ditemukan.');
        }

        @unlink($path);
        AuditLogger::log('BACKUP_DELETE', 'Administrator menghapus file backup: ' . $filename);
        return redirect()->to('/admin/backup')->with('success', 'File backup berhasil dihapus.');
    }
}
