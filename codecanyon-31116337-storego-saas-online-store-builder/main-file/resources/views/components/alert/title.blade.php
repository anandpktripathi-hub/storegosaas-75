@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'col-start-2 line-clamp-1 min-h-4 font-medium tracking-tight ' . $class]) }}
    data-slot="alert-title"
>
    {{ $slot }}
</div>