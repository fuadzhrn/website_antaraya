<?php

namespace App\Services;

use App\Support\WhatsAppNumber;

/**
 * JSON-LD (schema.org) untuk halaman publik, seluruhnya dari site settings
 * dan konten section yang sudah dirender (Tahap 6):
 * - semua halaman: Organization,
 * - selain Beranda: BreadcrumbList (Beranda > halaman),
 * - FAQ & Legalitas: FAQPage dari item FAQ yang tampil (jawaban teks polos).
 */
class StructuredDataService
{
    public function __construct(private readonly SettingsService $settings)
    {
    }

    /**
     * @param array<string, array<string, mixed>> $sections hasil presenter
     * @return list<array<string, mixed>>
     */
    public function forPage(string $slug, array $sections, string $canonical): array
    {
        $schemas = [$this->organization()];

        if ($slug !== 'home') {
            $schemas[] = $this->breadcrumb($slug, $canonical);
        }

        if ($slug === 'faq-legal' && ($faq = $this->faqPage($sections['faq'] ?? null)) !== null) {
            $schemas[] = $faq;
        }

        return $schemas;
    }

    /** @return array<string, mixed> */
    public function organization(): array
    {
        $phone = WhatsAppNumber::normalize($this->settings->get('contact.whatsapp'));
        $address = $this->settings->get('contact.address');
        $logo = $this->settings->mediaUrl('brand.logo_horizontal') ?? asset('assets/images/brand/logo-horizontal.png');
        $sameAs = array_values(array_filter(array_map(
            fn (string $network) => $this->settings->get("social.{$network}"),
            ['instagram', 'facebook', 'linkedin', 'youtube', 'tiktok'],
        )));

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $this->settings->get('brand.name', 'ANTARAYA'),
            'legalName' => $this->settings->get('footer.company'),
            'url' => $this->homeUrl(),
            'logo' => $this->absolute($logo),
            'telephone' => $phone ? '+'.$phone : null,
            'email' => $this->settings->get('contact.email'),
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $this->plain($address),
                'addressCountry' => 'ID',
            ] : null,
            'sameAs' => $sameAs ?: null,
        ], fn ($value) => $value !== null && $value !== '');
    }

    /** @return array<string, mixed> */
    private function breadcrumb(string $slug, string $canonical): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => config('cms.pages.home.name', 'Beranda'), 'item' => $this->homeUrl()],
                ['@type' => 'ListItem', 'position' => 2, 'name' => config("cms.pages.{$slug}.name"), 'item' => $canonical],
            ],
        ];
    }

    /**
     * @param array<string, mixed>|null $faq
     * @return array<string, mixed>|null
     */
    private function faqPage(?array $faq): ?array
    {
        if (! ($faq['is_active'] ?? false)) {
            return null;
        }

        $questions = [];

        foreach ($faq['items'] ?? [] as $item) {
            $question = $this->plain((string) ($item['question'] ?? ''));
            $answer = $this->plain((string) ($item['answer'] ?? ''));

            if ($question !== '' && $answer !== '') {
                $questions[] = [
                    '@type' => 'Question',
                    'name' => $question,
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $answer],
                ];
            }
        }

        return $questions === [] ? null : [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions,
        ];
    }

    private function homeUrl(): string
    {
        return rtrim((string) config('app.url'), '/').'/';
    }

    private function absolute(string $url): string
    {
        return preg_match('#^https?://#i', $url) ? $url : rtrim((string) config('app.url'), '/').'/'.ltrim($url, '/');
    }

    /** Teks polos satu baris: tanpa tag HTML, entity didekode, spasi dirapikan. */
    private function plain(string $text): string
    {
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }
}
