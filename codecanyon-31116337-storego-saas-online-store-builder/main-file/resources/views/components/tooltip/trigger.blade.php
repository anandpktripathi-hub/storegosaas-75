@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'inline-block ' . $class]) }}
    data-slot="tooltip-trigger"
>
    {{ $slot }}
</div>