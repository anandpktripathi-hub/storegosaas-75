@props(['disabled' => false, 'class' => ''])

<div 
    {{ $attributes->merge(['class' => 'data-[selected=true]:bg-accent data-[selected=true]:text-accent-foreground relative flex cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-sm outline-hidden select-none data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 ' . $class]) }}
    data-disabled="{{ $disabled ? 'true' : 'false' }}"
    data-slot="command-item"
>
    {{ $slot }}
</div>