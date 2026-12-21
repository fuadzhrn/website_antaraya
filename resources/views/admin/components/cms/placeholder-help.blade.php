{{-- Daftar placeholder yang bisa dipakai di semua field teks section. --}}
@props(['placeholders'])

<details class="ca-admin-placeholder-help">
    <summary>Placeholder angka kemitraan ({{ count($placeholders) }})</summary>
    <p class="ca-admin-field__helper">Tulis persis dengan kurung kurawal. Angkanya mengikuti Pengaturan Website yang sudah dipublikasikan.</p>
    <dl>
        @foreach ($placeholders as $key => $value)
            <div><dt><code>{{ '{'.$key.'}' }}</code></dt><dd>{{ $value }}</dd></div>
        @endforeach
    </dl>
</details>
