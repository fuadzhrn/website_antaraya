<?php

namespace App\Services;

use Illuminate\Validation\Rule;

/**
 * Resolves a CMS CTA array (destination_type/route_name/anchor/external_url)
 * into a safe URL, or null if it shouldn't be rendered at all.
 *
 * This is the ONLY place admin-supplied link data is turned into an actual
 * href — route names and anchors are checked against config('cms-links'),
 * external URLs are restricted to http/https. Never call route() directly
 * with unvalidated admin input.
 *
 * WhatsApp CTAs carry `audience` (required) and `message` (optional) and
 * are resolved through WhatsAppLinkService. The type is read from `type`
 * (CLAUDE.md 5A) with `destination_type` as the older name; the remaining
 * 5A types (route/anchor/url) follow with the CMS refactor in Tahap 4.
 */
class CmsLinkService
{
    public const TYPES = ['internal', 'external', 'whatsapp', 'none'];

    public function __construct(private readonly WhatsAppLinkService $whatsApp)
    {
    }

    /**
     * Validation rules for one CTA field group, for use in Form Requests:
     * [...$links->rules('content.primary_cta')].
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(string $prefix, string $typeKey = 'type'): array
    {
        $type = "{$prefix}.{$typeKey}";

        return [
            "{$prefix}.label" => ["required_unless:{$type},none", 'nullable', 'string', 'max:60'],
            $type => ['required', Rule::in(self::TYPES)],
            "{$prefix}.route_name" => ["required_if:{$type},internal", 'nullable', Rule::in(config('cms-links.routes', []))],
            "{$prefix}.external_url" => ["required_if:{$type},external", 'nullable', 'url:http,https', 'max:500'],
            "{$prefix}.audience" => ["required_if:{$type},whatsapp", 'nullable', Rule::in(WhatsAppLinkService::AUDIENCES)],
            "{$prefix}.message" => ['nullable', 'string', 'max:'.WhatsAppLinkService::MESSAGE_MAX_LENGTH],
        ];
    }

    /**
     * WhatsApp CTAs additionally return type/audience/message, so the view
     * can render them with <x-whatsapp-button>.
     *
     * @param array<string, mixed>|null $cta
     * @return array{label: string, url: string, target: string, rel: ?string, type?: string, audience?: string, message?: ?string}|null
     */
    public function resolve(?array $cta): ?array
    {
        if (! $cta || ($cta['is_active'] ?? true) === false) {
            return null;
        }

        $label = trim((string) ($cta['label'] ?? ''));

        if ($label === '') {
            return null;
        }

        $type = $cta['type'] ?? $cta['destination_type'] ?? 'none';

        return match ($type) {
            'internal' => $this->resolveInternal($cta, $label),
            'external' => $this->resolveExternal($cta, $label),
            'whatsapp' => $this->resolveWhatsApp($cta, $label),
            default => null,
        };
    }

    /**
     * Null when the audience is missing/unknown or no WhatsApp number is set.
     *
     * @param array<string, mixed> $cta
     * @return array{label: string, url: string, target: string, rel: string, type: string, audience: string, message: ?string}|null
     */
    private function resolveWhatsApp(array $cta, string $label): ?array
    {
        $audience = $cta['audience'] ?? null;

        if (! in_array($audience, WhatsAppLinkService::AUDIENCES, true)) {
            return null;
        }

        $message = trim((string) ($cta['message'] ?? '')) ?: null;
        $url = $this->whatsApp->url($audience, $message);

        if ($url === null) {
            return null;
        }

        return [
            'label' => $label,
            'url' => $url,
            'target' => '_blank',
            'rel' => 'noopener',
            'type' => 'whatsapp',
            'audience' => $audience,
            'message' => $message,
        ];
    }

    /**
     * @param array<string, mixed> $cta
     * @return array{label: string, url: string, target: string, rel: ?string}|null
     */
    private function resolveInternal(array $cta, string $label): ?array
    {
        $routeName = $cta['route_name'] ?? null;
        $allowedRoutes = config('cms-links.routes', []);

        if (! $routeName || ! in_array($routeName, $allowedRoutes, true)) {
            return null;
        }

        $url = route($routeName);

        $anchor = trim((string) ($cta['anchor'] ?? ''));
        $allowedAnchors = config("cms-links.anchors.{$routeName}", []);

        if ($anchor !== '' && in_array($anchor, $allowedAnchors, true)) {
            $url .= '#'.$anchor;
        }

        return [
            'label' => $label,
            'url' => $url,
            'target' => '_self',
            'rel' => null,
        ];
    }

    /**
     * @param array<string, mixed> $cta
     * @return array{label: string, url: string, target: string, rel: ?string}|null
     */
    private function resolveExternal(array $cta, string $label): ?array
    {
        $url = trim((string) ($cta['external_url'] ?? ''));

        if ($url === '' || ! $this->isSafeExternalUrl($url)) {
            return null;
        }

        $openNewTab = (bool) ($cta['open_new_tab'] ?? false);

        return [
            'label' => $label,
            'url' => $url,
            'target' => $openNewTab ? '_blank' : '_self',
            'rel' => $openNewTab ? 'noopener noreferrer' : null,
        ];
    }

    private function isSafeExternalUrl(string $url): bool
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if (! in_array($scheme, ['http', 'https'], true)) {
            return false;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }
}
