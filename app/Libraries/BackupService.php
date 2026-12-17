<?php

namespace App\Libraries;

use PharData;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ZipArchive;

class BackupService
{
    public static function backupDir(): string
    {
        $dir = WRITEPATH . 'backups';
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    /**
     * Generates a complete SQL dump of all tables in the active database.
     */
    public static function generateSqlDump(): string
    {
        $db = db_connect();
        $dbName = $db->getDatabase();

        $out  = "-- ==========================================================\n";
        $out .= "-- Backup Database CMS Sekolahmu (CodeIgniter 4)\n";
        $out .= "-- Database : {$dbName}\n";
        $out .= "-- Tanggal  : " . date('Y-m-d H:i:s') . "\n";
        $out .= "-- ==========================================================\n\n";
        $out .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
        $out .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        $tables = $db->listTables();
        foreach ($tables as $table) {
            $safeTable = str_replace('`', '', $table);
            $createRow = $db->query("SHOW CREATE TABLE `{$safeTable}`")->getRowArray();
            $createSql = $createRow['Create Table'] ?? '';

            $out .= "-- ----------------------------------------------------------\n";
            $out .= "-- Struktur tabel `{$safeTable}`\n";
            $out .= "-- ----------------------------------------------------------\n";
            $out .= "DROP TABLE IF EXISTS `{$safeTable}`;\n";
            $out .= $createSql . ";\n\n";

            $rows = $db->table($safeTable)->get()->getResultArray();
            if (! empty($rows)) {
                $out .= "-- Data untuk tabel `{$safeTable}` (" . count($rows) . " baris)\n";
                $columns = array_map(static fn ($c) => '`' . str_replace('`', '', $c) . '`', array_keys($rows[0]));
                $colList = implode(', ', $columns);

                foreach ($rows as $row) {
                    $vals = [];
                    foreach ($row as $v) {
                        $vals[] = $v === null ? 'NULL' : $db->escape($v);
                    }
                    $out .= "INSERT INTO `{$safeTable}` ({$colList}) VALUES (" . implode(', ', $vals) . ");\n";
                }
                $out .= "\n";
            }
        }

        $out .= "SET FOREIGN_KEY_CHECKS = 1;\n";
        return $out;
    }

    /**
     * Saves database-only backup (.sql) in writable/backups.
     */
    public static function createDatabaseBackup(): string
    {
        $filename = 'db-backup-' . date('Ymd-His') . '.sql';
        $path = self::backupDir() . DIRECTORY_SEPARATOR . $filename;
        file_put_contents($path, self::generateSqlDump());
        return $filename;
    }

    /**
     * Saves media/uploads content backup (.zip or .tar.gz fallback).
     */
    public static function createMediaBackup(): string
    {
        $sources = [
            'public/uploads'    => FCPATH . 'uploads',
            'public/assets/img' => FCPATH . 'assets' . DIRECTORY_SEPARATOR . 'img',
        ];
        return self::createArchive('media-backup-' . date('Ymd-His'), $sources, null);
    }

    /**
     * Saves full application + database + media content backup (.zip or .tar.gz fallback).
     */
    public static function createFullBackup(): string
    {
        $sqlDump = self::generateSqlDump();
        $sources = [
            'app'           => ROOTPATH . 'app',
            'public'        => ROOTPATH . 'public',
            'composer.json' => ROOTPATH . 'composer.json',
            'spark'         => ROOTPATH . 'spark',
        ];
        return self::createArchive('full-backup-' . date('Ymd-His'), $sources, $sqlDump);
    }

    /**
     * Lists all backup files safely sorted newest first.
     *
     * @return list<array{name:string,size:int,type:string,created_at:string}>
     */
    public static function listBackups(): array
    {
        $dir = self::backupDir();
        $items = [];
        foreach (scandir($dir) ?: [] as $file) {
            if (! self::isValidBackupFilename($file)) {
                continue;
            }
            $fullPath = $dir . DIRECTORY_SEPARATOR . $file;
            if (! is_file($fullPath)) {
                continue;
            }
            $type = 'Lainnya';
            if (str_starts_with($file, 'db-backup-')) {
                $type = 'Database (.sql)';
            } elseif (str_starts_with($file, 'media-backup-')) {
                $type = 'Konten & Media';
            } elseif (str_starts_with($file, 'full-backup-')) {
                $type = 'Penuh (Aplikasi + DB + Konten)';
            }

            $items[] = [
                'name'       => $file,
                'size'       => (int) filesize($fullPath),
                'type'       => $type,
                'created_at' => date('Y-m-d H:i:s', (int) filemtime($fullPath)),
            ];
        }

        usort($items, static fn ($a, $b) => strcmp($b['created_at'], $a['created_at']));
        return $items;
    }

    /**
     * Validates backup filename strictly to prevent path traversal.
     */
    public static function isValidBackupFilename(string $filename): bool
    {
        return (bool) preg_match('/^[a-zA-Z0-9._-]+\.(sql|zip|tar\.gz|tar)$/', $filename)
            && ! str_contains($filename, '..')
            && basename($filename) === $filename;
    }

    public static function resolveSafePath(string $filename): ?string
    {
        if (! self::isValidBackupFilename($filename)) {
            return null;
        }
        $dir = realpath(self::backupDir());
        $target = realpath(self::backupDir() . DIRECTORY_SEPARATOR . $filename);
        if ($dir === false || $target === false || ! str_starts_with($target, $dir . DIRECTORY_SEPARATOR)) {
            return null;
        }
        return is_file($target) ? $target : null;
    }

    /**
     * Creates a ZIP archive (using ZipArchive) or falls back to TAR.GZ (using PharData).
     */
    private static function createArchive(string $baseName, array $sources, ?string $sqlDump): string
    {
        $dir = self::backupDir();

        if (class_exists(ZipArchive::class)) {
            $filename = $baseName . '.zip';
            $zipPath  = $dir . DIRECTORY_SEPARATOR . $filename;
            $zip      = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('Gagal membuat arsip ZIP.');
            }

            if ($sqlDump !== null) {
                $zip->addFromString('database/database-backup.sql', $sqlDump);
            }

            foreach ($sources as $prefix => $srcPath) {
                if (is_file($srcPath)) {
                    $zip->addFile($srcPath, $prefix);
                } elseif (is_dir($srcPath)) {
                    $iterator = new RecursiveIteratorIterator(
                        new RecursiveDirectoryIterator($srcPath, RecursiveDirectoryIterator::SKIP_DOTS),
                        RecursiveIteratorIterator::SELF_FIRST
                    );
                    $srcLen = strlen(rtrim($srcPath, '/\\')) + 1;
                    foreach ($iterator as $item) {
                        $full = $item->getPathname();
                        $rel  = str_replace('\\', '/', substr($full, $srcLen));
                        if ($item->isFile()) {
                            $zip->addFile($full, $prefix . '/' . $rel);
                        }
                    }
                }
            }

            $zip->close();
            return $filename;
        }

        // Fallback: PharData (.tar.gz) which is built into PHP
        $tarName = $baseName . '.tar';
        $tarPath = $dir . DIRECTORY_SEPARATOR . $tarName;
        $gzName  = $baseName . '.tar.gz';
        $gzPath  = $dir . DIRECTORY_SEPARATOR . $gzName;

        @unlink($tarPath);
        @unlink($gzPath);

        $phar = new PharData($tarPath);
        if ($sqlDump !== null) {
            $phar->addFromString('database/database-backup.sql', $sqlDump);
        }

        foreach ($sources as $prefix => $srcPath) {
            if (is_file($srcPath)) {
                $phar->addFile($srcPath, $prefix);
            } elseif (is_dir($srcPath)) {
                $iterator = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($srcPath, RecursiveDirectoryIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::SELF_FIRST
                );
                $srcLen = strlen(rtrim($srcPath, '/\\')) + 1;
                foreach ($iterator as $item) {
                    $full = $item->getPathname();
                    $rel  = str_replace('\\', '/', substr($full, $srcLen));
                    if ($item->isFile()) {
                        $phar->addFile($full, $prefix . '/' . $rel);
                    }
                }
            }
        }

        if (function_exists('gzopen')) {
            $phar->compress(\Phar::GZ);
            unset($phar);
            @unlink($tarPath);
            return $gzName;
        }

        unset($phar);
        return $tarName;
    }
}
