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
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        if ($app->configurationIsCached() || config('database.connections.'.config('database.default').'.database') !== ':memory:') {
            throw new RuntimeException('Test dibatalkan: config ter-cache atau database bukan :memory:. Jalankan "php artisan optimize:clear" dulu.');
        }

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Memo static di SettingsService hidup selama proses PHPUnit.
        app(SettingsService::class)->forgetCache();
    }
}
