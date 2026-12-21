{{--
    Halaman teks panjang (Syarat & Disclaimer, Kebijakan Privasi). Data dari
    App\Support\LongText. draftNote hanya diisi saat preview admin; slot
    tampil setelah isi (mis. daftar kontak).
--}}
@props(['data', 'draftNote' => null])

@if ($data['is_active'])
    <section id="content" class="ca-section-sm">
        <div class="ca-container">
            <div class="ca-long-text">
                @if ($draftNote)
                    <p class="ca-long-text__draft" role="note"><x-icon name="triangle-alert" size="24" /> <span>{{ $draftNote }}</span></p>
                @endif

                <x-section-heading tag="h1" :title="$data['title']" :description="$data['subtitle'] ?? null" />

                @if (count($data['toc']) > 1)
                    <nav class="ca-long-text__toc" aria-labelledby="long-text-toc">
                        <p id="long-text-toc" class="ca-long-text__toc-title">Daftar isi</p>
                        <ul class="ca-list-reset">
                            @foreach ($data['toc'] as $entry)
                                <li><a href="#{{ $entry['id'] }}">{{ $entry['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </nav>
                @endif

                <div class="ca-long-text__body">
                    {{ $data['html'] }}
                    {{ $slot }}
                </div>
            </div>
        </div>
    </section>
@endif
