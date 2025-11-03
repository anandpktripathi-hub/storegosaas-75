@props([
    'align' => 'center',
    'sideOffset' => 4,
    'class' => '',
    'side' => 'bottom',
])

@php
    $alignmentClasses = [
        'start' => 'left-0',
        'center' => 'left-1/2 -translate-x-1/2',
        'end' => 'right-0',
    ];
    
    $sideClasses = [
        'top' => 'bottom-full mb-2',
        'bottom' => 'top-full mt-2',
        'left' => 'right-full mr-2',
        'right' => 'left-full ml-2',
    ];
    
    $alignClass = $alignmentClasses[$align] ?? $alignmentClasses['center'];
    $sideClass = $sideClasses[$side] ?? $sideClasses['bottom'];
@endphp

<div 
    x-cloak
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 translate-y-1"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-1"
    class="bg-popover text-popover-foreground z-50 w-64 rounded-md border p-4 shadow-md outline-hidden absolute {{ $sideClass }} {{ $alignClass }} {{ $class }}"
    data-slot="hover-card-content"
    @mouseenter="clearTimeout(timeout)"
    @mouseleave="closeCard()"
>
    {{ $slot }}
</div>