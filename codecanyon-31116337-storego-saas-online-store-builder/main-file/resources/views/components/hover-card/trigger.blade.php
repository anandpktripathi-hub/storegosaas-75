@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'inline-block ' . $class]) }}
    data-slot="hover-card-trigger"
>
    {{ $slot }}
</div>