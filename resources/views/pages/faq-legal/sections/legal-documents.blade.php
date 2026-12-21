@if ($data['is_active'])
    <section id="legal-documents" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <ul class="ca-documents ca-list-reset">
                @foreach ($data['items'] as $item)
                    <li class="ca-documents__item">
                        <span class="ca-icon-chip ca-icon-chip--info"><x-icon name="file-text" size="24" /></span>
                        <div>
                            {{-- Hanya bila berkasnya terlampir dan bisa diperiksa pengunjung. --}}
                            @if ($item['file'])
                                <span class="ca-documents__badge"><x-icon name="badge-check" size="16" />Terverifikasi</span>
                            @endif
                            <h3 class="ca-card-title">{{ $item['name'] }}</h3>
                            @if ($item['number'])<p>Nomor: {{ $item['number'] }}</p>@endif
                            @if ($item['note'])<p>{{ $item['note'] }}</p>@endif
                            @if ($item['file'])
                                <a class="ca-documents__file" href="{{ $item['file']['url'] }}" target="_blank" rel="noopener">{{ $data['file_label'] }}<span class="ca-visually-hidden">: {{ $item['name'] }}</span> ({{ $item['file']['info'] }})</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
