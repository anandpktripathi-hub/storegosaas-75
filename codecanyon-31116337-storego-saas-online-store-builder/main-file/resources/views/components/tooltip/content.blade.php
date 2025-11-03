@props([
    'side' => 'top',
    'align' => 'center',
    'sideOffset' => 4,
    'class' => '',
])

@php
    $sides = [
        'top' => 'bottom-full mb-2',
        'right' => 'left-full ml-2',
        'bottom' => 'top-full mt-2',
        'left' => 'right-full mr-2',
    ];
    
    $aligns = [
        'start' => $side === 'top' || $side === 'bottom' ? 'left-0' : 'top-0',
        'center' => $side === 'top' || $side === 'bottom' ? 'left-1/2 -translate-x-1/2' : 'top-1/2 -translate-y-1/2',
        'end' => $side === 'top' || $side === 'bottom' ? 'right-0' : 'bottom-0',
    ];
    
    $arrowPositions = [
        'top' => [
            'start' => 'top-full left-3',
            'center' => 'top-full left-1/2 -translate-x-1/2',
            'end' => 'top-full right-3',
        ],
        'right' => [
            'start' => 'right-full top-3',
            'center' => 'right-full top-1/2 -translate-y-1/2',
            'end' => 'right-full bottom-3',
        ],
        'bottom' => [
            'start' => 'bottom-full left-3',
            'center' => 'bottom-full left-1/2 -translate-x-1/2',
            'end' => 'bottom-full right-3',
        ],
        'left' => [
            'start' => 'left-full top-3',
            'center' => 'left-full top-1/2 -translate-y-1/2',
            'end' => 'left-full bottom-3',
        ],
    ];
    
    $arrowRotations = [
        'top' => 'rotate-45',
        'right' => 'rotate-135',
        'bottom' => 'rotate-225',
        'left' => 'rotate-315',
    ];
    
    $sideClass = $sides[$side] ?? $sides['top'];
    $alignClass = $aligns[$align] ?? $aligns['center'];
    $arrowPositionClass = $arrowPositions[$side][$align] ?? $arrowPositions['top']['center'];
    $arrowRotationClass = $arrowRotations[$side] ?? $arrowRotations['top'];
@endphp

<div 
    x-cloak
    x-show="open"
    x-transition:enter="animate-in fade-in-0 zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2"
    x-transition:leave="animate-out fade-out-0 zoom-out-95"
    class="bg-primary text-primary-foreground absolute z-50 w-max max-w-xs origin-[var(--radix-tooltip-content-transform-origin)] rounded-md px-3 py-1.5 text-xs {{ $sideClass }} {{ $alignClass }} {{ $class }}"
    data-slot="tooltip-content"
    role="tooltip"
>
    {{ $slot }}
    <div class="bg-primary absolute size-2.5 rotate-45 {{ $arrowPositionClass }} {{ $arrowRotationClass }}"></div>
</div>