<?php

namespace Tests\Unit;

use App\Models\User;
use App\Services\CmsLinkService;
use App\Services\SettingsService;
use App\Support\WhatsAppNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WhatsAppUrlTest extends TestCase
{
    use RefreshDatabase;

    /** @param array<string, mixed> $settings */
    private function settings(array $settings): void
    {
        app(SettingsService::class)->setMany($settings, User::factory()->create());
    }

    /** @return iterable<string, array{?string, ?string}> */
    public static function numbers(): iterable
    {
        yield '08 dengan strip' => ['0851-1377-6262', '6285113776262'];
        yield '08 polos' => ['085113776262', '6285113776262'];
        yield '+62 dengan spasi & strip' => ['+62 851-1377-6262', '6285113776262'];
        yield '62 polos' => ['6285113776262', '6285113776262'];
        yield '62 dengan spasi' => ['62 851 1377 6262', '6285113776262'];
        yield '0062' => ['0062 851 1377 6262', '6285113776262'];
        yield '+62 (0)' => ['+62 (0)851-1377-6262', '6285113776262'];
        yield 'tanpa awalan' => ['851 1377 6262', '6285113776262'];
        yield 'null' => [null, null];
        yield 'kosong' => ['', null];
        yield 'bukan angka' => ['hubungi kami', null];
        yield 'terlalu pendek' => ['0851', null];
        yield 'terlalu panjang' => ['0851137762620000000', null];
        yield 'telepon kantor' => ['021-5551234', null];
    }

    #[DataProvider('numbers')]
    public function test_number_normalization(?string $input, ?string $expected): void
    {
        $this->assertSame($expected, WhatsAppNumber::normalize($input));
    }

    /** @return iterable<string, array{string, string}> */
    public static function audiences(): iterable
    {
        yield 'mitra' => ['mitra', 'Halo ANTARAYA, saya tertarik menjadi Mitra armada motor listrik. Mohon informasi lebih lanjut.'];
        yield 'driver' => ['driver', 'Halo ANTARAYA, saya tertarik menjadi Driver motor listrik tanpa DP. Mohon informasi lebih lanjut.'];
        yield 'umum' => ['umum', 'Halo ANTARAYA, saya ingin konsultasi mengenai kemitraan motor listrik.'];
    }

    #[DataProvider('audiences')]
    public function test_default_message_per_audience(string $audience, string $message): void
    {
        $this->settings(['contact.whatsapp' => '0851-1377-6262']);

        $this->assertSame('https://wa.me/6285113776262?text='.rawurlencode($message), whatsapp_url($audience));
    }

    public function test_message_is_encoded_and_placeholders_are_replaced_without_html_escaping(): void
    {
        $this->settings(['contact.whatsapp' => '0851-1377-6262']);

        $url = whatsapp_url('mitra', "Biaya {biaya_kemitraan} & DP?\nTerima kasih #1 100% \"oke\"");

        $this->assertSame(
            'https://wa.me/6285113776262?text=Biaya%20Rp18.000.000%20%26%20DP%3F%0ATerima%20kasih%20%231%20100%25%20%22oke%22',
            $url,
        );
    }

    public function test_message_from_settings_is_used_and_empty_falls_back_to_default(): void
    {
        $this->settings(['contact.whatsapp' => '085113776262', 'whatsapp.message_mitra' => 'Info {kuota_unit}', 'whatsapp.message_umum' => null]);

        $this->assertStringEndsWith('?text=Info%2050%20unit', whatsapp_url('mitra'));
        $this->assertStringContainsString('saya%20ingin%20konsultasi', whatsapp_url('umum'));
        $this->assertStringContainsString('saya%20ingin%20konsultasi', whatsapp_url('umum', '   '));
    }

    public function test_unknown_audience_throws(): void
    {
        $this->expectException(InvalidArgumentException::class);
        whatsapp_url('investor');
    }

    public function test_component_renders_the_required_attributes(): void
    {
        $this->settings(['contact.whatsapp' => '0851-1377-6262']);

        $html = Blade::render('<x-whatsapp-button audience="driver" source="home.hero" variant="secondary-on-dark" class="tambahan">Tanya <b>Driver</b></x-whatsapp-button>');

        foreach (['href="https://wa.me/6285113776262?text=Halo%20ANTARAYA', 'target="_blank"', 'rel="noopener"', 'data-wa-source="home.hero"', 'ca-btn--secondary-on-dark', 'tambahan', 'ca-icon--brand', 'Tanya <b>Driver</b>'] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
    }

    public function test_component_renders_nothing_in_production_but_warns_locally_without_a_number(): void
    {
        $template = '<x-whatsapp-button audience="mitra" source="global.header">Konsultasi</x-whatsapp-button>';

        foreach ([null, 'bukan nomor'] as $number) {
            $this->settings(['contact.whatsapp' => $number]);
            $this->assertSame('', whatsapp_url('mitra'));

            $this->app['env'] = 'production';
            $this->assertSame('', trim(Blade::render($template)));

            $this->app['env'] = 'local';
            $this->assertStringContainsString('nomor WhatsApp kosong atau tidak valid', Blade::render($template));

            $this->app['env'] = 'testing';
        }
    }

    public function test_cms_whatsapp_cta_is_resolved(): void
    {
        $this->settings(['contact.whatsapp' => '0851-1377-6262']);
        $links = app(CmsLinkService::class);

        $cta = $links->resolve(['label' => 'Konsultasi', 'type' => 'whatsapp', 'audience' => 'mitra', 'message' => 'Halo {kuota_unit}']);

        $this->assertSame(['https://wa.me/6285113776262?text=Halo%2050%20unit', '_blank', 'noopener', 'whatsapp', 'mitra', 'Halo {kuota_unit}'], [
            $cta['url'], $cta['target'], $cta['rel'], $cta['type'], $cta['audience'], $cta['message'],
        ]);

        $this->assertNotNull($links->resolve(['label' => 'A', 'destination_type' => 'whatsapp', 'audience' => 'umum']));
        $this->assertNull($links->resolve(['label' => 'A', 'type' => 'whatsapp']));
        $this->assertNull($links->resolve(['label' => 'A', 'type' => 'whatsapp', 'audience' => 'investor']));

        $this->settings(['contact.whatsapp' => null]);
        $this->assertNull($links->resolve(['label' => 'A', 'type' => 'whatsapp', 'audience' => 'umum']));
    }

    public function test_existing_cms_link_types_still_work(): void
    {
        $links = app(CmsLinkService::class);

        $this->assertSame(route('home'), $links->resolve(['label' => 'A', 'destination_type' => 'internal', 'route_name' => 'home'])['url']);
        $this->assertSame('https://contoh.test', $links->resolve(['label' => 'A', 'destination_type' => 'external', 'external_url' => 'https://contoh.test'])['url']);
        $this->assertNull($links->resolve(['label' => 'A', 'destination_type' => 'external', 'external_url' => 'javascript:alert(1)']));
    }

    public function test_cms_cta_validation_rules(): void
    {
        $rules = app(CmsLinkService::class)->rules('cta');
        $errors = fn (array $cta) => array_keys(Validator::make(['cta' => $cta], $rules)->errors()->toArray());

        $this->assertSame([], $errors(['label' => 'A', 'type' => 'whatsapp', 'audience' => 'driver']));
        $this->assertSame([], $errors(['type' => 'none']));
        $this->assertSame(['cta.audience'], $errors(['label' => 'A', 'type' => 'whatsapp']));
        $this->assertSame(['cta.audience'], $errors(['label' => 'A', 'type' => 'whatsapp', 'audience' => 'investor']));
        $this->assertSame(['cta.message'], $errors(['label' => 'A', 'type' => 'whatsapp', 'audience' => 'umum', 'message' => str_repeat('a', 501)]));
        $this->assertSame(['cta.type'], $errors(['label' => 'A', 'type' => 'telepon']));
    }
}
