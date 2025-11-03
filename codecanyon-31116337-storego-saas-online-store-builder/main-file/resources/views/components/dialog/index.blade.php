@props([
    'open' => false,
    'id' => null,
])

<div 
    x-data="{ 
        open: {{ $open ? 'true' : 'false' }},
        toggle() {
            this.open = !this.open;
            this.$dispatch('dialog-change', { open: this.open });
        },
        close() {
            this.open = false;
            this.$dispatch('dialog-change', { open: false });
        }
    }"
    @keydown.escape.window="close()"
    @if($id) id="{{ $id }}" @endif
    @if($id) x-on:open-dialog-{{ $id }}.window="open = true" @endif
    data-slot="dialog"
>
    {{ $slot }}
</div>