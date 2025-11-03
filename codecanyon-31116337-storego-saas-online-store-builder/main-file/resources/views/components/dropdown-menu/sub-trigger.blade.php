@props([
    'inset' => false,
    'class' => '',
])

<div 
    @mouseenter="subOpen = true"
    @mouseleave="subOpen = false"
    class="focus:bg-accent focus:text-accent-foreground flex cursor-default items-center rounded-sm px-2 py-1.5 text-sm outline-hidden select-none {{ $inset ? 'pl-8' : '' }} {{ $class }}"
    data-slot="dropdown-menu-sub-trigger"
    data-inset="{{ $inset ? 'true' : 'false' }}"
>
    <span class="flex-1">{{ $slot }}</span>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-auto size-4">
        <path d="m9 18 6-6-6-6"/>
    </svg>
</div>