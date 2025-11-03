@props([
    'min' => 0,
    'max' => 100,
    'step' => 1,
    'defaultValue' => null,
    'value' => null,
    'name' => null,
    'disabled' => false,
    'class' => '',
])

@php
    $actualValue = $value ?? $defaultValue ?? $min;
    $percentage = ($actualValue - $min) / ($max - $min) * 100;
@endphp

<div 
    x-data="{
        min: {{ $min }},
        max: {{ $max }},
        step: {{ $step }},
        value: {{ $actualValue }},
        percentage: {{ $percentage }},
        isDragging: false,
        updateValue(event) {
            if ({{ $disabled ? 'true' : 'false' }}) return;
            
            const rect = this.$refs.track.getBoundingClientRect();
            const position = (event.clientX - rect.left) / rect.width;
            const newValue = this.min + position * (this.max - this.min);
            const steppedValue = Math.round(newValue / this.step) * this.step;
            
            this.value = Math.min(Math.max(steppedValue, this.min), this.max);
            this.percentage = (this.value - this.min) / (this.max - this.min) * 100;
            
            this.$dispatch('slider-change', this.value);
            this.$dispatch('input', this.value);
        },
        handleKeyDown(event) {
            if ({{ $disabled ? 'true' : 'false' }}) return;
            
            let newValue = this.value;
            
            switch(event.key) {
                case 'ArrowRight':
                case 'ArrowUp':
                    newValue = Math.min(this.value + this.step, this.max);
                    event.preventDefault();
                    break;
                case 'ArrowLeft':
                case 'ArrowDown':
                    newValue = Math.max(this.value - this.step, this.min);
                    event.preventDefault();
                    break;
                case 'Home':
                    newValue = this.min;
                    event.preventDefault();
                    break;
                case 'End':
                    newValue = this.max;
                    event.preventDefault();
                    break;
                default:
                    return;
            }
            
            if (newValue !== this.value) {
                this.value = newValue;
                this.percentage = (this.value - this.min) / (this.max - this.min) * 100;
                this.$dispatch('slider-change', this.value);
                this.$dispatch('input', this.value);
            }
        }
    }"
    @mousedown="isDragging = true; updateValue($event)"
    @mouseup.window="isDragging = false"
    @mousemove.window="if (isDragging) updateValue($event)"
    @touchstart="isDragging = true; updateValue($event.touches[0])"
    @touchend.window="isDragging = false"
    @touchmove.window="if (isDragging) updateValue($event.touches[0])"
    @keydown="handleKeyDown($event)"
    {{ $attributes->merge(['class' => 'relative flex w-full touch-none items-center select-none data-[disabled]:opacity-50 ' . $class]) }}
    data-disabled="{{ $disabled ? 'true' : 'false' }}"
    data-slot="slider"
    tabindex="{{ $disabled ? '-1' : '0' }}"
    role="slider"
    aria-valuemin="{{ $min }}"
    aria-valuemax="{{ $max }}"
    aria-valuenow="0"
    x-bind:aria-valuenow="value"
    aria-orientation="horizontal"
    {{ $disabled ? 'aria-disabled="true"' : '' }}
>
    <div 
        x-ref="track"
        class="bg-muted relative grow overflow-hidden rounded-full h-1.5 w-full"
        data-slot="slider-track"
    >
        <div 
            class="bg-primary absolute h-full"
            x-bind:style="{ width: percentage + '%' }"
            data-slot="slider-range"
        ></div>
    </div>
    <div 
        class="border-primary bg-background ring-ring/50 block size-4 shrink-0 rounded-full border shadow-sm transition-[color,box-shadow] hover:ring-4 focus-visible:ring-4 focus-visible:outline-hidden disabled:pointer-events-none disabled:opacity-50"
        x-bind:style="{ left: percentage + '%' }"
        x-bind:class="{ 'ring-4': isDragging }"
        style="position: absolute; transform: translateX(-50%)"
        data-slot="slider-thumb"
    ></div>
    
    @if($name)
    <input type="hidden" name="{{ $name }}" x-bind:value="value" />
    @endif
</div>