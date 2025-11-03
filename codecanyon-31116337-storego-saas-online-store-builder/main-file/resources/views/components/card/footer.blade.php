@props([
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'flex items-center px-6 [.border-t]:pt-6 ' . $class]) }}
    data-slot="card-footer"
>
    {{ $slot }}
</div>