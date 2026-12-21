{{-- Disclaimer (semua halaman). $id = section_key, mis. "disclaimer" atau "visual-disclaimer". --}}
@props(['data', 'id' => 'disclaimer'])

@if ($data['is_active'])
    <section id="{{ $id }}" class="ca-section-sm">
        <div class="ca-container">
            <div class="ca-disclaimer">
                <x-icon name="info" size="24" />
                <div>
                    @if ($data['title'] ?? null)
                        <h2 class="ca-disclaimer__title">{{ $data['title'] }}</h2>
                    @endif
                    <p class="ca-disclaimer__text">{{ $data['text'] }}</p>
                </div>
            </div>
        </div>
    </section>
@endif
