<?php

namespace App\Console\Commands;

use App\Support\ReleaseBuilder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use RuntimeException;
use Throwable;
use ZipArchive;

/**
 * Paket rilis untuk Hostinger Single (tanpa SSH/composer di server).
 *
 * Kode diambil bersih dari commit (git archive, bukan working tree), vendor dipasang
 * dengan composer --no-dev, lalu disusun ReleaseBuilder menjadi
 * dist/antaraya-release-{tanggal}-{commit}.zip. Panduan: docs/deploy/hostinger-single.md.
 */
class BuildReleaseCommand extends Command
{
    protected $signature = 'antaraya:build-release
        {--ref=main : Branch atau commit yang dipaketkan}
        {--composer=composer : Perintah composer di komputer ini}';

    protected $description = 'Buat zip rilis (antaraya-app/ + public_html/) untuk hosting tanpa SSH';

    public function handle(ReleaseBuilder $builder): int
    {
        $ref = (string) $this->option('ref');
        $temp = str_replace('\\', '/', sys_get_temp_dir()).'/antaraya-release-'.uniqid();

        try {
            $commit = $this->git(['rev-parse', '--short=7', "{$ref}^{commit}"]);
            $source = "{$temp}/src";
            File::ensureDirectoryExists($source);

            $this->line("Mengambil kode dari {$ref} ({$commit})...");
            $this->git(['archive', '--format=zip', '--output='.$temp.'/source.zip', $ref]);
            $this->extract("{$temp}/source.zip", $source);

            $this->line('composer install --no-dev (beberapa menit)...');
            $result = Process::path($source)->timeout(1800)
                ->run($this->option('composer').' install --no-dev --optimize-autoloader --no-interaction --no-progress');
            if ($result->failed() || ! is_file("{$source}/vendor/autoload.php")) {
                throw new RuntimeException('composer install gagal: '.trim(substr($result->errorOutput() ?: $result->output(), -1500)));
            }

            File::ensureDirectoryExists(base_path('dist'));
            $zipPath = base_path('dist/antaraya-release-'.now()->format('Ymd')."-{$commit}.zip");

            $this->line('Menyusun zip...');
            $counts = $builder->build($source, $zipPath);
        } catch (Throwable $exception) {
            $this->error('Build rilis gagal: '.$exception->getMessage());

            return self::FAILURE;
        } finally {
            File::deleteDirectory($temp);
        }

        $this->info('Rilis dibuat: dist/'.basename($zipPath));
        $this->line(sprintf(
            'Ukuran %.1f MB; %d file di %s/, %d file di %s/.',
            filesize($zipPath) / 1048576,
            $counts['app'], ReleaseBuilder::APP_DIR,
            $counts['public'], ReleaseBuilder::PUBLIC_DIR,
        ));

        return self::SUCCESS;
    }

    /** @param list<string> $arguments */
    private function git(array $arguments): string
    {
        $result = Process::path(base_path())->run(['git', ...$arguments]);

        if ($result->failed()) {
            throw new RuntimeException('git '.$arguments[0].' gagal: '.trim($result->errorOutput()));
        }

        return trim($result->output());
    }

    private function extract(string $zipPath, string $destination): void
    {
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true || ! $zip->extractTo($destination)) {
            throw new RuntimeException('Gagal mengekstrak hasil git archive.');
        }
        $zip->close();
    }
}
