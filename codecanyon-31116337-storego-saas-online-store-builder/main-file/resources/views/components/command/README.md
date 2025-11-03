# Command Component

A command palette that provides a searchable interface for commands.

## Usage

```blade
<x-ui.command>
    <x-ui.command.input placeholder="Type a command or search..." />
    <x-ui.command.list>
        <x-ui.command.empty>No results found.</x-ui.command.empty>
        <x-ui.command.group heading="Suggestions">
            <x-ui.command.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/>
                    <path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/>
                    <path d="M12 3v6"/>
                </svg>
                <span>Calendar</span>
            </x-ui.command.item>
            <x-ui.command.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Search Documentation</span>
            </x-ui.command.item>
        </x-ui.command.group>
        <x-ui.command.separator />
        <x-ui.command.group heading="Settings">
            <x-ui.command.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
                <span>Settings</span>
                <x-ui.command.shortcut>⌘S</x-ui.command.shortcut>
            </x-ui.command.item>
            <x-ui.command.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>Users</span>
            </x-ui.command.item>
        </x-ui.command.group>
    </x-ui.command.list>
</x-ui.command>
```

## Components

### Command

The main container for the command palette.

```blade
<x-ui.command>
    <!-- Content -->
</x-ui.command>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Command Input

The search input for the command palette.

```blade
<x-ui.command.input placeholder="Type a command or search..." />
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| placeholder | string | 'Type a command or search...' | The placeholder text for the input |
| class | string | '' | Additional CSS classes |

### Command List

The container for command items.

```blade
<x-ui.command.list>
    <!-- Content -->
</x-ui.command.list>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Command Empty

The component displayed when no results are found.

```blade
<x-ui.command.empty>No results found.</x-ui.command.empty>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Command Group

A group of related command items.

```blade
<x-ui.command.group heading="Suggestions">
    <!-- Content -->
</x-ui.command.group>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| heading | string | '' | The heading text for the group |
| class | string | '' | Additional CSS classes |

### Command Item

An individual command item.

```blade
<x-ui.command.item>
    <!-- Content -->
</x-ui.command.item>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| disabled | boolean | false | Whether the item is disabled |
| class | string | '' | Additional CSS classes |

### Command Separator

A visual separator between command groups.

```blade
<x-ui.command.separator />
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Command Shortcut

A keyboard shortcut displayed alongside a command item.

```blade
<x-ui.command.shortcut>⌘S</x-ui.command.shortcut>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Command Dialog

A command palette displayed in a dialog.

```blade
<x-ui.command.dialog>
    <!-- Content -->
</x-ui.command.dialog>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| title | string | 'Command Palette' | The title of the dialog |
| description | string | 'Search for a command to run...' | The description of the dialog |
| open | boolean | false | Whether the dialog is open by default |

## Examples

### Basic Command Palette

```blade
<x-ui.command>
    <x-ui.command.input placeholder="Type a command or search..." />
    <x-ui.command.list>
        <x-ui.command.empty>No results found.</x-ui.command.empty>
        <x-ui.command.group heading="Suggestions">
            <x-ui.command.item>Calendar</x-ui.command.item>
            <x-ui.command.item>Search Documentation</x-ui.command.item>
            <x-ui.command.item>Settings</x-ui.command.item>
        </x-ui.command.group>
    </x-ui.command.list>
</x-ui.command>
```

### With Icons and Shortcuts

```blade
<x-ui.command>
    <x-ui.command.input placeholder="Type a command or search..." />
    <x-ui.command.list>
        <x-ui.command.empty>No results found.</x-ui.command.empty>
        <x-ui.command.group heading="Suggestions">
            <x-ui.command.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M3 9h18v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V9Z"/>
                    <path d="m3 9 2.45-4.9A2 2 0 0 1 7.24 3h9.52a2 2 0 0 1 1.8 1.1L21 9"/>
                    <path d="M12 3v6"/>
                </svg>
                <span>Calendar</span>
                <x-ui.command.shortcut>⌘C</x-ui.command.shortcut>
            </x-ui.command.item>
            <x-ui.command.item>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
                    <path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <span>Search Documentation</span>
                <x-ui.command.shortcut>⌘D</x-ui.command.shortcut>
            </x-ui.command.item>
        </x-ui.command.group>
    </x-ui.command.list>
</x-ui.command>
```

### With Dialog

```blade
<x-ui.button @click="$dispatch('open-command-dialog')">
    Open Command Palette
</x-ui.button>

<div x-data="{ open: false }" @open-command-dialog.window="open = true">
    <x-ui.command.dialog :open="false" x-bind:open="open" @close="open = false">
        <x-ui.command.input placeholder="Type a command or search..." />
        <x-ui.command.list>
            <x-ui.command.empty>No results found.</x-ui.command.empty>
            <x-ui.command.group heading="Suggestions">
                <x-ui.command.item>Calendar</x-ui.command.item>
                <x-ui.command.item>Search Documentation</x-ui.command.item>
                <x-ui.command.item>Settings</x-ui.command.item>
            </x-ui.command.group>
        </x-ui.command.list>
    </x-ui.command.dialog>
</div>
```