@props([
    'for' => null,
    'required' => false,
    'class' => '',
])

<label 
    @if($for) for="{{ $for }}" @endif
    {{ $attributes->merge(['class' => 'text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70 ' . $class]) }}
>
    {{ $slot }}
    @if($required)
        <span class="text-destructive">*</span>
    @endif
</label>