<section id="logos" class="ca-section ca-styleguide-section ca-bg-alt">
    <div class="ca-container">
        <x-section-heading
            eyebrow="Logo & favicon"
            title="Logo sesuai latarnya"
            description="logo-horizontal.png untuk latar putih (header 48px desktop / 40px mobile), logo-on-dark.png untuk latar navy (footer, sidebar admin)."
        />

        <div class="ca-logo-demo-grid">
            <figure class="ca-logo-demo">
                <div class="ca-logo-demo__canvas ca-bg-white">
                    <img src="{{ asset_v('assets/images/brand/logo-horizontal.png') }}" alt="Logo ANTARAYA (latar putih)" height="48">
                </div>
                <figcaption class="ca-logo-demo__caption">logo-horizontal.png · latar putih</figcaption>
            </figure>

            <figure class="ca-logo-demo">
                <div class="ca-logo-demo__canvas ca-bg-navy">
                    <img src="{{ asset_v('assets/images/brand/logo-on-dark.png') }}" alt="Logo ANTARAYA (latar navy)" height="48">
                </div>
                <figcaption class="ca-logo-demo__caption">logo-on-dark.png · latar navy (versi sementara)</figcaption>
            </figure>
        </div>

        <div class="ca-logo-demo-grid ca-logo-demo-grid--icons">
            <figure class="ca-logo-demo">
                <div class="ca-logo-demo__canvas ca-logo-demo__canvas--square ca-bg-white">
                    <img src="{{ asset_v('assets/images/brand/favicon.png') }}" alt="Favicon ANTARAYA" width="64" height="64">
                </div>
                <figcaption class="ca-logo-demo__caption">favicon.png · 512px</figcaption>
            </figure>

            <figure class="ca-logo-demo">
                <div class="ca-logo-demo__canvas ca-logo-demo__canvas--square ca-bg-white">
                    <img src="{{ asset_v('assets/images/brand/apple-touch-icon.png') }}" alt="Apple touch icon ANTARAYA" width="64" height="64">
                </div>
                <figcaption class="ca-logo-demo__caption">apple-touch-icon.png</figcaption>
            </figure>

            <figure class="ca-logo-demo">
                <div class="ca-logo-demo__canvas ca-logo-demo__canvas--square ca-bg-white">
                    <img src="{{ asset_v('favicon.ico') }}" alt="favicon.ico ANTARAYA" width="32" height="32">
                </div>
                <figcaption class="ca-logo-demo__caption">favicon.ico · tab browser</figcaption>
            </figure>
        </div>
    </div>
</section>
