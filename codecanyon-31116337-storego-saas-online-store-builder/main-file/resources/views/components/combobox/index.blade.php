@props([
    'name' => '',
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => 'Select an option',
    'class' => '',
])

@php
    $id = $id ?? $name;
@endphp

<div
    x-data="{
        open: false,
        search: '',
        selected: @js($selected),
        options: @js($options),
        filteredOptions() {
            if (!this.search) return this.options;
            return this.options.filter(option => 
                option.label.toLowerCase().includes(this.search.toLowerCase())
            );
        },
        select(option) {
            this.selected = option;
            this.open = false;
            this.search = '';
            this.$dispatch('input', option.value);
        },
        getSelectedLabel() {
            return this.selected ? this.selected.label : '';
        },
        toggle() {
            this.open = !this.open;
            if (this.open) {
                this.$nextTick(() => {
                    this.$refs.searchInput.focus();
                });
            }
        },
        onEscape() {
            this.open = false;
            this.search = '';
        },
        init() {
            // If we have a selected value but not a selected object, find it in options
            if (!this.selected && this.options.length > 0) {
                const hiddenInput = this.$el.querySelector('input[type=hidden]');
                if (hiddenInput && hiddenInput.value) {
                    const selectedValue = hiddenInput.value;
                    const foundOption = this.options.find(opt => opt.value == selectedValue);
                    if (foundOption) {
                        this.selected = foundOption;
                    }
                }
            }
        }
    }"
    @click.away="open = false"
    @keydown.escape="onEscape"
    {{ $attributes->merge(['class' => 'relative w-full ' . $class]) }}
>
    <input type="hidden" name="{{ $name }}" :value="selected ? selected.value : ''" />
    
    <button
        type="button"
        @click="toggle"
        class="flex h-10 w-full items-center justify-between rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
        :class="{ 'ring-2 ring-ring': open }"
        aria-haspopup="listbox"
        :aria-expanded="open"
    >
        <span x-text="getSelectedLabel() || '{{ $placeholder }}'"></span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 opacity-50" :class="{ 'rotate-180': open }">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    </button>
    
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md border bg-popover p-1 text-popover-foreground shadow-md"
        style="display: none;"
    >
        <div class="flex items-center border-b px-3 py-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-4 w-4 opacity-50">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.3-4.3"></path>
            </svg>
            <input
                x-ref="searchInput"
                x-model="search"
                type="search"
                class="flex h-8 w-full rounded-md border-0 bg-transparent py-2 text-sm outline-none placeholder:text-muted-foreground disabled:cursor-not-allowed disabled:opacity-50"
                placeholder="Search..."
            />
        </div>
        
        <ul
            role="listbox"
            class="py-1"
        >
            <template x-for="option in filteredOptions()" :key="option.value">
                <li
                    role="option"
                    @click="select(option)"
                    :aria-selected="selected && selected.value === option.value"
                    class="relative flex cursor-default select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none hover:bg-accent hover:text-accent-foreground data-[disabled]:pointer-events-none data-[disabled]:opacity-50"
                    :class="{ 'bg-accent text-accent-foreground': selected && selected.value === option.value }"
                >
                    <span x-text="option.label"></span>
                    <span 
                        x-show="selected && selected.value === option.value" 
                        class="absolute right-2 flex h-3.5 w-3.5 items-center justify-center"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </span>
                </li>
            </template>
            <li 
                x-show="filteredOptions().length === 0" 
                class="relative flex cursor-default select-none items-center rounded-sm px-2 py-1.5 text-sm outline-none text-muted-foreground"
            >
                No results found.
            </li>
        </ul>
    </div>
</div>