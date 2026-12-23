<?php

namespace Tests;

use App\Services\SettingsService;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    /**
     * Pengaman: saat config ter-cache, `:memory:` di phpunit.xml diabaikan
     * dan RefreshDatabase akan mengosongkan database lokal yang asli.
     * Berhenti sebelum ada satu query pun yang berjalan.
     *
     * Selain SQLite `:memory:`, hanya database MySQL/MariaDB yang namanya
     * berakhiran `_test` yang boleh dipakai (scripts/test-mysql.sh).
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        if ($app->configurationIsCached() || ! $this->usesDisposableDatabase()) {
            throw new RuntimeException('Test dibatalkan: config ter-cache atau database bukan :memory: / *_test. Jalankan "php artisan optimize:clear" dulu.');
        }

        return $app;
    }

    private function usesDisposableDatabase(): bool
    {
        $connection = config('database.connections.'.config('database.default'));
        $database = (string) ($connection['database'] ?? '');

        return match ($connection['driver'] ?? null) {
            'sqlite' => $database === ':memory:',
            'mysql', 'mariadb' => str_ends_with($database, '_test'),
            default => false,
        };
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Memo static di SettingsService hidup selama proses PHPUnit.
        app(SettingsService::class)->forgetCache();
    }
}
