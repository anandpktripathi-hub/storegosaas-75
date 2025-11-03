@props(['class' => ''])

<div 
    class="flex flex-col gap-1.5 p-4 {{ $class }}"
    data-slot="sheet-header"
>
    {{ $slot }}
</div>