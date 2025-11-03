@props([
    'type' => 'single', 
    'collapsible' => true,
    'defaultValue' => null,
    'class' => '',
])

<div 
    x-data="{
        type: '{{ $type }}',
        collapsible: {{ $collapsible ? 'true' : 'false' }},
        active: @js($defaultValue ? (is_array($defaultValue) ? $defaultValue : [$defaultValue]) : []),
        isActive(value) {
            if (this.type === 'single') {
                return this.active[0] === value;
            } else {
                return this.active.includes(value);
            }
        },
        toggle(value) {
            if (this.type === 'single') {
                if (this.active[0] === value) {
                    if (this.collapsible) {
                        this.active = [];
                    }
                } else {
                    this.active = [value];
                }
            } else {
                if (this.active.includes(value)) {
                    this.active = this.active.filter(item => item !== value);
                } else {
                    this.active.push(value);
                }
            }
            this.$dispatch('accordion-change', { value, active: this.active });
        }
    }"
    class="w-full {{ $class }}"
    data-slot="accordion"
>
    {{ $slot }}
</div>