@props(['class' => ''])

<div 
    class="select-group {{ $class }}"
    data-slot="select-group"
>
    {{ $slot }}
</div>