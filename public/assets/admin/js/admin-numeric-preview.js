// Pratinjau format untuk <x-admin::cms.numeric-field>. Hanya menampilkan
// ulang angka yang diketik (Rp18.000.000, 26 hari, 35%) — tidak menghitung
// apa pun. Format harus sama dengan App\Services\SimulationFormatterService.
(function () {
    'use strict';

    var SUFFIXES = { days: 'hari', months: 'bulan', years: 'tahun', units: 'unit', drivers: 'driver' };

    function groupThousands(digits) {
        return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function format(raw, type) {
        var value = Number(raw);

        if (raw.trim() === '' || !Number.isFinite(value) || value < 0) {
            return null;
        }

        if (type === 'percentage') {
            var parts = value.toFixed(2).split('.');
            var decimals = parts[1].replace(/0+$/, '');

            return groupThousands(parts[0]) + (decimals ? ',' + decimals : '') + '%';
        }

        if (!Number.isInteger(value)) {
            return null;
        }

        var grouped = groupThousands(String(value));

        if (type === 'rupiah') {
            return 'Rp' + grouped;
        }

        return SUFFIXES[type] ? grouped + ' ' + SUFFIXES[type] : grouped;
    }

    document.querySelectorAll('[data-numeric-field]').forEach(function (field) {
        var input = field.querySelector('[data-numeric-input]');
        var preview = field.querySelector('[data-numeric-preview]');

        if (!input || !preview) {
            return;
        }

        var update = function () {
            preview.textContent = format(input.value, field.dataset.numericFormat) || field.dataset.numericEmpty;
        };

        input.addEventListener('input', update);
        update();
    });
})();
