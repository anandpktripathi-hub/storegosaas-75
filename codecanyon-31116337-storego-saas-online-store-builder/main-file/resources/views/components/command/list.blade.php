@props(['class' => ''])

<div 
    {{ $attributes->merge(['class' => 'max-h-[300px] scroll-py-1 overflow-x-hidden overflow-y-auto ' . $class]) }}
    data-slot="command-list"
>
    {{ $slot }}
</div>