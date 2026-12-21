@if ($data['is_active'])
    <section id="faq" class="ca-section">
        {{-- Desktop: kartu bantuan (menempel) di kiri, accordion di kanan. HP: kartu di bawah accordion. --}}
        <div class="ca-container ca-help">
            <div class="ca-help__main">
                <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

                <div class="ca-faq" data-accordion>
                    @foreach ($data['items'] as $item)
                        <x-faq-item :id="'faq-'.$loop->iteration" :question="$item['question']">{{ $item['answer'] }}</x-faq-item>
                    @endforeach
                </div>
            </div>

            @if (whatsapp_url('umum'))
                <aside class="ca-help__card ca-on-dark" aria-labelledby="faq-help-title">
                    <h2 id="faq-help-title" class="ca-card-title">Masih ada pertanyaan?</h2>
                    <p>Tim ANTARAYA siap membantu menjelaskan kemitraan maupun motor untuk driver lewat WhatsApp.</p>
                    <x-whatsapp-button audience="umum" source="faq-legal.help">Tanya via WhatsApp</x-whatsapp-button>
                </aside>
            @endif
        </div>
    </section>
@endif
