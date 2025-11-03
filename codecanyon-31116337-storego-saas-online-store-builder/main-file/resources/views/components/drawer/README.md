# Drawer Component

A panel that slides out from the edge of the screen.

## Usage

```blade
<x-ui.drawer>
    <x-ui.drawer.trigger>
        <x-ui.button>Open Drawer</x-ui.button>
    </x-ui.drawer.trigger>
    
    <x-slot:content>
        <x-ui.drawer.close />
        <x-ui.drawer.header>
            <x-ui.drawer.title>Edit Profile</x-ui.drawer.title>
            <x-ui.drawer.description>
                Make changes to your profile here. Click save when you're done.
            </x-ui.drawer.description>
        </x-ui.drawer.header>
        
        <div class="py-4">
            <!-- Drawer content -->
        </div>
        
        <x-ui.drawer.footer>
            <x-ui.button variant="outline" @click="open = false">Cancel</x-ui.button>
            <x-ui.button>Save changes</x-ui.button>
        </x-ui.drawer.footer>
    </x-slot:content>
</x-ui.drawer>
```

## Different Sides

```blade
<x-ui.drawer side="left">
    <!-- Content -->
</x-ui.drawer>

<x-ui.drawer side="top">
    <!-- Content -->
</x-ui.drawer>

<x-ui.drawer side="bottom">
    <!-- Content -->
</x-ui.drawer>
```

## Default Open State

```blade
<x-ui.drawer :open="true">
    <!-- This drawer will be open by default -->
</x-ui.drawer>
```

## Custom Width

```blade
<x-ui.drawer>
    <x-ui.drawer.trigger>
        <x-ui.button>Open Wide Drawer</x-ui.button>
    </x-ui.drawer.trigger>
    
    <x-slot:content class="sm:max-w-xl">
        <!-- Content in a wider drawer -->
    </x-slot:content>
</x-ui.drawer>
```

## Drawer Props

- `open` (boolean): Whether the drawer is open by default
- `side` (string): The side from which the drawer appears
  - `right` (default)
  - `left`
  - `top`
  - `bottom`
- `class` (string): Additional CSS classes

## Drawer Trigger Props

- `class` (string): Additional CSS classes

## Drawer Close Props

- `class` (string): Additional CSS classes

## Drawer Header Props

- `class` (string): Additional CSS classes

## Drawer Title Props

- `class` (string): Additional CSS classes

## Drawer Description Props

- `class` (string): Additional CSS classes

## Drawer Footer Props

- `class` (string): Additional CSS classes

## Features

- Slides in from any edge of the screen
- Backdrop with blur effect
- Smooth animations
- Keyboard support (Escape to close)
- Responsive design
- Custom width options
- Default open state option

## Accessibility
- Proper focus management
- Keyboard navigation support
- Screen reader announcements