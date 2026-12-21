@if ($data['is_active'])
    <section id="driver-earnings" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            {{-- Satu tabel; di HP setiap baris menjadi kartu lewat CSS (data-label). --}}
            <table class="ca-earnings">
                <thead>
                    <tr>
                        <th scope="col">{{ $data['class_label'] }}</th>
                        <th scope="col">{{ $data['deposit_label'] }}</th>
                        <th scope="col">{{ $data['gross_label'] }}</th>
                        <th scope="col">{{ $data['net_label'] }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['rows'] as $row)
                        <tr>
                            <th scope="row">{{ $row['class_name'] }}</th>
                            <td data-label="{{ $data['deposit_label'] }}">{{ $row['deposit'] }}</td>
                            <td data-label="{{ $data['gross_label'] }}">{{ $row['gross'] }}</td>
                            <td data-label="{{ $data['net_label'] }}" class="ca-earnings__net">{{ $row['net'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="ca-disclaimer-text ca-mt-4">{{ $data['note'] }}</p>
        </div>
    </section>
@endif
