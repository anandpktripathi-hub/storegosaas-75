@props([
    'class' => '',
])

<blockquote {{ $attributes->merge(['class' => 'mt-6 border-l-2 pl-6 italic ' . $class]) }}>
    {{ $slot }}
</blockquote>