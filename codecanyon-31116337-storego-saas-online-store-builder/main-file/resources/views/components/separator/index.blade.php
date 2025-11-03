@props([
    'orientation' => 'horizontal',
    'decorative' => true,
    'class' => '',
])

<div 
    {{ $attributes->merge(['class' => 'bg-border shrink-0 data-[orientation=horizontal]:h-px data-[orientation=horizontal]:w-full data-[orientation=vertical]:h-full data-[orientation=vertical]:w-px ' . $class]) }}
    data-orientation="{{ $orientation }}"
    data-slot="separator-root"
    @if($decorative) aria-hidden="true" @endif
    @if(!$decorative) role="separator" @endif
>
</div>