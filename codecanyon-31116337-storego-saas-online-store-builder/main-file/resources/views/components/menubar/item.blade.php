@props([
    'inset' => false,
    'variant' => 'default',
    'disabled' => false,
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'focus:bg-accent focus:text-accent-foreground data-[variant=destructive]:text-destructive data-[variant=destructive]:focus:bg-destructive/10 dark:data-[variant=destructive]:focus:bg-destructive/20 data-[variant=destructive]:focus:text-destructive relative flex cursor-default items-center gap-2 rounded-sm px-2 py-1.5 text-sm outline-hidden select-none data-[disabled=true]:pointer-events-none data-[disabled=true]:opacity-50 ' . ($inset ? 'pl-8 ' : '') . $class]) }}
    data-variant="{{ $variant }}"
    data-inset="{{ $inset ? 'true' : 'false' }}"
    data-disabled="{{ $disabled ? 'true' : 'false' }}"
    data-slot="menubar-item"
>
    {{ $slot }}
</div>