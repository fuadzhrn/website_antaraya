{{-- Header "showroom": judul di tengah, chip kelas sebagai anchor, motor di atas jalan. --}}
@if ($data['is_active'])
    <section id="page-header" class="ca-fleet-header">
        <div class="ca-container">
            <x-section-heading tag="h1" align="center" :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            @if ($data['chips'])
                <nav class="ca-fleet-header__chips" aria-label="Kelas motor">
                    @foreach ($data['chips'] as $id => $label)
                        <a href="#{{ $id }}">{{ $label }}</a>
                    @endforeach
                </nav>
            @endif
        </div>

        <figure class="ca-fleet-header__scene">
            <x-road class="ca-fleet-header__road" />
            @if ($data['image'])
                <img class="ca-fleet-header__motor" src="{{ $data['image']['src'] }}" alt="{{ $data['image']['alt'] }}" width="{{ $data['image']['width'] }}" height="{{ $data['image']['height'] }}" fetchpriority="high">
                <figcaption class="ca-illustration-tag">Ilustrasi</figcaption>
            @endif
        </figure>
    </section>
@endif
