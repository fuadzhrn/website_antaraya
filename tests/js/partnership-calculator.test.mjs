// npm run test:js — memakai fixture yang SAMA dengan
// tests/Unit/PartnershipCalculatorTest.php, sehingga hasil JS = hasil PHP.
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import { test } from 'node:test';

import { createPartnershipCalculator } from '../../public/assets/js/pages/schemes/partnership-calculator.js';

const fixture = JSON.parse(readFileSync(new URL('../Fixtures/partnership-cases.json', import.meta.url), 'utf8'));

for (const { name, settings, input, expected, error } of fixture.cases) {
    test(name, () => {
        const calculate = () =>
            createPartnershipCalculator({ ...fixture.settings, ...settings }).calculate(
                input.kelas,
                input.setoran_harian,
                input.jumlah_driver_aktif,
            );

        if (error) {
            assert.throws(calculate, { name: 'PartnershipCalculationError', reason: error });

            return;
        }

        const result = calculate();

        assert.deepStrictEqual(result, expected);
        // Urutan & nama key juga harus sama dengan PHP.
        assert.deepStrictEqual(Object.keys(result), Object.keys(expected));
    });
}
