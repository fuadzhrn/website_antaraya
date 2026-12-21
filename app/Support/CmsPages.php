<?php

namespace App\Support;

use App\Presenters\Pages\PagePresenter;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Menghubungkan slug di config/cms.php dengan kelas dan view-nya memakai
 * konvensi nama CLAUDE.md 5A. Halaman "sudah dibangun" bila presenter dan
 * Form Request-nya ada; hanya halaman itu yang bisa disunting & di-preview.
 */
class CmsPages
{
    public static function exists(string $slug): bool
    {
        return config("cms.pages.{$slug}") !== null;
    }

    public static function isBuilt(string $slug): bool
    {
        return self::exists($slug)
            && class_exists(self::presenterClass($slug))
            && class_exists(self::requestClass($slug));
    }

    public static function presenter(string $slug): PagePresenter
    {
        return app(self::presenterClass($slug));
    }

    /** @return class-string */
    public static function requestClass(string $slug): string
    {
        return 'App\\Http\\Requests\\Admin\\Pages\\Update'.Str::studly($slug).'SectionRequest';
    }

    /** URL publik, atau null bila route halaman belum didaftarkan. */
    public static function publicUrl(string $slug): ?string
    {
        $route = config("cms.pages.{$slug}.route_name");

        return $route !== null && Route::has($route) ? route($route) : null;
    }

    /** @return array{min: int, max: int} */
    public static function repeaterLimits(string $slug, string $sectionKey, string $field): array
    {
        return config("cms.pages.{$slug}.sections.{$sectionKey}.repeaters.{$field}");
    }

    /** @return class-string */
    private static function presenterClass(string $slug): string
    {
        return 'App\\Presenters\\Pages\\'.Str::studly($slug).'Presenter';
    }
}
