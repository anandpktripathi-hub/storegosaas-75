@props(['class' => ''])

<div 
    class="mt-auto flex flex-col gap-2 p-4 {{ $class }}"
    data-slot="sheet-footer"
>
    {{ $slot }}
</div>