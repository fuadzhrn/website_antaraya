<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SettingsService;
use App\Support\LongText;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Tahap 7: header keamanan, CSP, login admin, upload, sanitasi, production. */
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function admin(string $password = 'password-lama-123'): User
    {
        $admin = User::factory()->create(['username' => 'adminuji', 'password' => $password]);
        $admin->forceFill(['role' => 'admin', 'is_active' => true])->save();

        return $admin;
    }

    /** File sungguhan agar MIME dibaca dari isi file. */
    private function upload(string $name, string $content): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'uji');
        file_put_contents($path, $content);
        $this->beforeApplicationDestroyed(fn () => @unlink($path));

        return new UploadedFile($path, $name, null, null, true);
    }

    /** @return array<string, string> */
    private function csp(string $header): array
    {
        $directives = [];
        foreach (array_filter(array_map('trim', explode(';', $header))) as $directive) {
            [$name, $value] = array_pad(explode(' ', $directive, 2), 2, '');
            $directives[$name] = $value;
        }

        return $directives;
    }

    public function test_security_headers_on_public_admin_and_error_pages(): void
    {
        foreach (['/', '/skema-simulasi', '/admin/login', '/halaman-tidak-ada', '/robots.txt'] as $url) {
            $response = $this->get($url);
            $response->assertHeader('X-Content-Type-Options', 'nosniff')
                ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
                ->assertHeader('X-Frame-Options', 'DENY')
                ->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()')
                ->assertHeaderMissing('Strict-Transport-Security');

            $csp = $this->csp((string) $response->headers->get('Content-Security-Policy'));
            $this->assertSame("'self'", $csp['default-src'], $url);
            $this->assertSame("'none'", $csp['frame-ancestors'], $url);
            $this->assertSame("'self'", $csp['form-action'], $url);
            $this->assertSame("'self'", $csp['base-uri'], $url);
            $this->assertSame("'self'", $csp['font-src'], $url);
            $this->assertSame("'self' data:", $csp['img-src'], $url);
            $this->assertStringNotContainsString('unsafe', $csp['script-src'], $url);
        }

        $this->get('/admin/login')->assertHeader('Cache-Control', 'must-revalidate, no-cache, no-store, private');
    }

    public function test_hsts_only_in_production_over_https(): void
    {
        $this->app['env'] = 'production';
        $this->get('http://localhost/')->assertHeaderMissing('Strict-Transport-Security');
        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security', 'max-age=31536000');
    }

    public function test_every_inline_script_carries_the_request_nonce(): void
    {
        foreach (['/', '/skema-simulasi', '/faq-legalitas'] as $url) {
            $response = $this->get($url);
            preg_match("#'nonce-([^']+)'#", (string) $response->headers->get('Content-Security-Policy'), $nonce);
            $this->assertNotEmpty($nonce[1] ?? null);

            preg_match_all('#<script(?![^>]*\ssrc=)([^>]*)>#', $response->getContent(), $inline);
            $this->assertNotEmpty($inline[1], $url);
            foreach ($inline[1] as $attributes) {
                $this->assertStringContainsString('nonce="'.$nonce[1].'"', $attributes, $url);
            }
            // Tidak ada handler inline (onclick=…) yang akan diblokir CSP.
            $this->assertDoesNotMatchRegularExpression('#<[a-z][^>]*\son[a-z]+=#i', $response->getContent(), $url);
        }

        $first = $this->get('/')->headers->get('Content-Security-Policy');
        $this->assertNotSame($first, $this->get('/')->headers->get('Content-Security-Policy'));
    }

    public function test_analytics_domains_are_allowed_only_when_ids_are_filled(): void
    {
        $csp = $this->csp((string) $this->get('/')->headers->get('Content-Security-Policy'));
        $this->assertStringNotContainsString('googletagmanager', $csp['script-src']);

        foreach (['ga4_measurement_id' => 'G-AB12CD34EF', 'meta_pixel_id' => '123456789012345'] as $key => $value) {
            SiteSetting::query()->updateOrCreate(['group' => 'analytics', 'key' => $key], ['type' => 'text', 'value' => $value]);
        }
        app(SettingsService::class)->forgetCache();

        $csp = $this->csp((string) $this->get('/')->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('https://www.googletagmanager.com', $csp['script-src']);
        $this->assertStringContainsString('https://connect.facebook.net', $csp['script-src']);
        $this->assertStringContainsString('https://*.google-analytics.com', $csp['connect-src']);
        $this->assertStringContainsString('https://www.facebook.com', $csp['img-src']);
    }

    public function test_login_is_throttled_per_login_and_ip_with_generic_errors(): void
    {
        $this->admin();

        $this->post(route('admin.login.attempt'), ['login' => 'tidak-ada', 'password' => 'salah'])
            ->assertSessionHasErrors(['login' => 'Kredensial tidak valid atau akun tidak dapat digunakan.']);

        foreach (range(1, 4) as $attempt) {
            $this->post(route('admin.login.attempt'), ['login' => 'adminuji', 'password' => 'salah-'.$attempt])
                ->assertSessionHasErrors(['login' => 'Kredensial tidak valid atau akun tidak dapat digunakan.']);
        }
        $this->post(route('admin.login.attempt'), ['login' => 'adminuji', 'password' => 'salah-5']);

        // Percobaan ke-6 diblokir, walau password benar.
        $this->post(route('admin.login.attempt'), ['login' => 'adminuji', 'password' => 'password-lama-123'])
            ->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_session_cookie_is_secure_in_production(): void
    {
        $this->assertSame(120, config('session.lifetime'));
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));

        $config = require config_path('session.php');
        $this->assertFalse($config['secure']); // APP_ENV=testing, tanpa SESSION_SECURE_COOKIE

        $example = file_get_contents(base_path('.env.example'));
        foreach (['APP_ENV=production', 'APP_DEBUG=false', 'LOG_CHANNEL=daily', 'LOG_LEVEL=warning', 'SESSION_SECURE_COOKIE=true'] as $line) {
            $this->assertMatchesRegularExpression('/^'.preg_quote($line, '/').'$/m', $example);
        }
    }

    public function test_admin_password_command_changes_password_with_minimum_length(): void
    {
        $admin = $this->admin();

        $this->artisan('antaraya:admin-password', ['username' => 'adminuji'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'pendek')
            ->expectsQuestion('Ulangi password baru', 'pendek')
            ->assertFailed();
        $this->assertTrue(Hash::check('password-lama-123', $admin->fresh()->password));

        $this->artisan('antaraya:admin-password', ['username' => 'adminuji'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'password-baru-aman')
            ->expectsQuestion('Ulangi password baru', 'password-baru-lain')
            ->assertFailed();

        $this->artisan('antaraya:admin-password', ['username' => 'tidak-ada'])->assertFailed();

        $this->artisan('antaraya:admin-password', ['username' => 'adminuji'])
            ->expectsQuestion('Password baru (minimal 12 karakter)', 'password-baru-aman')
            ->expectsQuestion('Ulangi password baru', 'password-baru-aman')
            ->assertSuccessful();
        $this->assertTrue(Hash::check('password-baru-aman', $admin->fresh()->password));
    }

    public function test_media_upload_accepts_only_real_images_and_pdf_with_random_names(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        $rejected = [
            'logo.svg' => '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>',
            'shell.php' => '<?php echo 1;',
            'gambar.png' => '<?php echo 1;', // ekstensi gambar, isi PHP
            'shell.php.png' => '<?php echo 1;',
            'catatan.txt' => 'teks biasa',
            'halaman.html' => '<html><script>alert(1)</script></html>',
        ];

        foreach ($rejected as $name => $content) {
            $this->post(route('admin.media.store'), ['file' => $this->upload($name, $content), 'alt_text' => 'Uji'])
                ->assertSessionHasErrors('file');
        }
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->post(route('admin.media.store'), ['file' => $this->upload('Foto Saya.png', $png), 'alt_text' => 'Uji'])
            ->assertSessionHasNoErrors();
        $stored = Storage::disk('public')->allFiles();
        $this->assertCount(1, $stored);
        $this->assertMatchesRegularExpression('#^media/(.+/)?[0-9a-f-]{36}\.png$#', $stored[0]);
    }

    public function test_public_storage_folder_cannot_run_php(): void
    {
        $htaccess = file_get_contents(storage_path('app/public/.htaccess'));
        $this->assertStringContainsString('php_flag engine off', $htaccess);
        $this->assertMatchesRegularExpression('#<FilesMatch "[^"]*php[^"]*">\s*Require all denied#', $htaccess);
    }

    public function test_long_text_only_keeps_whitelisted_tags(): void
    {
        $html = (string) LongText::render("## Judul\n\n<script>alert(1)</script>\n\n![x](https://contoh.com/a.png)\n\n| a | b |\n|---|---|\n| 1 | 2 |\n\n[klik](javascript:alert(1)) **tebal**")['html'];

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<img', $html);
        $this->assertStringNotContainsString('<table', $html);
        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('<strong>tebal</strong>', $html);
        $this->assertStringContainsString('<h2 id="bagian-judul">', $html);
    }

    public function test_raw_blade_output_is_limited_to_reviewed_places(): void
    {
        $allowed = [
            'components/brand-icon.blade.php', // SVG dari file lokal public/assets/icons
            'components/icon.blade.php',
            'partials/seo-meta.blade.php', // JSON-LD, json_encode + JSON_HEX_TAG
            'sitemap/index.blade.php', // deklarasi XML konstan
        ];
        $found = [];

        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'), \FilesystemIterator::SKIP_DOTS));
        foreach ($files as $file) {
            if (str_contains(file_get_contents($file->getPathname()), '{!!')) {
                $found[] = str_replace('\\', '/', substr($file->getPathname(), strlen(resource_path('views')) + 1));
            }
        }
        sort($found);
        sort($allowed);

        $this->assertSame($allowed, $found);
    }

    public function test_styleguide_is_not_registered_in_production(): void
    {
        $this->app['env'] = 'production';
        $router = $this->app['router'];
        $router->setRoutes(new RouteCollection());
        Route::middleware('web')->group(base_path('routes/web.php'));
        $router->getRoutes()->refreshNameLookups();

        $this->assertFalse($router->has('styleguide'));
        $this->assertTrue($router->has('home'));
    }
}
