{{-- Form berulang: CTA penutup. Aturan: PageSectionRequest::closingCtaRules(). --}}
@props(['content'])

<x-admin::cms.heading-fields :content="$content" />
<x-admin::cms.cta-fields name="cta" heading="Tombol" :cta="$content['cta'] ?? []" />
