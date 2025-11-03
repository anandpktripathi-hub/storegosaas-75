@props([
    'value' => '',
    'class' => '',
])

<div 
    x-show="activeTab === '{{ $value }}'"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    :data-state="activeTab === '{{ $value }}' ? 'active' : 'inactive'"
    class="flex-1 outline-none {{ $class }}"
    role="tabpanel"
    :tabindex="activeTab === '{{ $value }}' ? 0 : -1"
    :aria-labelledby="'tab-' + '{{ $value }}'"
    data-slot="tabs-content"
>
    {{ $slot }}
</div>