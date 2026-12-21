@if ($data['is_active'])
    <section id="why-electric" class="ca-section ca-bg-alt">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-comparison-layout">
                @if ($data['image'])
                    <x-illustration :image="$data['image']" sizes="(min-width: 1100px) 420px, (min-width: 640px) 600px, 100vw" />
                @endif

                {{-- Satu tabel; di HP setiap baris menjadi kartu lewat CSS (data-label). --}}
                <table class="ca-comparison">
                    <thead>
                        <tr>
                            <th scope="col"><span class="ca-visually-hidden">Aspek</span></th>
                            <th scope="col">{{ $data['petrol_label'] }}</th>
                            <th scope="col" class="ca-comparison__electric">{{ $data['electric_label'] }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['rows'] as $row)
                            <tr>
                                <th scope="row">{{ $row['aspect'] }}</th>
                                <td data-label="{{ $data['petrol_label'] }}">{{ $row['petrol'] }}</td>
                                <td data-label="{{ $data['electric_label'] }}" class="ca-comparison__electric">{{ $row['electric'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($data['note'])
                <p class="ca-disclaimer-text ca-mt-4">{{ $data['note'] }}</p>
            @endif
        </div>
    </section>
@endif
