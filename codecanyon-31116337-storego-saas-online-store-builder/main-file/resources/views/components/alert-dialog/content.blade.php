@props([
    'class' => '',
])

<div
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="alertdialog"
    aria-modal="true"
>
    <div 
        @click="open = false"
        class="fixed inset-0 bg-background/80 backdrop-blur-sm"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    ></div>
    
    <div
        x-show="open"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
        @keydown.escape.window="open = false"
        {{ $attributes->merge(['class' => 'relative z-50 w-full max-w-md rounded-lg border bg-background p-6 shadow-lg sm:max-w-lg ' . $class]) }}
    >
        {{ $slot }}
    </div>
</div>