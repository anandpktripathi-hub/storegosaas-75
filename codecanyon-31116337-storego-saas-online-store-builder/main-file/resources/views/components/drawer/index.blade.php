@props([
    'open' => false,
    'side' => 'right', // 'right', 'left', 'top', 'bottom'
    'class' => '',
])

<div 
    x-data="{ open: {{ $open ? 'true' : 'false' }} }"
    @keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => $class]) }}
>
    {{ $slot }}
    
    <div
        x-show="open"
        x-transition:enter="transition-opacity ease-in duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-in duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 bg-background/80 backdrop-blur-sm"
        aria-hidden="true"
    ></div>
    
    <div
        x-show="open"
        x-transition:enter="transform transition ease-in-out duration-300"
        x-transition:enter-start="
            {{ $side === 'right' ? 'translate-x-full' : '' }}
            {{ $side === 'left' ? '-translate-x-full' : '' }}
            {{ $side === 'top' ? '-translate-y-full' : '' }}
            {{ $side === 'bottom' ? 'translate-y-full' : '' }}
        "
        x-transition:enter-end="translate-x-0 translate-y-0"
        x-transition:leave="transform transition ease-in-out duration-300"
        x-transition:leave-start="translate-x-0 translate-y-0"
        x-transition:leave-end="
            {{ $side === 'right' ? 'translate-x-full' : '' }}
            {{ $side === 'left' ? '-translate-x-full' : '' }}
            {{ $side === 'top' ? '-translate-y-full' : '' }}
            {{ $side === 'bottom' ? 'translate-y-full' : '' }}
        "
        class="fixed z-50 bg-background p-6 shadow-lg
            {{ $side === 'right' ? 'inset-y-0 right-0 h-full w-3/4 border-l sm:max-w-sm' : '' }}
            {{ $side === 'left' ? 'inset-y-0 left-0 h-full w-3/4 border-r sm:max-w-sm' : '' }}
            {{ $side === 'top' ? 'inset-x-0 top-0 h-1/3 border-b' : '' }}
            {{ $side === 'bottom' ? 'inset-x-0 bottom-0 h-1/3 border-t' : '' }}
        "
    >
        {{ $content }}
    </div>
</div>