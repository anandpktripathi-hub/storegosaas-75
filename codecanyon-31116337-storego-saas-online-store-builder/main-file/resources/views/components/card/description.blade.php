@props([
    'class' => '',
    'as' => 'p',
])

<{{ $as }} 
    {{ $attributes->merge(['class' => 'text-muted-foreground text-sm ' . $class]) }}
    data-slot="card-description"
>
    {{ $slot }}
</{{ $as }}>