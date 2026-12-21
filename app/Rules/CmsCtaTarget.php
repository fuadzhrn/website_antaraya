<?php

namespace App\Rules;

use App\Services\CmsLinkService;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;

/** Target CTA harus cocok dengan `type` di grup field yang sama. */
class CmsCtaTarget implements DataAwareRule, ValidationRule
{
    /** @var array<string, mixed> */
    private array $data = [];

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $type = (string) Arr::get($this->data, preg_replace('/\.target$/', '.type', $attribute), '');

        if (! app(CmsLinkService::class)->isValidTarget($type, (string) $value)) {
            $fail($type === 'url'
                ? 'Alamat URL harus diawali http:// atau https://.'
                : 'Tujuan tombol tidak dikenal. Pilih dari daftar.');
        }
    }
}
