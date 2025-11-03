@props([
    'class' => '',
])

<h2 {{ $attributes->merge(['class' => 'text-lg font-semibold ' . $class]) }} id="alert-dialog-title">
    {{ $slot }}
</h2>