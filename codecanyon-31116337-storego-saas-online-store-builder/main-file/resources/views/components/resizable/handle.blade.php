@props([
    'direction' => 'horizontal', // 'horizontal' or 'vertical'
    'withHandle' => true,
    'class' => '',
])

@php
    $handleClass = $direction === 'vertical' 
        ? 'h-1 w-full cursor-ns-resize' 
        : 'h-full w-1 cursor-ew-resize';
@endphp

<div 
    data-handle
    @mousedown="startResize($event, $el)"
    {{ $attributes->merge(['class' => 'flex items-center justify-center bg-border ' . $handleClass . ' ' . $class]) }}
>
    @if($withHandle)
        <div class="{{ $direction === 'vertical' ? 'h-1 w-2' : 'h-4 w-1' }} bg-border rounded-full opacity-50"></div>
    @endif
</div>