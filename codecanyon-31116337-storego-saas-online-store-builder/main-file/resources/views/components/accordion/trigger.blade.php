@props([
    'value' => '',
    'disabled' => false,
    'class' => '',
])

<div class="flex">
    <button
        type="button"
        @click="!{{ $disabled ? 'true' : 'false' }} && toggle('{{ $value }}')"
        :aria-expanded="isActive('{{ $value }}')"
        :disabled="{{ $disabled ? 'true' : 'false' }}"
        :data-state="isActive('{{ $value }}') ? 'open' : 'closed'"
        class="focus-visible:border-ring focus-visible:ring-ring/50 flex flex-1 items-start justify-between gap-4 rounded-md py-4 text-left text-sm font-medium transition-all outline-none hover:underline focus-visible:ring-[3px] disabled:pointer-events-none disabled:opacity-50 {{ $class }}"
        data-slot="accordion-trigger"
    >
        {{ $slot }}
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-muted-foreground pointer-events-none size-4 shrink-0 translate-y-0.5 transition-transform duration-200" :class="{'rotate-180': isActive('{{ $value }}')}">
            <path d="m6 9 6 6 6-6"></path>
        </svg>
    </button>
</div>