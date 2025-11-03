@props(['title', 'buttons' => null])

<div class="flex-1 space-y-4 p-8 pt-6">
    <x-page-header :title="$title">
        @if($buttons)
            <x-slot name="buttons">
                {{ $buttons }}
            </x-slot>
        @endif
    </x-page-header>
    
    {{ $slot }}
</div>