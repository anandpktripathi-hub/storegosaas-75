@props([
    'defaultValue' => null,
    'class' => '',
])

<div 
    x-data="{
        activeTab: '{{ $defaultValue }}',
        setActiveTab(tab) {
            if (this.activeTab !== tab) {
                this.activeTab = tab;
                this.$dispatch('tab-change', { value: tab });
            }
        },
        init() {
            // If no default value is provided, select the first tab
            if (!this.activeTab && this.$el.querySelector('[data-slot=tabs-trigger]')) {
                const firstTabValue = this.$el.querySelector('[data-slot=tabs-trigger]').getAttribute('data-value');
                if (firstTabValue) {
                    this.activeTab = firstTabValue;
                }
            }
        }
    }"
    class="flex flex-col gap-2 {{ $class }}"
    data-slot="tabs"
>
    {{ $slot }}
</div>