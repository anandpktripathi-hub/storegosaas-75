# Context Menu Component

Displays a menu to the user — such as a set of actions or functions — triggered by a right-click.

## Usage

```blade
<x-ui.context-menu>
    <x-slot:trigger>
        <div class="border border-dashed border-muted-foreground h-32 w-full flex items-center justify-center">
            Right click here
        </div>
    </x-slot:trigger>
    
    <x-slot:content>
        <x-ui.context-menu.item>
            Back
            <span class="ml-auto text-xs tracking-widest opacity-60">⌘[</span>
        </x-ui.context-menu.item>
        <x-ui.context-menu.item>
            Forward
            <span class="ml-auto text-xs tracking-widest opacity-60">⌘]</span>
        </x-ui.context-menu.item>
        <x-ui.context-menu.item>
            Reload
            <span class="ml-auto text-xs tracking-widest opacity-60">⌘R</span>
        </x-ui.context-menu.item>
        <x-ui.context-menu.separator />
        <x-ui.context-menu.item>
            View Source
            <span class="ml-auto text-xs tracking-widest opacity-60">⌘U</span>
        </x-ui.context-menu.item>
        <x-ui.context-menu.item :disabled="true">
            Inspect
            <span class="ml-auto text-xs tracking-widest opacity-60">⌘⌥I</span>
        </x-ui.context-menu.item>
    </x-slot:content>
</x-ui.context-menu>
```

## Context Menu with Icons

```blade
<x-ui.context-menu>
    <x-slot:trigger>
        <div class="border border-dashed border-muted-foreground h-32 w-full flex items-center justify-center">
            Right click here
        </div>
    </x-slot:trigger>
    
    <x-slot:content>
        <x-ui.context-menu.item>
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M3 15v4c0 1.1.9 2 2 2h14a2 2 0 0 0 2-2v-4M17 9l-5 5-5-5M12 12.8V2.5"/></svg>
                Download
            </div>
        </x-ui.context-menu.item>
        <x-ui.context-menu.item>
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit
            </div>
        </x-ui.context-menu.item>
        <x-ui.context-menu.separator />
        <x-ui.context-menu.item>
            <div class="flex items-center gap-2 text-destructive">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                Delete
            </div>
        </x-ui.context-menu.item>
    </x-slot:content>
</x-ui.context-menu>
```

## Context Menu with Inset Items

```blade
<x-ui.context-menu>
    <x-slot:trigger>
        <div class="border border-dashed border-muted-foreground h-32 w-full flex items-center justify-center">
            Right click here
        </div>
    </x-slot:trigger>
    
    <x-slot:content>
        <x-ui.context-menu.item>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-4 w-4"><path d="M3 7V5a2 2 0 0 1 2-2h2"/><path d="M17 3h2a2 2 0 0 1 2 2v2"/><path d="M21 17v2a2 2 0 0 1-2 2h-2"/><path d="M7 21H5a2 2 0 0 1-2-2v-2"/><rect width="10" height="10" x="7" y="7" rx="2"/></svg>
            Copy
        </x-ui.context-menu.item>
        <x-ui.context-menu.separator />
        <x-ui.context-menu.item :inset="true">
            Cut
        </x-ui.context-menu.item>
        <x-ui.context-menu.item :inset="true">
            Select All
        </x-ui.context-menu.item>
    </x-slot:content>
</x-ui.context-menu>
```

## Context Menu with Nested Items

```blade
<x-ui.context-menu>
    <x-slot:trigger>
        <div class="border border-dashed border-muted-foreground h-32 w-full flex items-center justify-center">
            Right click here
        </div>
    </x-slot:trigger>
    
    <x-slot:content>
        <x-ui.context-menu.item>
            New File
        </x-ui.context-menu.item>
        <x-ui.context-menu.item>
            New Folder
        </x-ui.context-menu.item>
        <x-ui.context-menu.separator />
        <x-ui.context-menu.item>
            <div class="flex items-center justify-between w-full">
                Sort By
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="m9 18 6-6-6-6"/></svg>
            </div>
        </x-ui.context-menu.item>
    </x-slot:content>
</x-ui.context-menu>
```

## Context Menu Props

- `class` (string): Additional CSS classes

## Context Menu Item Props

- `disabled` (boolean): Whether the item is disabled
- `inset` (boolean): Whether to add left padding for alignment with items that have icons
- `class` (string): Additional CSS classes

## Context Menu Separator Props

- `class` (string): Additional CSS classes

## Features

- Right-click activation
- Automatic positioning to stay within viewport
- Keyboard support (Escape to close)
- Disabled state for items
- Separator for grouping items
- Support for icons
- Inset items for alignment
- Nested menu items

## Accessibility
- Proper menu role
- Keyboard navigation support
- Focus management