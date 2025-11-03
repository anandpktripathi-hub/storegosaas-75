@props([
    'placeholder' => 'Select an option',
    'disabled' => false,
    'error' => false,
    'size' => 'default',
    'value' => null,
    'name' => '',
    'class' => '',
])

@php
$sizes = [
    'sm' => 'h-8 text-xs',
    'default' => 'h-9 text-sm',
];

$baseClasses = 'border-input data-[placeholder]:text-muted-foreground [&_svg:not([class*=\'text-\'])]:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive dark:bg-input/30 dark:hover:bg-input/50 flex w-full items-center justify-between gap-2 rounded-md border bg-transparent px-3 py-2 text-sm whitespace-nowrap shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50';

$errorClasses = $error ? 'border-destructive focus-visible:ring-destructive/50 aria-invalid="true"' : '';
$sizeClasses = $sizes[$size] ?? $sizes['default'];
@endphp

<div
    x-data="{
        open: false,
        selectedValue: @js($value),
        selectedLabel: null,
        showScrollButtons: false,
        init() {
            // Set initial selected label if value is provided
            if (this.selectedValue) {
                this.$nextTick(() => {
                    const option = this.$el.querySelector(`[data-value='${this.selectedValue}']`);
                    if (option) {
                        this.selectedLabel = option.textContent.trim();
                    }
                });
            }
        },
        select(value, label) {
            this.selectedValue = value;
            this.selectedLabel = label;
            this.open = false;
            this.$dispatch('select-changed', { value, label });
            this.$dispatch('input', value);
        },
        scrollUp() {
            const container = this.$refs.optionsContainer;
            if (container) container.scrollTop -= 40;
        },
        scrollDown() {
            const container = this.$refs.optionsContainer;
            if (container) container.scrollTop += 40;
        },
        checkScrollable() {
            const container = this.$refs.optionsContainer;
            if (container) {
                this.showScrollButtons = container.scrollHeight > container.clientHeight;
            }
        }
    }"
    class="relative w-full {{ $class }}"
    @click.away="open = false"
    @keydown.escape.window="open = false"
    @keydown.arrow-down.prevent="open ? scrollDown() : open = true"
    @keydown.arrow-up.prevent="open ? scrollUp() : open = true"
    @keydown.enter.prevent="open = !open"
    @keydown.space.prevent="open = !open"
>
    <button
        type="button"
        class="{{ $baseClasses }} {{ $sizeClasses }} {{ $errorClasses }}"
        @click="open = !open; $nextTick(() => { if(open) checkScrollable() })"
        :disabled="{{ $disabled ? 'true' : 'false' }}"
        aria-haspopup="listbox"
        :aria-expanded="open"
        data-slot="select-trigger"
        data-size="{{ $size }}"
    >
        <span x-text="selectedLabel || '{{ $placeholder }}'" class="flex-1 text-left truncate line-clamp-1 flex items-center gap-2"></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 opacity-50 shrink-0 pointer-events-none">
            <path d="m6 9 6 6 6-6"></path>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="data-[state=open]:animate-in data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=open]:fade-in-0 data-[state=closed]:zoom-out-95 data-[state=open]:zoom-in-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2"
        x-transition:leave="data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=closed]:zoom-out-95"
        class="bg-popover text-popover-foreground absolute z-50 min-w-[8rem] w-full overflow-hidden rounded-md border shadow-md origin-top mt-1 data-[side=bottom]:translate-y-1 data-[side=left]:-translate-x-1 data-[side=right]:translate-x-1 data-[side=top]:-translate-y-1"
        role="listbox"
        style="display: none;"
        data-slot="select-content"
    >
        <!-- Scroll Up Button -->
        <div x-show="showScrollButtons" class="flex cursor-default items-center justify-center py-1" @click="scrollUp()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
        </div>
        
        <div class="max-h-[var(--radix-select-content-available-height,300px)] overflow-y-auto p-1 scroll-my-1" x-ref="optionsContainer">
            {{ $slot }}
        </div>
        
        <!-- Scroll Down Button -->
        <div x-show="showScrollButtons" class="flex cursor-default items-center justify-center py-1" @click="scrollDown()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </div>
    </div>

    <input type="hidden" name="{{ $name }}" :value="selectedValue" />
</div>