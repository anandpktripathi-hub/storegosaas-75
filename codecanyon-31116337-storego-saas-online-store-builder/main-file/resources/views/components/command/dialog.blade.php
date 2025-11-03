@props([
    'title' => 'Command Palette',
    'description' => 'Search for a command to run...',
    'open' => false,
])

<x-ui.dialog :open="$open">
    <x-ui.dialog.header class="sr-only">
        <x-ui.dialog.title>{{ $title }}</x-ui.dialog.title>
        <x-ui.dialog.description>{{ $description }}</x-ui.dialog.description>
    </x-ui.dialog.header>
    <x-ui.dialog.content class="overflow-hidden p-0">
        <x-ui.command class="[&_[cmdk-group-heading]]:text-muted-foreground [&_[cmdk-group-heading]]:px-2 [&_[cmdk-group-heading]]:font-medium [&_[cmdk-group]]:px-2 [&_[cmdk-group]:not([hidden])_~[cmdk-group]]:pt-0 [&_[cmdk-input-wrapper]_svg]:h-5 [&_[cmdk-input-wrapper]_svg]:w-5 [&_[cmdk-input]]:h-12 [&_[cmdk-item]]:px-2 [&_[cmdk-item]]:py-3 [&_[cmdk-item]_svg]:h-5 [&_[cmdk-item]_svg]:w-5">
            {{ $slot }}
        </x-ui.command>
    </x-ui.dialog.content>
</x-ui.dialog>