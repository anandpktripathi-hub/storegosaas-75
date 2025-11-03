# Menubar Component

A horizontal navigation component that hosts menubar items.

## Usage

```blade
<x-ui.menubar>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>File</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>New Tab</x-ui.menubar.item>
            <x-ui.menubar.item>New Window</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Share</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Print</x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>Edit</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>Undo</x-ui.menubar.item>
            <x-ui.menubar.item>Redo</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Cut</x-ui.menubar.item>
            <x-ui.menubar.item>Copy</x-ui.menubar.item>
            <x-ui.menubar.item>Paste</x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>View</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>Zoom In</x-ui.menubar.item>
            <x-ui.menubar.item>Zoom Out</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Reset Zoom</x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
</x-ui.menubar>
```

## Components

### Menubar

The main container for the menubar.

```blade
<x-ui.menubar>
    <!-- Content -->
</x-ui.menubar>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Menubar Menu

A menu in the menubar.

```blade
<x-ui.menubar.menu x-data="{ open: false }">
    <!-- Content -->
</x-ui.menubar.menu>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Menubar Trigger

The button that toggles a menu.

```blade
<x-ui.menubar.trigger>File</x-ui.menubar.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Menubar Content

The content of a menu.

```blade
<x-ui.menubar.content>
    <!-- Content -->
</x-ui.menubar.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| align | string | 'start' | The alignment of the content ('start', 'center', 'end') |
| alignOffset | number | -4 | The offset of the alignment |
| sideOffset | number | 8 | The offset from the trigger |
| class | string | '' | Additional CSS classes |

### Menubar Item

An individual menu item.

```blade
<x-ui.menubar.item>New Tab</x-ui.menubar.item>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| inset | boolean | false | Whether the item is inset |
| variant | string | 'default' | The variant of the item ('default', 'destructive') |
| disabled | boolean | false | Whether the item is disabled |
| class | string | '' | Additional CSS classes |

### Menubar Separator

A visual separator between menu items.

```blade
<x-ui.menubar.separator />
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Menubar Label

A label for a group of menu items.

```blade
<x-ui.menubar.label>Recent Files</x-ui.menubar.label>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| inset | boolean | false | Whether the label is inset |
| class | string | '' | Additional CSS classes |

### Menubar Shortcut

A keyboard shortcut displayed alongside a menu item.

```blade
<x-ui.menubar.shortcut>⌘T</x-ui.menubar.shortcut>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Menubar

```blade
<x-ui.menubar>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>File</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>New Tab</x-ui.menubar.item>
            <x-ui.menubar.item>New Window</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Share</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Print</x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>Edit</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>Undo</x-ui.menubar.item>
            <x-ui.menubar.item>Redo</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Cut</x-ui.menubar.item>
            <x-ui.menubar.item>Copy</x-ui.menubar.item>
            <x-ui.menubar.item>Paste</x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
</x-ui.menubar>
```

### With Shortcuts

```blade
<x-ui.menubar>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>File</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>
                New Tab
                <x-ui.menubar.shortcut>⌘T</x-ui.menubar.shortcut>
            </x-ui.menubar.item>
            <x-ui.menubar.item>
                New Window
                <x-ui.menubar.shortcut>⌘N</x-ui.menubar.shortcut>
            </x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>
                Print
                <x-ui.menubar.shortcut>⌘P</x-ui.menubar.shortcut>
            </x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
</x-ui.menubar>
```

### With Icons

```blade
<x-ui.menubar>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>File</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                New File
            </x-ui.menubar.item>
            <x-ui.menubar.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M20 11.08V8l-6-6H6a2 2 0 0 0-2 2v16c0 1.1.9 2 2 2h6"/>
                    <path d="M14 3v5h5"/>
                    <circle cx="18" cy="18" r="3"/>
                    <path d="M18 15v3"/>
                </svg>
                Save
            </x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
</x-ui.menubar>
```

### With Disabled Items

```blade
<x-ui.menubar>
    <x-ui.menubar.menu x-data="{ open: false }">
        <x-ui.menubar.trigger>Edit</x-ui.menubar.trigger>
        <x-ui.menubar.content>
            <x-ui.menubar.item :disabled="true">Undo</x-ui.menubar.item>
            <x-ui.menubar.item :disabled="true">Redo</x-ui.menubar.item>
            <x-ui.menubar.separator />
            <x-ui.menubar.item>Cut</x-ui.menubar.item>
            <x-ui.menubar.item>Copy</x-ui.menubar.item>
            <x-ui.menubar.item>Paste</x-ui.menubar.item>
        </x-ui.menubar.content>
    </x-ui.menubar.menu>
</x-ui.menubar>
```