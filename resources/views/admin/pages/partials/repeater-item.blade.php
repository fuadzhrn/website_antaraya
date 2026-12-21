<div class="ca-admin-repeater__item" data-repeater-item>
    <div class="ca-admin-repeater__toolbar">
        <span class="ca-admin-repeater__number" data-repeater-number></span>
        <button type="button" class="ca-admin-repeater__button" data-repeater-move="-1" aria-label="Naikkan item"><x-icon name="arrow-up" /></button>
        <button type="button" class="ca-admin-repeater__button" data-repeater-move="1" aria-label="Turunkan item"><x-icon name="arrow-down" /></button>
        <button type="button" class="ca-admin-repeater__button ca-admin-repeater__button--danger" data-repeater-remove aria-label="Hapus item"><x-icon name="trash-2" /></button>
    </div>

    @include($itemView)
</div>
