@props([
    'class' => '',
    'as' => 'h3',
])

<{{ $as }} 
    {{ $attributes->merge(['class' => 'leading-none font-semibold ' . $class]) }}
    data-slot="card-title"
>
    {{ $slot }}
</{{ $as }}>