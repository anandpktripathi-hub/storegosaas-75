@props([
    'defaultSize' => null,
    'minSize' => 0,
    'maxSize' => null,
    'class' => '',
])

<div 
    data-panel
    {{ $attributes->merge(['class' => 'overflow-auto ' . $class]) }}
    @if($defaultSize) style="{{ str_contains($defaultSize, '%') ? 'flex-basis' : 'flex' }}: {{ $defaultSize }};" @endif
    @if($minSize) data-min-size="{{ $minSize }}" @endif
    @if($maxSize) data-max-size="{{ $maxSize }}" @endif
>
    {{ $slot }}
</div>