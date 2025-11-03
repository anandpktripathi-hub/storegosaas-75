@props([
    'placeholder' => 'Select options',
    'disabled' => false,
    'error' => false,
    'size' => 'default',
    'value' => [],
    'name' => '',
    'class' => '',
    'options' => [],
])

@php
$sizes = [
    'sm' => 'h-8 text-xs',
    'default' => 'h-auto min-h-9 text-sm',
];

$baseClasses = 'border-input data-[placeholder]:text-muted-foreground [&_svg:not([class*=\'text-\'])]:text-muted-foreground focus-visible:border-ring focus-visible:ring-ring/50 aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive dark:bg-input/30 dark:hover:bg-input/50 flex w-full items-center justify-between gap-2 rounded-md border bg-transparent px-3 py-2 text-sm whitespace-nowrap shadow-xs transition-[color,box-shadow] outline-none focus-visible:ring-[3px] disabled:cursor-not-allowed disabled:opacity-50';

$errorClasses = $error ? 'border-destructive focus-visible:ring-destructive/50 aria-invalid="true"' : '';
$sizeClasses = $sizes[$size] ?? $sizes['default'];

// Convert string value to array if needed
if (is_string($value) && !empty($value)) {
    $value = explode(',', $value);
}
$value = is_array($value) ? $value : [];

// Create options array for key-value mapping
$optionsArray = [];
foreach ($options as $key => $val) {
    $optionsArray[$key] = $val;
}
@endphp

<div
    x-data="{
        open: false,
        selectedValues: @js($value),
        valueMap: @js($optionsArray ?? []),
        searchTerm: '',
        showScrollButtons: false,
        init() {
            this.$watch('selectedValues', values => {
                this.$dispatch('input', values.join(','));
            });
        },
        isMatch(option) {
            return this.searchTerm === '' || option.toLowerCase().includes(this.searchTerm.toLowerCase());
        },
        toggle(value) {
            const index = this.selectedValues.indexOf(value);
            if (index === -1) {
                this.selectedValues.push(value);
            } else {
                this.selectedValues.splice(index, 1);
            }
        },
        isSelected(value) {
            return this.selectedValues.includes(value);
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
        class="{{ $baseClasses }} {{ $sizeClasses }} {{ $errorClasses }} flex-wrap"
        @click="open = !open; $nextTick(() => { if(open) checkScrollable() })"
        :disabled="{{ $disabled ? 'true' : 'false' }}"
        aria-haspopup="listbox"
        :aria-expanded="open"
        data-slot="select-trigger"
        data-size="{{ $size }}"
    >
        <div class="flex flex-wrap gap-1 flex-1">
            <template x-if="selectedValues.length === 0">
                <span class="text-muted-foreground">{{ $placeholder }}</span>
            </template>
            <template x-for="value in selectedValues" :key="value">
                <span class="bg-primary text-primary-foreground px-3 py-1 rounded-md text-sm flex items-center gap-2">
                    <span x-text="valueMap[value] || value"></span>
                    <button @click.stop="toggle(value)" type="button" class="hover:text-primary-foreground/80 border-l border-primary-foreground/20 pl-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-primary-foreground">
                            <path d="M18 6 6 18"></path>
                            <path d="m6 6 12 12"></path>
                        </svg>
                    </button>
                </span>
            </template>
        </div>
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
        
        <div class="p-1 border-b">
            <input 
                type="text" 
                x-model="searchTerm" 
                placeholder="Search..." 
                class="w-full px-2 py-1 text-sm border rounded focus:outline-none focus:ring-1 focus:ring-primary"
                @click.stop
            />
        </div>
        <div class="max-h-[var(--radix-select-content-available-height,250px)] overflow-y-auto p-1 scroll-my-1" x-ref="optionsContainer">
            <div x-show="searchTerm !== '' && document.querySelectorAll('[role=option]:not([style*=\'display: none\']').length === 0" class="py-2 px-2 text-sm text-gray-500 text-center">
                No results found
            </div>
            <div x-show="searchTerm === '' && document.querySelectorAll('[role=option]:not([style*=\'display: none\']').length === 0" class="py-2 px-2 text-sm text-gray-500 text-center">
                All options selected
            </div>
            
            @foreach($optionsArray as $key => $option)
                <div 
                    class="relative flex cursor-default select-none items-center rounded-sm py-1.5 px-3 text-sm outline-none hover:bg-accent hover:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50"
                    :class="{ 'bg-accent text-accent-foreground': isSelected('{{ $key }}') }"
                    @click="toggle('{{ $key }}')"
                    role="option"
                    :aria-selected="isSelected('{{ $key }}')"
                    x-show="isMatch('{{ $option }}') && !isSelected('{{ $key }}')"
                    data-value="{{ $key }}"
                >

                    {{ $option }}
                </div>
            @endforeach
        </div>
        
        <!-- Scroll Down Button -->
        <div x-show="showScrollButtons" class="flex cursor-default items-center justify-center py-1" @click="scrollDown()">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
        </div>
    </div>

    <input type="hidden" name="{{ $name }}" :value="selectedValues.join(',')" />
</div>