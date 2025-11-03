@props(['title', 'buttons' => null])

<div class="flex items-center justify-between">
    <x-typography.h2>{{ $title }}</x-typography.h2>
    @if($buttons)
        <div class="flex items-center gap-2">
            {{ $buttons }}
        </div>
    @endif
</div>