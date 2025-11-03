@props([
    'class' => '',
    'as' => 'h2',
])

<{{ $as }} 
    class="text-lg leading-none font-semibold {{ $class }}"
    data-slot="dialog-title"
>
    {{ $slot }}
</{{ $as }}>