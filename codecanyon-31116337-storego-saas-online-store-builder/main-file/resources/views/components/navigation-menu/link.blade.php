@props([
    'href' => '#',
    'title' => '',
    'description' => '',
    'class' => '',
])

<a 
    href="{{ $href }}"
    {{ $attributes->merge(['class' => 'block select-none space-y-1 rounded-md p-3 leading-none no-underline outline-none transition-colors hover:bg-accent hover:text-accent-foreground focus:bg-accent focus:text-accent-foreground ' . $class]) }}
>
    <div class="text-sm font-medium leading-none">{{ $title }}</div>
    <p class="line-clamp-2 text-sm leading-snug text-muted-foreground">
        {{ $description }}
    </p>
</a>