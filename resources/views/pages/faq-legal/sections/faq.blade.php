@if ($data['is_active'])
    <section id="faq" class="ca-section">
        <div class="ca-container">
            <x-section-heading :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

            <div class="ca-faq" data-accordion>
                @foreach ($data['items'] as $item)
                    <x-faq-item :id="'faq-'.$loop->iteration" :question="$item['question']">{{ $item['answer'] }}</x-faq-item>
                @endforeach
            </div>
        </div>
    </section>
@endif
