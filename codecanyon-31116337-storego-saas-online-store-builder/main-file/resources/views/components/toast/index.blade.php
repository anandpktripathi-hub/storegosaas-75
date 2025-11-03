@props([
    'variant' => 'default',
    'class' => '',
    'duration' => 5000,
    'open' => true,
])

@php
    $variants = [
        'default' => 'border bg-background',
        'destructive' => 'destructive group border-destructive bg-destructive text-destructive-foreground',
    ];
@endphp

<div
    x-data="{ 
        show: false,
        duration: {{ $duration }},
        init() {
            this.show = {{ $open ? 'true' : 'false' }};
            if (this.show) {
                this.setupAutoClose();
            }
        },
        setupAutoClose() {
            if (this.duration > 0) {
                setTimeout(() => { this.show = false }, this.duration);
            }
        },
        close() {
            this.show = false;
        }
    }"
    x-show="show"
    x-transition:enter="transform ease-out duration-300 transition"
    x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    {{ $attributes->merge(['class' => 'group pointer-events-auto relative flex w-full items-center justify-between space-x-4 overflow-hidden rounded-md border p-6 pr-8 shadow-lg transition-all ' . $variants[$variant] . ' ' . $class]) }}
    role="alert"
    style="display: none;"
>
    <div class="grid gap-1">
        {{ $slot }}
    </div>
    
    <x-toast.close @click="close()" />
</div>