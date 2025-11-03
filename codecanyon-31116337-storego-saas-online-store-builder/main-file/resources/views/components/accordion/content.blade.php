@props([
    'value' => '',
    'class' => '',
])

<div
    x-show="isActive('{{ $value }}')"
    x-transition:enter="transition-all ease-out duration-300"
    x-transition:enter-start="opacity-0 max-h-0"
    x-transition:enter-end="opacity-100 max-h-[1000px]"
    x-transition:leave="transition-all ease-in duration-200"
    x-transition:leave-start="opacity-100 max-h-[1000px]"
    x-transition:leave-end="opacity-0 max-h-0"
    :data-state="isActive('{{ $value }}') ? 'open' : 'closed'"
    class="overflow-hidden text-sm"
    data-slot="accordion-content"
>
    <div class="pt-0 pb-4 {{ $class }}">
        {{ $slot }}
    </div>
</div>