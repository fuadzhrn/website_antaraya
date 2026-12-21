// Editor section CMS: repeater (tambah/hapus/urutkan), field CTA menurut
// jenisnya, dan penanda perubahan yang belum disimpan. Semua penyimpanan
// tetap lewat submit form biasa; validasi di server.
(function () {
    'use strict';

    var form = document.querySelector('[data-section-form]');

    if (!form) {
        return;
    }

    var ATTRIBUTES = ['name', 'id', 'for', 'aria-describedby'];

    function markChanged() {
        form.dispatchEvent(new Event('change', { bubbles: true }));
    }

    /* --- Repeater ------------------------------------------------------- */

    // Samakan nomor pada name/id dengan posisi item, mis. content[items][2][title].
    function renumber(repeater) {
        var field = repeater.dataset.repeater;
        var items = repeater.querySelectorAll('[data-repeater-item]');
        var min = Number(repeater.dataset.min);
        var bracket = new RegExp('^content\\[' + field + '\\]\\[[^\\]]+\\]');
        var dotted = new RegExp('content\\.' + field + '\\.[^.\\s]+', 'g');

        items.forEach(function (item, index) {
            item.querySelector('[data-repeater-number]').textContent = 'Item ' + (index + 1);
            item.querySelector('[data-repeater-move="-1"]').disabled = index === 0;
            item.querySelector('[data-repeater-move="1"]').disabled = index === items.length - 1;
            item.querySelector('[data-repeater-remove]').disabled = items.length <= min;

            ATTRIBUTES.forEach(function (attribute) {
                item.querySelectorAll('[' + attribute + ']').forEach(function (element) {
                    element.setAttribute(attribute, element.getAttribute(attribute)
                        .replace(bracket, 'content[' + field + '][' + index + ']')
                        .replace(dotted, 'content.' + field + '.' + index));
                });
            });
        });

        repeater.querySelector('[data-repeater-add]').disabled = items.length >= Number(repeater.dataset.max);
    }

    form.querySelectorAll('[data-repeater]').forEach(renumber);

    form.addEventListener('click', function (event) {
        var repeater = event.target.closest('[data-repeater]');

        if (!repeater) {
            return;
        }

        var list = repeater.querySelector('[data-repeater-list]');
        var item = event.target.closest('[data-repeater-item]');
        var move = event.target.closest('[data-repeater-move]');

        if (event.target.closest('[data-repeater-add]')) {
            list.appendChild(repeater.querySelector('[data-repeater-template]').content.cloneNode(true));
            renumber(repeater);

            var added = list.lastElementChild;
            syncAllCta(added);
            added.querySelector('input:not([type="hidden"]), select, textarea').focus();
        } else if (item && event.target.closest('[data-repeater-remove]')) {
            item.remove();
            renumber(repeater);
        } else if (item && move) {
            if (move.dataset.repeaterMove === '-1' && item.previousElementSibling) {
                list.insertBefore(item, item.previousElementSibling);
            } else if (move.dataset.repeaterMove === '1' && item.nextElementSibling) {
                list.insertBefore(item.nextElementSibling, item);
            }

            renumber(repeater);

            var focusTarget = move.disabled ? item.querySelector('[data-repeater-move]:not(:disabled)') : move;
            if (focusTarget) {
                focusTarget.focus();
            }
        } else {
            return;
        }

        markChanged();
    });

    /* --- CTA: hanya grup sesuai jenis yang aktif & terkirim -------------- */

    function syncCta(select) {
        select.closest('[data-cta-fields]').querySelectorAll('[data-cta-group]').forEach(function (group) {
            var active = group.dataset.ctaGroup === select.value;

            group.hidden = !active;
            group.querySelectorAll('input, select, textarea').forEach(function (input) {
                input.disabled = !active;
            });
        });
    }

    function syncAllCta(root) {
        root.querySelectorAll('[data-cta-type]').forEach(syncCta);
    }

    syncAllCta(form);

    /* --- Perubahan belum disimpan: yang dipublikasikan selalu draft tersimpan --- */

    var dirty = form.querySelector('[data-section-dirty]');
    var publish = document.querySelector('[data-confirm-dialog-open^="publish-"]');

    function onEdit(event) {
        if (event.target.matches('[data-cta-type]')) {
            syncCta(event.target);
        }

        dirty.hidden = false;

        if (publish) {
            publish.disabled = true;
        }
    }

    form.addEventListener('input', onEdit);
    form.addEventListener('change', onEdit);
})();
