@props([
    'checked' => false,
    'disabled' => false,
    'name' => null,
    'value' => null,
    'label' => '',
    'id' => null,
])

<div class="flex items-center space-x-2">
    <x-checkbox 
        :checked="$checked" 
        :disabled="$disabled" 
        :name="$name" 
        :value="$value" 
        :id="$id"
        {{ $attributes }}
    />
    @if($label)
        <label for="{{ $id }}" class="text-sm leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
            {{ $label }}
        </label>
    @endif
</div>