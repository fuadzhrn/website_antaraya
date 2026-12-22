<?php

namespace App\Providers;

use App\Models\Media;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\SiteSetting;
use App\Services\PartnershipTextService;
use App\Services\PublicPageCache;
use App\View\Composers\SiteSettingsComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Satu instance per request: placeholder tak dikenal cukup sekali di log.
        $this->app->scoped(PartnershipTextService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Admin components render as <x-admin::name>, kept out of the
        // public site's resources/views/components namespace.
        Blade::anonymousComponentPath(resource_path('views/admin/components'), 'admin');

        // layouts.app @include's header/footer/seo-meta directly, so they
        // inherit this same shared data without needing their own composer.
        // A page section that reads site settings before @extends resolves
        // layouts.app (e.g. a future contact form) must be added here too.
        View::composer(
            ['layouts.app', 'pages.*'],
            SiteSettingsComposer::class,
        );

        // Cache halaman publik (PublicPageCache) dibuang setiap kali konten,
        // SEO, settings, atau media berubah: publish, pulihkan revisi, seeder.
        foreach ([Page::class, PageSection::class, SiteSetting::class, Media::class] as $model) {
            $model::saved(fn () => app(PublicPageCache::class)->flush());
            $model::deleted(fn () => app(PublicPageCache::class)->flush());
        }

        // Tidak dipakai sejak versi motor listrik (website tanpa formulir).
        // Keyed by IP only (never by message content/WhatsApp — see
        // config/contact-form.php for the tunable limit itself).
        RateLimiter::for('contact-form', function (Request $request) {
            $maxAttempts = (int) config('contact-form.rate_limit.max_attempts', 5);
            $decayMinutes = (int) config('contact-form.rate_limit.decay_minutes', 10);

            return Limit::perMinutes($decayMinutes, $maxAttempts)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return back()
                        ->withInput($request->except(['website', 'form_token', '_token']))
                        ->with('contact_error', 'Terlalu banyak permintaan konsultasi. Silakan coba kembali beberapa saat lagi.');
                });
        });
    }
}
