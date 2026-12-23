<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Tests\TestCase;
use ZipArchive;

/**
 * antaraya:backup. Tanpa RefreshDatabase: test ini mengganti koneksi default
 * ke file SQLite sementara, yang bentrok dengan transaksi RefreshDatabase.
 */
class BackupCommandTest extends TestCase
{
    public function test_backup_zips_sqlite_file_and_uploads_then_prunes_old_backups(): void
    {
        $root = $this->temporaryDirectory();
        File::ensureDirectoryExists("{$root}/public/media");
        File::put("{$root}/public/media/foto.webp", 'gambar');
        File::put("{$root}/db.sqlite", 'isi-database');
        File::ensureDirectoryExists("{$root}/backups");
        File::put("{$root}/backups/antaraya-backup-2000-01-01-020000.zip", 'lama');
        touch("{$root}/backups/antaraya-backup-2000-01-01-020000.zip", now()->subDays(15)->getTimestamp());
        File::put("{$root}/backups/catatan.zip", 'bukan backup');
        touch("{$root}/backups/catatan.zip", now()->subDays(30)->getTimestamp());

        config([
            'backup.path' => "{$root}/backups",
            'filesystems.disks.public.root' => "{$root}/public",
            'database.connections.backup_uji' => ['driver' => 'sqlite', 'database' => "{$root}/db.sqlite"],
            'database.default' => 'backup_uji',
        ]);

        $this->artisan('antaraya:backup')->expectsOutputToContain('1 file upload')->assertSuccessful();

        $zips = glob("{$root}/backups/antaraya-backup-*.zip");
        $this->assertCount(1, $zips, 'Backup lebih dari 14 hari harus terhapus, backup baru tersimpan.');
        $this->assertFileExists("{$root}/backups/catatan.zip");

        $zip = new ZipArchive();
        $zip->open($zips[0]);
        $this->assertSame('isi-database', $zip->getFromName('database.sqlite'));
        $this->assertSame('gambar', $zip->getFromName('storage-public/media/foto.webp'));
        $zip->close();

        $this->artisan('antaraya:backup --list')->expectsOutputToContain(basename($zips[0]))->assertSuccessful();
    }

    public function test_backup_fails_cleanly_when_database_file_is_missing(): void
    {
        Exceptions::fake();
        $root = $this->temporaryDirectory();
        config([
            'backup.path' => "{$root}/backups",
            'database.connections.backup_uji' => ['driver' => 'sqlite', 'database' => "{$root}/tidak-ada.sqlite"],
            'database.default' => 'backup_uji',
        ]);

        $this->artisan('antaraya:backup')->assertFailed();
        $this->assertSame([], glob("{$root}/backups/*.zip"));
        Exceptions::assertReported(RuntimeException::class);
    }

    private function temporaryDirectory(): string
    {
        $path = str_replace('\\', '/', sys_get_temp_dir()).'/antaraya-uji-'.uniqid();
        File::ensureDirectoryExists($path);
        $this->beforeApplicationDestroyed(fn () => File::deleteDirectory($path));

        return $path;
    }
}
