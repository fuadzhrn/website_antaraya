// Pemilih gambar Media Library. Memakai event delegation sehingga picker di
// item repeater yang baru ditambahkan langsung berfungsi.
(function () {
    'use strict';

    function part(picker, name) {
        return picker.querySelector('[data-media-picker-' + name + ']');
    }

    function renderPreview(wrap, url, alt) {
        wrap.innerHTML = '';

        if (url) {
            var img = document.createElement('img');
            img.src = url;
            img.alt = alt;
            wrap.appendChild(img);
        }

        var label = document.createElement('span');
        label.className = 'ca-admin-media-picker__alt';
        label.textContent = alt;
        wrap.appendChild(label);
    }

    function select(picker, id, render) {
        var input = part(picker, 'input');

        input.value = id;
        render(part(picker, 'preview'));

        var clear = part(picker, 'clear');
        if (clear) {
            clear.hidden = id === '';
        }

        // Hidden input tidak memicu event sendiri.
        input.dispatchEvent(new Event('change', { bubbles: true }));
    }

    document.addEventListener('click', function (event) {
        var picker = event.target.closest('[data-media-picker]');

        if (!picker) {
            return;
        }

        var modal = part(picker, 'modal');
        var item = event.target.closest('[data-media-picker-item]');

        if (event.target.closest('[data-media-picker-open]')) {
            modal.showModal();
        } else if (event.target.closest('[data-media-picker-close]') || event.target === modal) {
            modal.close();
        } else if (item) {
            select(picker, item.dataset.mediaId || '', function (wrap) {
                renderPreview(wrap, item.dataset.mediaUrl || '', item.dataset.mediaAlt || '');
            });
            modal.close();
        } else if (event.target.closest('[data-media-picker-clear]')) {
            select(picker, '', function (wrap) {
                wrap.innerHTML = '<span class="ca-admin-media-picker__empty">Belum ada gambar dipilih</span>';
            });
        }
    });
})();
