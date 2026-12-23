<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\ProductionSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Tahap 8A: seeder production, admin dari CLI, backup, scheduler, kompatibilitas MySQL. */
class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_production_seeder_creates_structure_settings_and_media_without_users(): void
    {
        Storage::fake('public');

        $this->seed(ProductionSeeder::class);

        $this->assertSame(0, User::count());
        $this->assertSame(count(config('cms.pages')), Page::count());
        $this->assertGreaterThan(30, PageSection::count());
        $this->assertSame('0851-1377-6262', SiteSetting::where('group', 'contact')->where('key', 'whatsapp')->value('value'));
        $this->assertSame('18000000', (string) SiteSetting::where('group', 'partnership')->where('key', 'biaya_kemitraan')->value('value'));
        $this->assertGreaterThan(0, Media::count());

        // Aman dijalankan ulang.
        $media = Media::count();
        $this->seed(ProductionSeeder::class);
        $this->assertSame($media, Media::count());
        $this->get('/')->assertOk();
    }

    public function test_create_admin_command_creates_an_active_admin(): void
    {
        $this->artisan('antaraya:create-admin')
            ->expectsQuestion('Nama lengkap', 'Admin Antaraya')
            ->expectsQuestion('Username (huruf, angka, - atau _)', 'admin-antaraya')
            ->expectsQuestion('Email', 'Admin@Example.com')
            ->expectsQuestion('Password (minimal 12 karakter)', 'kata-sandi-panjang-1')
            ->expectsQuestion('Ulangi password', 'kata-sandi-panjang-1')
            ->assertSuccessful();

        $user = User::firstOrFail();
        $this->assertSame(['admin-antaraya', 'admin@example.com', 'admin', true], [$user->username, $user->email, $user->role, $user->is_active]);
        $this->assertTrue(Hash::check('kata-sandi-panjang-1', $user->password));
    }

    public function test_create_admin_command_rejects_short_password_and_duplicates(): void
    {
        $this->artisan('antaraya:create-admin')
            ->expectsQuestion('Nama lengkap', 'Admin')
            ->expectsQuestion('Username (huruf, angka, - atau _)', 'admin')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Password (minimal 12 karakter)', 'pendek')
            ->expectsQuestion('Ulangi password', 'pendek')
            ->assertFailed();

        User::factory()->create(['username' => 'admin', 'email' => 'admin@example.com']);

        $this->artisan('antaraya:create-admin')
            ->expectsQuestion('Nama lengkap', 'Admin')
            ->expectsQuestion('Username (huruf, angka, - atau _)', 'admin')
            ->expectsQuestion('Email', 'admin@example.com')
            ->expectsQuestion('Password (minimal 12 karakter)', 'kata-sandi-panjang-1')
            ->expectsQuestion('Ulangi password', 'kata-sandi-panjang-1')
            ->assertFailed();

        $this->assertSame(1, User::count());
    }

    public function test_scheduler_only_runs_backup_and_log_cleanup(): void
    {
        $events = collect(app(Schedule::class)->events());
        $commands = $events->map(fn ($event) => trim(preg_replace('/^.*artisan["\']?\s+/', '', $event->command)))->sort()->values()->all();

        $this->assertSame(['antaraya:backup', 'antaraya:prune-logs'], $commands);

        $backup = $events->first(fn ($event) => str_contains($event->command, 'antaraya:backup'));
        $this->assertSame('0 2 * * *', $backup->expression);
        $this->assertSame('Asia/Jakarta', $backup->timezone);
    }

    public function test_prune_logs_deletes_only_old_log_files(): void
    {
        $old = storage_path('logs/uji-prune-lama.log');
        $new = storage_path('logs/uji-prune-baru.log');
        File::put($old, 'lama');
        File::put($new, 'baru');
        touch($old, now()->subDays(30)->getTimestamp());
        $this->beforeApplicationDestroyed(fn () => File::delete([$old, $new]));

        $this->artisan('antaraya:prune-logs')->assertSuccessful();

        $this->assertFileDoesNotExist($old);
        $this->assertFileExists($new);
    }

    public function test_no_queued_jobs_so_sync_queue_is_enough(): void
    {
        $this->assertDirectoryDoesNotExist(app_path('Jobs'));
        $this->assertStringContainsString("\nQUEUE_CONNECTION=sync\n", File::get(base_path('.env.example')));
    }

    /** MySQL strict menolak string > VARCHAR(255); SQLite tidak. */
    public function test_long_upload_names_and_four_byte_characters_are_stored(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();

        $this->actingAs($admin)
            ->post(route('admin.media.store'), [
                'file' => UploadedFile::fake()->image(str_repeat('n', 300).'.png', 20, 20),
                'alt_text' => 'Motor listrik ⚡ 🛵',
            ])
            ->assertSessionHasNoErrors();

        $media = Media::firstOrFail();
        $this->assertSame(255, mb_strlen($media->original_name));
        $this->assertSame('Motor listrik ⚡ 🛵', $media->fresh()->alt_text);
    }
}
