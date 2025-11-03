@props([
    'name' => '',
    'label' => '',
    'description' => '',
    'class' => '',
])

<div {{ $attributes->merge(['class' => 'space-y-2 ' . $class]) }}>
    @if($label)
        <x-form.label :for="$name">{{ $label }}</x-form.label>
    @endif
    
    {{ $slot }}
    
    @if($description)
        <x-form.description>{{ $description }}</x-form.description>
    @endif
    
    <x-form.error :name="$name" />
</div>