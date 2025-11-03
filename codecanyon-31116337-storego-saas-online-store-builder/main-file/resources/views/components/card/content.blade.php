@props([
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'px-6 ' . $class]) }}
    data-slot="card-content"
>
    {{ $slot }}
</div>