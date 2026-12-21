<?php

namespace App\Http\Requests\Admin\Pages;

use App\Services\CmsLinkService;
use App\Support\CmsPages;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Dasar validasi section semua halaman. Kelas turunan
 * (Update{Slug}SectionRequest) cukup mengembalikan aturan tiap section_key
 * lewat sectionRules(), memakai pembantu di bawah untuk field standar.
 *
 * Input: is_active + content[...]. Semua kunci aturan ditulis relatif
 * terhadap "content".
 */
abstract class PageSectionRequest extends FormRequest
{
    private const LABELS = [
        'eyebrow' => 'Teks kecil di atas judul', 'title' => 'Judul', 'subtitle' => 'Sub-judul', 'label' => 'Label tombol',
        'type' => 'Jenis tombol', 'target' => 'Tujuan tombol', 'audience' => 'Audiens WhatsApp', 'message' => 'Pesan WhatsApp',
        'media_id' => 'Gambar', 'alt' => 'Teks alternatif gambar', 'text' => 'Teks', 'icon' => 'Ikon', 'name' => 'Nama',
        'aspect' => 'Aspek', 'petrol' => 'Motor bensin', 'electric' => 'Motor listrik', 'note' => 'Catatan',
        'class' => 'Kelas motor', 'example' => 'Contoh merek', 'vision' => 'Visi ekosistem', 'question' => 'Pertanyaan',
        'answer' => 'Jawaban', 'number' => 'Nomor dokumen', 'file_media_id' => 'File', 'body' => 'Isi',
    ];

    abstract protected function slug(): string;

    /**
     * Aturan untuk section yang sedang disimpan (match atas sectionKey()).
     *
     * @return array<string, array<int, mixed>> field => aturan; kosong = section tidak dikenal
     */
    abstract protected function sectionRules(): array;

    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $rules = $this->sectionRules() ?: throw new NotFoundHttpException();

        return [
            'is_active' => ['required', 'boolean'],
            'content' => ['required', 'array'],
            ...collect($rules)->mapWithKeys(fn (array $rule, string $field) => ["content.{$field}" => $rule])->all(),
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return collect(array_keys($this->rules()))
            ->mapWithKeys(function (string $key) {
                $field = str($key)->afterLast('.')->toString();

                return [$key => self::LABELS[$field] ?? str($field)->replace('_', ' ')->ucfirst()->toString()];
            })
            ->put('content.items', 'Daftar')
            ->all();
    }

    /** @return array<string, mixed> isi section yang sudah tervalidasi */
    public function sectionContent(): array
    {
        return $this->validated('content');
    }

    /**
     * Daftar (repeater) yang dikosongkan tidak mengirim apa pun; jadikan
     * array kosong. Urutan item = urutan di form.
     */
    protected function prepareForValidation(): void
    {
        $content = $this->input('content');

        if (! is_array($content)) {
            return;
        }

        foreach (array_keys($this->repeaters()) as $field) {
            $content[$field] = is_array($content[$field] ?? null) ? array_values($content[$field]) : [];
        }

        $this->merge(['content' => $content]);
    }

    /** @return array<string, array<int, mixed>> */
    protected function headingRules(bool $titleRequired = true): array
    {
        return [
            'eyebrow' => ['nullable', 'string', 'max:80'],
            'title' => [$titleRequired ? 'required' : 'nullable', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:500'],
        ];
    }

    /** @return array<string, array<int, mixed>> */
    protected function ctaRules(string $field): array
    {
        // required_if butuh path lengkap; kunci aturannya tetap relatif.
        return collect(app(CmsLinkService::class)->rules("content.{$field}"))
            ->mapWithKeys(fn (array $rule, string $key) => [substr($key, strlen('content.')) => $rule])
            ->all();
    }

    /** @return array<string, array<int, mixed>> */
    protected function imageRules(string $field): array
    {
        return [
            "{$field}.media_id" => ['nullable', 'integer', 'exists:media,id'],
            "{$field}.alt" => ['nullable', 'string', 'max:255'],
            // Gambar bawaan, dibawa ulang oleh input tersembunyi (bukan diketik admin).
            "{$field}.path" => ['nullable', 'string', 'regex:#^assets/images/[a-z0-9_-]+/[a-z0-9_-]+\.(webp|png)$#'],
        ];
    }

    /**
     * Batas jumlah item diambil dari config/cms.php.
     *
     * @param array<string, array<int, mixed>> $itemRules
     * @return array<string, array<int, mixed>>
     */
    protected function repeaterRules(string $field, array $itemRules): array
    {
        ['min' => $min, 'max' => $max] = CmsPages::repeaterLimits($this->slug(), $this->sectionKey(), $field);

        return [
            $field => ['present', 'array', "min:{$min}", "max:{$max}"],
            "{$field}.*" => ['array'],
            ...collect($itemRules)->mapWithKeys(fn (array $rule, string $key) => ["{$field}.*.{$key}" => $rule])->all(),
        ];
    }

    /** @return array<int, mixed> */
    protected function iconRule(): array
    {
        return ['required', Rule::in(array_keys(config('cms.icons')))];
    }

    /** @return array<string, array<int, mixed>> */
    protected function pageHeaderRules(): array
    {
        return [...$this->headingRules(), ...$this->imageRules('image')];
    }

    /** @return array<string, array<int, mixed>> */
    protected function closingCtaRules(): array
    {
        return [...$this->headingRules(), ...$this->ctaRules('cta')];
    }

    /** @return array<string, array<int, mixed>> */
    protected function disclaimerRules(): array
    {
        return ['title' => ['nullable', 'string', 'max:160'], 'text' => ['required', 'string', 'max:3000']];
    }

    /** @return array<string, array<int, mixed>> isi halaman teks panjang (Markdown, App\Support\LongText) */
    protected function longTextRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:20000'],
        ];
    }

    protected function sectionKey(): string
    {
        return (string) $this->route('sectionKey');
    }

    /** @return array<string, mixed> */
    private function repeaters(): array
    {
        return config("cms.pages.{$this->slug()}.sections.{$this->sectionKey()}.repeaters", []);
    }
}
