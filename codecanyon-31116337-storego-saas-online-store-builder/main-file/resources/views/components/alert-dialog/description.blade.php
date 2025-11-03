@props([
    'class' => '',
])

<p {{ $attributes->merge(['class' => 'text-sm text-muted-foreground ' . $class]) }} id="alert-dialog-description">
    {{ $slot }}
</p>