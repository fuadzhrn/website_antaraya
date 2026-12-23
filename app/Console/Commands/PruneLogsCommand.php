<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

/**
 * Hapus file log lama di storage/logs. Kanal `daily` sudah merotasi sendiri,
 * perintah ini juga membersihkan sisa laravel.log (kanal `single`) dan log
 * dari kanal lain yang tidak lagi dipakai.
 */
class PruneLogsCommand extends Command
{
    protected $signature = 'antaraya:prune-logs';

    protected $description = 'Hapus file log di storage/logs yang lebih lama dari batas hari (LOG_DAILY_DAYS)';

    public function handle(): int
    {
        $days = max(1, (int) config('backup.log_keep_days'));
        $limit = now()->subDays($days)->getTimestamp();
        $deleted = 0;

        foreach (glob(storage_path('logs/*.log')) ?: [] as $path) {
            if (filemtime($path) < $limit && File::delete($path)) {
                $deleted++;
            }
        }

        $this->info("File log lebih lama dari {$days} hari yang dihapus: {$deleted}.");

        return self::SUCCESS;
    }
}
