<?php

namespace App\Services;

use App\Rules\CmsCtaTarget;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

/**
 * Resolves a CMS CTA into a safe URL, or null if it shouldn't be rendered.
 *
 * Shape (CLAUDE.md 5A): {label, type, target, audience?, message?}
 * - route    : target = route name                ("schemes")
 * - anchor   : target = "{route}#{section-key}"   ("schemes#calculator")
 *              or "#{section-key}" on the same page
 * - url      : target = http/https URL
 * - whatsapp : audience (required) + message (optional), no target
 *
 * This is the ONLY place admin-supplied link data is turned into an actual
 * href — routes and anchors are checked against config('cms-links'). A CTA
 * to a page that has no public route yet resolves to null.
 */
class CmsLinkService
{
    public const TYPES = ['route', 'anchor', 'whatsapp', 'url'];

    public function __construct(private readonly WhatsAppLinkService $whatsApp)
    {
    }

    /**
     * Validation rules for one CTA field group. An empty label is allowed
     * and simply hides the button.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(string $prefix): array
    {
        return [
            "{$prefix}.label" => ['nullable', 'string', 'max:60'],
            "{$prefix}.type" => ['required', Rule::in(self::TYPES)],
            "{$prefix}.target" => ["required_if:{$prefix}.type,route,anchor,url", 'nullable', 'string', 'max:500', new CmsCtaTarget()],
            "{$prefix}.audience" => ["required_if:{$prefix}.type,whatsapp", 'nullable', Rule::in(WhatsAppLinkService::AUDIENCES)],
            "{$prefix}.message" => ['nullable', 'string', 'max:'.WhatsAppLinkService::MESSAGE_MAX_LENGTH],
        ];
    }

    /**
     * @param array<string, mixed>|null $cta
     * @return array{label: string, type: string, url: string, target: string, rel: ?string, audience: ?string, message: ?string}|null
     */
    public function resolve(?array $cta): ?array
    {
        $label = trim((string) ($cta['label'] ?? ''));
        $type = $cta['type'] ?? null;

        if ($label === '' || ! in_array($type, self::TYPES, true)) {
            return null;
        }

        $target = trim((string) ($cta['target'] ?? ''));
        $audience = $cta['audience'] ?? null;
        $message = trim((string) ($cta['message'] ?? '')) ?: null;

        $url = match ($type) {
            'route' => $this->isAllowedRoute($target) && Route::has($target) ? route($target) : null,
            'anchor' => $this->anchorUrl($target),
            'url' => $this->isSafeExternalUrl($target) ? $target : null,
            'whatsapp' => in_array($audience, WhatsAppLinkService::AUDIENCES, true) ? $this->whatsApp->url($audience, $message) : null,
        };

        if ($url === null) {
            return null;
        }

        $newTab = in_array($type, ['url', 'whatsapp'], true);

        return [
            'label' => $label,
            'type' => $type,
            'url' => $url,
            'target' => $newTab ? '_blank' : '_self',
            'rel' => $newTab ? 'noopener' : null,
            'audience' => $type === 'whatsapp' ? $audience : null,
            'message' => $type === 'whatsapp' ? $message : null,
        ];
    }

    /** Dipakai CmsCtaTarget: apakah target sah untuk tipe ini? */
    public function isValidTarget(string $type, string $target): bool
    {
        return match ($type) {
            'route' => $this->isAllowedRoute($target),
            'anchor' => $this->parseAnchor($target) !== null,
            'url' => $this->isSafeExternalUrl($target),
            default => true,
        };
    }

    private function anchorUrl(string $target): ?string
    {
        $parsed = $this->parseAnchor($target);

        if ($parsed === null) {
            return null;
        }

        [$route, $anchor] = $parsed;

        if ($route === null) {
            return '#'.$anchor;
        }

        return Route::has($route) ? route($route).'#'.$anchor : null;
    }

    /** @return array{0: ?string, 1: string}|null */
    private function parseAnchor(string $target): ?array
    {
        [$route, $anchor] = [...explode('#', $target, 2), ''];
        $anchors = config('cms-links.anchors', []);

        if ($route === '') {
            return in_array($anchor, array_merge(...array_values($anchors)), true) ? [null, $anchor] : null;
        }

        return in_array($anchor, $anchors[$route] ?? [], true) ? [$route, $anchor] : null;
    }

    private function isAllowedRoute(string $route): bool
    {
        return in_array($route, config('cms-links.routes', []), true);
    }

    private function isSafeExternalUrl(string $url): bool
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
