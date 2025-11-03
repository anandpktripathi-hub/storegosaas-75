@props(['name', 'avatarUrl'])

<x-avatar class="size-9">
    @if($avatarUrl)
        <x-avatar.image src="{{ $avatarUrl }}" alt="{{ $name }}" />
    @else
        <x-avatar.fallback>{{ strtoupper(substr($name, 0, 2)) }}</x-avatar.fallback>
    @endif
</x-avatar> 