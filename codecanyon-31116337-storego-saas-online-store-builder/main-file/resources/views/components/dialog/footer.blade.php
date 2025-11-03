@props(['class' => ''])

<div 
    class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end {{ $class }}"
    data-slot="dialog-footer"
>
    {{ $slot }}
</div>