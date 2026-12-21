<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/**
 * Menu publik dari config('cms.navigation'). Halaman yang route-nya belum
 * ada dilewati, sehingga menu bertambah sendiri begitu halamannya dibuat.
 */
class PublicNavigation
{
    /**
     * @param 'main'|'legal' $menu
     * @return array<int, array{label: string, url: string, is_active: bool}>
     */
    public static function items(string $menu): array
    {
        $items = [];

        foreach (config("cms.navigation.{$menu}", []) as $routeName => $label) {
            if (! Route::has($routeName)) {
                continue;
            }

            $items[] = [
                'label' => $label,
                'url' => route($routeName),
                'is_active' => request()->routeIs($routeName),
            ];
        }

        return $items;
    }
}
