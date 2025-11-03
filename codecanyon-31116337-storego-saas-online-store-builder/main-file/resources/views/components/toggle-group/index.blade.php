@props([
    'type' => 'single', // 'single' or 'multiple'
    'value' => null,
    'defaultValue' => null,
    'name' => null,
    'variant' => 'default',
    'size' => 'default',
    'class' => '',
])

<div 
    x-data="{ 
        type: '{{ $type }}',
        value: @js($value ?? $defaultValue ?? ($type === 'multiple' ? [] : '')),
        toggle(val) {
            if (this.type === 'single') {
                this.value = this.value === val ? '' : val;
            } else {
                if (this.value.includes(val)) {
                    this.value = this.value.filter(v => v !== val);
                } else {
                    this.value = [...this.value, val];
                }
            }
            this.$dispatch('toggle-group-change', this.value);
        },
        isActive(val) {
            return this.type === 'single' 
                ? this.value === val 
                : this.value.includes(val);
        }
    }"
    role="group"
    {{ $attributes->merge(['class' => 'inline-flex items-center justify-center rounded-md bg-muted p-1 ' . $class]) }}
>
    {{ $slot }}
    
    @if($name)
        @if($type === 'single')
            <input type="hidden" name="{{ $name }}" x-bind:value="value" />
        @else
            <template x-for="(val, index) in value" :key="index">
                <input type="hidden" name="{{ $name }}[]" x-bind:value="val" />
            </template>
        @endif
    @endif
</div>