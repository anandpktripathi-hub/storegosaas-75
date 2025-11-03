@props(['class' => ''])

<div 
    class="flex flex-col gap-2 text-center sm:text-left {{ $class }}"
    data-slot="dialog-header"
>
    {{ $slot }}
</div>