@props([
    'value' => '',
    'disabled' => false,
    'selected' => false,
])

<div
    role="option"
    @click="!{{ $disabled ? 'true' : 'false' }} && select('{{ $value }}', $el.textContent.trim())"
    :aria-selected="selectedValue === '{{ $value }}'"
    :class="{
        'bg-accent text-accent-foreground': selectedValue === '{{ $value }}'
    }"
    class="focus:bg-accent focus:text-accent-foreground [&_svg:not([class*='text-'])]:text-muted-foreground relative flex w-full cursor-default items-center gap-2 rounded-sm py-1.5 pr-8 pl-2 text-sm outline-hidden select-none data-[disabled]:pointer-events-none data-[disabled]:opacity-50"
    {{ $disabled ? 'data-disabled' : '' }}
    data-slot="select-item"
    data-value="{{ $value }}"
    tabindex="{{ $disabled ? '-1' : '0' }}"
>
    {{ $slot }}
    <span class="absolute right-2 flex size-3.5 items-center justify-center" x-show="selectedValue === '{{ $value }}'">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 pointer-events-none shrink-0">
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
    </span>
</div>