@props(['class' => ''])

<div 
    class="bg-muted text-muted-foreground inline-flex h-9 w-fit items-center justify-center rounded-lg p-[3px] {{ $class }}"
    data-slot="tabs-list"
    role="tablist"
>
    {{ $slot }}
</div>