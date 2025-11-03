@props([
    'open' => false,
    'side' => 'right',
])

<div 
    x-data="{ 
        open: {{ $open ? 'true' : 'false' }},
        side: '{{ $side }}',
        toggle() {
            this.open = !this.open;
            this.$dispatch('sheet-change', { open: this.open, side: this.side });
        },
        close() {
            this.open = false;
            this.$dispatch('sheet-change', { open: false, side: this.side });
        }
    }"
    @keydown.escape.window="close()"
    data-slot="sheet"
>
    {{ $slot }}
</div>