@props([
    'checked' => false,
    'disabled' => false,
    'class' => '',
])

<div 
    x-data="{ checked: {{ $checked ? 'true' : 'false' }} }"
    @click="!{{ $disabled ? 'true' : 'false' }} && (checked = !checked) && (open = false)"
    class="focus:bg-accent focus:text-accent-foreground relative flex cursor-default items-center gap-2 rounded-sm py-1.5 pr-2 pl-8 text-sm outline-hidden select-none {{ $disabled ? 'pointer-events-none opacity-50' : '' }} {{ $class }}"
    role="menuitemcheckbox"
    :aria-checked="checked"
    tabindex="-1"
    data-slot="dropdown-menu-checkbox-item"
>
    <span class="pointer-events-none absolute left-2 flex size-3.5 items-center justify-center">
        <svg 
            x-show="checked"
            xmlns="http://www.w3.org/2000/svg" 
            width="24" 
            height="24" 
            viewBox="0 0 24 24" 
            fill="none" 
            stroke="currentColor" 
            stroke-width="2" 
            stroke-linecap="round" 
            stroke-linejoin="round" 
            class="size-4"
        >
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
    </span>
    {{ $slot }}
</div>