@props([
    'class' => '',
])

<button 
    type="button"
    @click="open = false"
    {{ $attributes->merge(['class' => 'mt-2 inline-flex h-10 items-center justify-center rounded-md bg-secondary px-4 py-2 text-sm font-medium ring-offset-background transition-colors hover:bg-secondary/80 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 sm:mt-0 ' . $class]) }}
>
    {{ $slot }}
</button>