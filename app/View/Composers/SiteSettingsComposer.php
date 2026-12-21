<?php

namespace App\View\Composers;

use App\Services\SettingsService;
use Illuminate\View\View;

/**
 * Shares global site settings with the public layout shell.
 *
 * Registered only on `layouts.app` (which @include's header/footer/
 * seo-meta directly, so they inherit this same data) and the contact-form
 * section (rendered from within the child page view, before @extends
 * resolves the parent layout — see AppServiceProvider::boot()).
 */
class SiteSettingsComposer
{
    public function __construct(private readonly SettingsService $settingsService)
    {
    }

    public function compose(View $view): void
    {
        $ogImage = $this->settingsService->getMedia('seo.og_image');

        $view->with([
            // null = seo-meta memakai gambar bawaan.
            'siteOgImage' => $ogImage?->url()
                ? ['url' => url($ogImage->url()), 'width' => $ogImage->width, 'height' => $ogImage->height]
                : null,
            'siteSettings' => $this->settingsService->all(),
            'siteLogoHorizontalUrl' => $this->settingsService->mediaUrl('brand.logo_horizontal'),
            'siteLogoHorizontalAlt' => $this->settingsService->mediaAlt('brand.logo_horizontal', 'Logo ANTARAYA'),
            'siteLogoOnDarkUrl' => $this->settingsService->mediaUrl('brand.logo_on_dark'),
            'siteLogoOnDarkAlt' => $this->settingsService->mediaAlt('brand.logo_on_dark', 'Logo ANTARAYA'),
            'siteFaviconUrl' => $this->settingsService->mediaUrl('brand.favicon'),
        ]);
    }
}
