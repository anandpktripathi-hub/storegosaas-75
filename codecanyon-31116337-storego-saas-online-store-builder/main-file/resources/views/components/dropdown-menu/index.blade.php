@props([
    'open' => false,
])

<div 
    x-data="{ 
        open: {{ $open ? 'true' : 'false' }},
        toggle() {
            this.open = !this.open;
            this.$dispatch('dropdown-menu-change', { open: this.open });
        },
        close() {
            this.open = false;
            this.$dispatch('dropdown-menu-change', { open: false });
        }
    }"
    @keydown.escape.window="close()"
    @click.away="close()"
    data-slot="dropdown-menu"
    class="relative"
>
    {{ $slot }}
</div>