@props([
    'type' => 'ul',
    'class' => '',
])

@if($type === 'ul')
    <ul {{ $attributes->merge(['class' => 'my-6 ml-6 list-disc [&>li]:mt-2 ' . $class]) }}>
        {{ $slot }}
    </ul>
@elseif($type === 'ol')
    <ol {{ $attributes->merge(['class' => 'my-6 ml-6 list-decimal [&>li]:mt-2 ' . $class]) }}>
        {{ $slot }}
    </ol>
@endif