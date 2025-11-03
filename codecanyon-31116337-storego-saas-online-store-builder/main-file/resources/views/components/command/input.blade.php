@props(['placeholder' => 'Type a command or search...', 'class' => ''])

<div
    class="flex h-9 items-center gap-2 border-b px-3"
    data-slot="command-input-wrapper"
>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 shrink-0 opacity-50">
        <circle cx="11" cy="11" r="8"/>
        <path d="m21 21-4.3-4.3"/>
    </svg>
    <input
        type="text"
        {{ $attributes->merge(['class' => 'placeholder:text-muted-foreground flex h-10 w-full rounded-md bg-transparent py-3 text-sm outline-hidden disabled:cursor-not-allowed disabled:opacity-50 ' . $class]) }}
        placeholder="{{ $placeholder }}"
        data-slot="command-input"
    />
</div>