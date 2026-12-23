<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;
use Throwable;
use ZipArchive;

/**
 * Backup database + upload Media Library ke satu file zip di storage/app/backups.
 *
 * - MySQL/MariaDB: mysqldump (password lewat file opsi sementara, bukan argumen).
 * - SQLite: salinan file database.
 * - Backup lebih lama dari config('backup.keep_days') dihapus otomatis.
 *
 * Restore: lihat docs/deploy/README.md.
 */
class BackupCommand extends Command
{
    protected $signature = 'antaraya:backup {--list : Tampilkan daftar backup yang tersimpan}';

    protected $description = 'Backup database + storage/app/public ke zip, hapus backup lama';

    private const PREFIX = 'antaraya-backup-';

    /** @var list<string> */
    private array $temporaryFiles = [];

    public function handle(): int
    {
        $directory = (string) config('backup.path');

        if ($this->option('list')) {
            return $this->listBackups($directory);
        }

        File::ensureDirectoryExists($directory);
        $zipPath = $directory.DIRECTORY_SEPARATOR.self::PREFIX.now()->format('Y-m-d-His').'.zip';

        try {
            [$dumpPath, $dumpName] = $this->dumpDatabase();
            $fileCount = $this->createZip($zipPath, $dumpPath, $dumpName);
        } catch (Throwable $exception) {
            File::delete($zipPath);
            $this->error('Backup gagal: '.$exception->getMessage());
            report($exception);

            return self::FAILURE;
        } finally {
            File::delete($this->temporaryFiles);
            $this->temporaryFiles = [];
        }

        $this->info('Backup dibuat: '.basename($zipPath).' ('.$this->size(filesize($zipPath)).", {$fileCount} file upload).");

        $deleted = $this->pruneOldBackups($directory);
        if ($deleted > 0) {
            $this->line("Backup lama dihapus: {$deleted}.");
        }

        return self::SUCCESS;
    }

    /** @return array{0: string, 1: string} path file dump dan nama di dalam zip */
    private function dumpDatabase(): array
    {
        $connection = (array) config('database.connections.'.config('database.default'));

        return match ($connection['driver'] ?? null) {
            'mysql', 'mariadb' => [$this->mysqldump($connection), 'database.sql'],
            'sqlite' => [$this->sqlitePath($connection), 'database.sqlite'],
            default => throw new RuntimeException('Driver database "'.($connection['driver'] ?? '-').'" belum didukung.'),
        };
    }

    private function mysqldump(array $connection): string
    {
        $dumpPath = $this->temporaryFile('sql');

        // Kredensial ditulis ke file opsi sementara agar tidak terlihat di daftar proses.
        $optionsPath = $this->temporaryFile('cnf');
        $options = ['[client]', 'user="'.addcslashes((string) $connection['username'], '"\\').'"', 'password="'.addcslashes((string) $connection['password'], '"\\').'"'];
        if (! empty($connection['unix_socket'])) {
            $options[] = 'socket="'.addcslashes((string) $connection['unix_socket'], '"\\').'"';
        } else {
            $options[] = 'host="'.addcslashes((string) $connection['host'], '"\\').'"';
            $options[] = 'port='.(int) ($connection['port'] ?: 3306);
        }
        File::put($optionsPath, implode("\n", $options)."\n");
        @chmod($optionsPath, 0600);

        $result = Process::timeout(600)->run([
            (string) config('backup.mysqldump_path'),
            '--defaults-extra-file='.$optionsPath, // wajib opsi pertama
            '--single-transaction',
            '--quick',
            '--no-tablespaces',
            '--default-character-set=utf8mb4',
            '--result-file='.$dumpPath,
            (string) $connection['database'],
        ]);

        if ($result->failed() || ! is_file($dumpPath) || filesize($dumpPath) === 0) {
            throw new RuntimeException('mysqldump gagal: '.trim($result->errorOutput() ?: $result->output()));
        }

        return $dumpPath;
    }

    private function sqlitePath(array $connection): string
    {
        $path = (string) ($connection['database'] ?? '');

        if ($path === '' || $path === ':memory:' || ! is_file($path)) {
            throw new RuntimeException("File database SQLite \"{$path}\" tidak ditemukan.");
        }

        return $path;
    }

    private function createZip(string $zipPath, string $dumpPath, string $dumpName): int
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException("Tidak bisa membuat {$zipPath}.");
        }

        $zip->addFile($dumpPath, $dumpName);

        $count = 0;
        $root = realpath((string) config('filesystems.disks.public.root'));
        if ($root !== false) {
            $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, RecursiveDirectoryIterator::SKIP_DOTS));

            /** @var SplFileInfo $file */
            foreach ($files as $file) {
                if (! $file->isFile() || $file->isLink()) {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($root) + 1));
                $zip->addFile($file->getPathname(), 'storage-public/'.$relative);
                $count++;
            }
        }

        if (! $zip->close()) {
            throw new RuntimeException('Gagal menulis zip.');
        }

        return $count;
    }

    private function pruneOldBackups(string $directory): int
    {
        $limit = now()->subDays(max(1, (int) config('backup.keep_days')))->getTimestamp();
        $deleted = 0;

        foreach ($this->backupFiles($directory) as $path) {
            if (filemtime($path) < $limit && File::delete($path)) {
                $deleted++;
            }
        }

        return $deleted;
    }

    private function listBackups(string $directory): int
    {
        $files = $this->backupFiles($directory);
        usort($files, fn (string $a, string $b) => filemtime($b) <=> filemtime($a));

        if ($files === []) {
            $this->line("Belum ada backup di {$directory}.");

            return self::SUCCESS;
        }

        $this->table(['Nama file', 'Ukuran', 'Dibuat'], array_map(fn (string $path) => [
            basename($path),
            $this->size(filesize($path)),
            date('Y-m-d H:i', filemtime($path)),
        ], $files));
        $this->line("Folder: {$directory}");

        return self::SUCCESS;
    }

    /** Ukuran file tanpa ekstensi intl (Number::fileSize membutuhkannya). */
    private function size(int|false $bytes): string
    {
        $bytes = (float) $bytes;
        $units = ['B', 'KB', 'MB', 'GB'];
        $unit = 0;
        while ($bytes >= 1024 && $unit < count($units) - 1) {
            $bytes /= 1024;
            $unit++;
        }

        return number_format($bytes, $unit === 0 ? 0 : 1, ',', '.').' '.$units[$unit];
    }

    /** @return list<string> */
    private function backupFiles(string $directory): array
    {
        return array_values(glob($directory.DIRECTORY_SEPARATOR.self::PREFIX.'*.zip') ?: []);
    }

    private function temporaryFile(string $extension): string
    {
        $path = tempnam(sys_get_temp_dir(), 'antaraya').'.'.$extension;
        $this->temporaryFiles[] = $path;
        $this->temporaryFiles[] = substr($path, 0, -strlen($extension) - 1);

        return $path;
    }
}
