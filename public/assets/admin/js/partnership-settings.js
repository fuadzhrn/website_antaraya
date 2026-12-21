// Form draft kemitraan: selama ada ketikan yang belum disimpan sebagai
// draft, tombol Publikasikan dimatikan — yang dipublikasikan selalu draft
// TERSIMPAN, bukan isi form yang sedang terbuka.
(function () {
    'use strict';

    var form = document.querySelector('[data-partnership-form]');
    var status = document.querySelector('[data-partnership-status]');

    if (!form || !status) {
        return;
    }

    var publish = document.querySelector('[data-confirm-dialog-open="partnership-publish"]');

    var markChanged = function () {
        status.hidden = false;

        if (publish) {
            publish.disabled = true;
        }
    };

    form.addEventListener('input', markChanged);
    form.addEventListener('change', markChanged);
})();
