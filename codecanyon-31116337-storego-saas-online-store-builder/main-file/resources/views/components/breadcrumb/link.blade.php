@props(['href' => '#', 'class' => ''])

<a 
    href="{{ url($href) }}"
    data-slot="breadcrumb-link" 
    class="hover:text-foreground transition-colors {{ $class }}"
>
    {{ $slot }}
</a>