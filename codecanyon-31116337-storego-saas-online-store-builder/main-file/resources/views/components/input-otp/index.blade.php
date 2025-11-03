@props([
    'length' => 6,
    'name' => 'otp',
    'value' => '',
    'placeholder' => '○',
    'class' => '',
])

<div
    x-data="{
        value: @js($value),
        length: {{ $length }},
        digits: Array({{ $length }}).fill(''),
        focusedIndex: 0,
        
        init() {
            if (this.value) {
                this.digits = this.value.split('').concat(Array(this.length - this.value.length).fill(''));
            }
            
            this.$nextTick(() => {
                this.$refs[`digit-0`]?.focus();
            });
        },
        
        handleInput(index, event) {
            const input = event.target;
            const value = input.value;
            
            // Allow only single digit
            if (value.length > 1) {
                this.digits[index] = value.slice(-1);
            }
            
            // Auto-advance to next input
            if (value && index < this.length - 1) {
                this.focusedIndex = index + 1;
                this.$nextTick(() => {
                    this.$refs[`digit-${index + 1}`]?.focus();
                });
            }
            
            this.updateValue();
        },
        
        handleKeydown(index, event) {
            // Handle backspace
            if (event.key === 'Backspace') {
                if (this.digits[index]) {
                    this.digits[index] = '';
                } else if (index > 0) {
                    this.focusedIndex = index - 1;
                    this.$nextTick(() => {
                        this.$refs[`digit-${index - 1}`]?.focus();
                    });
                }
                this.updateValue();
            }
            
            // Handle arrow keys
            if (event.key === 'ArrowLeft' && index > 0) {
                this.focusedIndex = index - 1;
                this.$nextTick(() => {
                    this.$refs[`digit-${index - 1}`]?.focus();
                });
            }
            
            if (event.key === 'ArrowRight' && index < this.length - 1) {
                this.focusedIndex = index + 1;
                this.$nextTick(() => {
                    this.$refs[`digit-${index + 1}`]?.focus();
                });
            }
        },
        
        updateValue() {
            this.value = this.digits.join('');
        }
    }"
    {{ $attributes->merge(['class' => 'flex items-center gap-2 ' . $class]) }}
>
    <input type="hidden" name="{{ $name }}" x-bind:value="value">
    
    <template x-for="(digit, index) in length" :key="index">
        <div>
            <input
                type="text"
                maxlength="1"
                x-ref="digit-${index}"
                x-model="digits[index]"
                @input="handleInput(index, $event)"
                @keydown="handleKeydown(index, $event)"
                @focus="focusedIndex = index"
                class="h-10 w-10 rounded-md border border-input bg-background text-center text-sm shadow-sm transition-all focus:outline-none focus:ring-2 focus:ring-ring"
                :placeholder="focusedIndex === index ? '' : '{{ $placeholder }}'"
                autocomplete="one-time-code"
                inputmode="numeric"
                pattern="[0-9]*"
            />
        </div>
    </template>
</div>