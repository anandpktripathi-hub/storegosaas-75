@props([
    'value' => '',
    'disabled' => false,
    'class' => '',
])

<button 
    type="button"
    @click="!{{ $disabled ? 'true' : 'false' }} && setActiveTab('{{ $value }}')"
    :class="{ 'bg-background dark:text-foreground dark:border-input dark:bg-input/30 shadow-sm': activeTab === '{{ $value }}' }"
    :aria-selected="activeTab === '{{ $value }}'"
    :tabindex="activeTab === '{{ $value }}' ? 0 : -1"
    :data-state="activeTab === '{{ $value }}' ? 'active' : 'inactive'"
    class="text-foreground dark:text-muted-foreground inline-flex h-[calc(100%-1px)] flex-1 items-center justify-center gap-1.5 rounded-md border border-transparent px-2 py-1 text-sm font-medium whitespace-nowrap transition-[color,box-shadow] focus-visible:ring-[3px] focus-visible:outline-1 disabled:pointer-events-none disabled:opacity-50 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:outline-ring {{ $class }}"
    role="tab"
    {{ $disabled ? 'disabled' : '' }}
    data-slot="tabs-trigger"
    data-value="{{ $value }}"
    id="tab-{{ $value }}"
>
    {{ $slot }}
</button>