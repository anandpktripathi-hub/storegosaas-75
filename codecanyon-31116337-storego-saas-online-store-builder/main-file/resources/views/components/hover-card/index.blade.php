@props([
    'openDelay' => 700,
    'closeDelay' => 300,
])

<div 
    x-data="{ 
        open: false,
        timeout: null,
        openCard() {
            clearTimeout(this.timeout);
            this.timeout = setTimeout(() => {
                this.open = true;
                this.$dispatch('hover-card-change', { open: true });
            }, {{ $openDelay }});
        },
        closeCard() {
            clearTimeout(this.timeout);
            this.timeout = setTimeout(() => {
                this.open = false;
                this.$dispatch('hover-card-change', { open: false });
            }, {{ $closeDelay }});
        }
    }"
    @mouseenter="openCard()"
    @mouseleave="closeCard()"
    @focusin="open = true; $dispatch('hover-card-change', { open: true })"
    @focusout="open = false; $dispatch('hover-card-change', { open: false })"
    data-slot="hover-card"
    class="relative inline-block"
>
    {{ $slot }}
</div>