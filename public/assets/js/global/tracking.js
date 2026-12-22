/*
 * Tracking klik WhatsApp & pemakaian kalkulator (Tahap 5).
 *
 * Dimuat oleh partials/analytics hanya bila ID GA4 / Meta Pixel diisi di
 * Pengaturan Website dan aplikasi berjalan di production. ID dibaca dari
 * <script type="application/json" id="ca-analytics-config"> (tanpa script
 * inline). Semua pemanggilan aman bila gtag/fbq tidak ada (no-op).
 *
 * Event:
 * - GA4 `whatsapp_click` {source, audience} + Meta `Contact` {content_name}
 *   untuk setiap klik elemen [data-wa-source].
 * - GA4 `simulation_used` {kelas, jumlah_driver} sekali per page view, saat
 *   input kalkulator pertama kali diubah. Tanpa angka Rupiah.
 */
(function () {
    'use strict';

    var configElement = document.getElementById('ca-analytics-config');
    var config = {};

    if (configElement) {
        try {
            config = JSON.parse(configElement.textContent || '{}') || {};
        } catch (error) {
            config = {};
        }
    }

    function loadScript(src) {
        var script = document.createElement('script');
        script.async = true;
        script.src = src;
        document.head.appendChild(script);
    }

    if (typeof config.ga4 === 'string' && /^G-[A-Z0-9]+$/.test(config.ga4)) {
        window.dataLayer = window.dataLayer || [];
        if (typeof window.gtag !== 'function') {
            window.gtag = function () {
                window.dataLayer.push(arguments);
            };
        }
        window.gtag('js', new Date());
        window.gtag('config', config.ga4);
        loadScript('https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(config.ga4));
    }

    if (typeof config.metaPixel === 'string' && /^\d+$/.test(config.metaPixel) && typeof window.fbq !== 'function') {
        // Stub resmi Meta Pixel: antrekan panggilan sampai fbevents.js termuat.
        var fbq = function () {
            if (fbq.callMethod) {
                fbq.callMethod.apply(fbq, arguments);
            } else {
                fbq.queue.push(arguments);
            }
        };
        fbq.push = fbq;
        fbq.loaded = true;
        fbq.version = '2.0';
        fbq.queue = [];
        window.fbq = fbq;
        if (!window._fbq) {
            window._fbq = fbq;
        }
        loadScript('https://connect.facebook.net/en_US/fbevents.js');
        window.fbq('init', config.metaPixel);
        window.fbq('track', 'PageView');
    }

    function gaEvent(name, params) {
        if (typeof window.gtag !== 'function') {
            return;
        }
        try {
            window.gtag('event', name, params);
        } catch (error) {
            // Tracking tidak boleh mengganggu klik.
        }
    }

    function metaTrack(name, params) {
        if (typeof window.fbq !== 'function') {
            return;
        }
        try {
            window.fbq('track', name, params);
        } catch (error) {
            // Tracking tidak boleh mengganggu klik.
        }
    }

    document.addEventListener('click', function (event) {
        var element = event.target instanceof Element ? event.target.closest('[data-wa-source]') : null;

        if (!element) {
            return;
        }

        var source = element.getAttribute('data-wa-source') || '';

        gaEvent('whatsapp_click', {
            source: source,
            audience: element.getAttribute('data-wa-audience') || 'umum',
            transport_type: 'beacon'
        });
        metaTrack('Contact', { content_name: source });
    });

    var simulationSent = false;

    document.addEventListener('change', function (event) {
        if (simulationSent || !(event.target instanceof Element)) {
            return;
        }

        var calculator = event.target.closest('[data-calculator]');
        var form = calculator ? calculator.querySelector('form') : null;

        if (!form) {
            return;
        }

        simulationSent = true;

        var kelas = form.querySelector('input[name="kelas"]:checked');
        var driver = form.querySelector('input[name="driver"]');

        gaEvent('simulation_used', {
            kelas: kelas ? kelas.value : '',
            jumlah_driver: driver ? parseInt(driver.value, 10) || 0 : 0
        });
    });
})();
