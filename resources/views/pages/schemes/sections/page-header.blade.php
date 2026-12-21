{{--
    Header "angka di depan". Label angka diisi admin di section
    partnership-structure; nilainya dari settings (SchemesPresenter).
    overlap: kartu kalkulator di bawahnya menindih tepi bawah header.
--}}
@if ($data['is_active'])
    <section id="page-header" @class(['ca-section-sm', 'ca-bg-navy', 'ca-schemes-header', 'ca-schemes-header--overlap' => $data['overlap']])>
        <div class="ca-container">
            <div class="ca-schemes-header__top">
                <x-section-heading tag="h1" theme="dark" :eyebrow="$data['eyebrow']" :title="$data['title']" :description="$data['subtitle']" />

                @if ($data['image'])
                    <x-illustration :image="$data['image']" sizes="(min-width: 960px) 400px, 100vw" eager />
                @endif
            </div>

            <div class="ca-schemes-header__figures">
                @foreach ($data['figures'] as $figure)
                    <x-stat-item :value="$figure['value']" :label="$figure['label']" />
                @endforeach
            </div>
        </div>
    </section>
@endif
