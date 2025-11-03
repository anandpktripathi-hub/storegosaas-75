# Dropdown Menu Component

A dropdown menu displays a list of actions or options that a user can choose from.

## Usage

```blade
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger>
        <x-ui.button>Open Menu</x-ui.button>
    </x-ui.dropdown-menu.trigger>
    <x-ui.dropdown-menu.content>
        <x-ui.dropdown-menu.item>Item 1</x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.item>Item 2</x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.item>Item 3</x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
```

## Components

### Dropdown Menu

The main container for the dropdown menu.

```blade
<x-ui.dropdown-menu>
    <!-- Content -->
</x-ui.dropdown-menu>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| open | boolean | false | Whether the dropdown menu is open by default |

### Dropdown Menu Trigger

The button that opens the dropdown menu.

```blade
<x-ui.dropdown-menu.trigger>
    <x-ui.button>Open Menu</x-ui.button>
</x-ui.dropdown-menu.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Content

The content of the dropdown menu.

```blade
<x-ui.dropdown-menu.content>
    <!-- Content -->
</x-ui.dropdown-menu.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| align | string | 'start' | Alignment of the dropdown menu ('start', 'center', 'end') |
| sideOffset | number | 4 | Offset from the trigger |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Item

A clickable item in the dropdown menu.

```blade
<x-ui.dropdown-menu.item>Item</x-ui.dropdown-menu.item>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| inset | boolean | false | Whether the item is inset |
| variant | string | 'default' | Variant of the item ('default', 'destructive') |
| disabled | boolean | false | Whether the item is disabled |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Checkbox Item

A checkbox item in the dropdown menu.

```blade
<x-ui.dropdown-menu.checkbox-item :checked="true">Checkbox Item</x-ui.dropdown-menu.checkbox-item>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| checked | boolean | false | Whether the checkbox is checked |
| disabled | boolean | false | Whether the checkbox is disabled |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Radio Group

A group of radio items in the dropdown menu.

```blade
<x-ui.dropdown-menu.radio-group value="option1">
    <x-ui.dropdown-menu.radio-item value="option1">Option 1</x-ui.dropdown-menu.radio-item>
    <x-ui.dropdown-menu.radio-item value="option2">Option 2</x-ui.dropdown-menu.radio-item>
</x-ui.dropdown-menu.radio-group>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| value | string | null | The selected value |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Radio Item

A radio item in the dropdown menu.

```blade
<x-ui.dropdown-menu.radio-item value="option1">Option 1</x-ui.dropdown-menu.radio-item>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| value | string | '' | The value of the radio item |
| disabled | boolean | false | Whether the radio item is disabled |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Label

A label in the dropdown menu.

```blade
<x-ui.dropdown-menu.label>Label</x-ui.dropdown-menu.label>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| inset | boolean | false | Whether the label is inset |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Separator

A separator in the dropdown menu.

```blade
<x-ui.dropdown-menu.separator />
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Shortcut

A keyboard shortcut in the dropdown menu.

```blade
<x-ui.dropdown-menu.item>
    Item
    <x-ui.dropdown-menu.shortcut>⌘K</x-ui.dropdown-menu.shortcut>
</x-ui.dropdown-menu.item>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Sub

A nested dropdown menu.

```blade
<x-ui.dropdown-menu.sub>
    <x-ui.dropdown-menu.sub-trigger>More Options</x-ui.dropdown-menu.sub-trigger>
    <x-ui.dropdown-menu.sub-content>
        <x-ui.dropdown-menu.item>Sub Item 1</x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.item>Sub Item 2</x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.sub-content>
</x-ui.dropdown-menu.sub>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| open | boolean | false | Whether the sub menu is open by default |

### Dropdown Menu Sub Trigger

The trigger for a nested dropdown menu.

```blade
<x-ui.dropdown-menu.sub-trigger>More Options</x-ui.dropdown-menu.sub-trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| inset | boolean | false | Whether the trigger is inset |
| class | string | '' | Additional CSS classes |

### Dropdown Menu Sub Content

The content of a nested dropdown menu.

```blade
<x-ui.dropdown-menu.sub-content>
    <x-ui.dropdown-menu.item>Sub Item 1</x-ui.dropdown-menu.item>
    <x-ui.dropdown-menu.item>Sub Item 2</x-ui.dropdown-menu.item>
</x-ui.dropdown-menu.sub-content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Dropdown Menu

```blade
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger>
        <x-ui.button>Open Menu</x-ui.button>
    </x-ui.dropdown-menu.trigger>
    <x-ui.dropdown-menu.content>
        <x-ui.dropdown-menu.item>Profile</x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.item>Settings</x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.separator />
        <x-ui.dropdown-menu.item variant="destructive">Logout</x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
```

### With Checkboxes

```blade
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger>
        <x-ui.button>Open Menu</x-ui.button>
    </x-ui.dropdown-menu.trigger>
    <x-ui.dropdown-menu.content>
        <x-ui.dropdown-menu.label>Appearance</x-ui.dropdown-menu.label>
        <x-ui.dropdown-menu.checkbox-item :checked="true">Show Status</x-ui.dropdown-menu.checkbox-item>
        <x-ui.dropdown-menu.checkbox-item>Show Avatars</x-ui.dropdown-menu.checkbox-item>
        <x-ui.dropdown-menu.checkbox-item>Show Full Names</x-ui.dropdown-menu.checkbox-item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
```

### With Radio Items

```blade
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger>
        <x-ui.button>Open Menu</x-ui.button>
    </x-ui.dropdown-menu.trigger>
    <x-ui.dropdown-menu.content>
        <x-ui.dropdown-menu.label>Sort By</x-ui.dropdown-menu.label>
        <x-ui.dropdown-menu.radio-group value="name">
            <x-ui.dropdown-menu.radio-item value="name">Name</x-ui.dropdown-menu.radio-item>
            <x-ui.dropdown-menu.radio-item value="date">Date</x-ui.dropdown-menu.radio-item>
            <x-ui.dropdown-menu.radio-item value="size">Size</x-ui.dropdown-menu.radio-item>
        </x-ui.dropdown-menu.radio-group>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
```

### With Shortcuts

```blade
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger>
        <x-ui.button>Open Menu</x-ui.button>
    </x-ui.dropdown-menu.trigger>
    <x-ui.dropdown-menu.content>
        <x-ui.dropdown-menu.item>
            New Tab
            <x-ui.dropdown-menu.shortcut>⌘T</x-ui.dropdown-menu.shortcut>
        </x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.item>
            New Window
            <x-ui.dropdown-menu.shortcut>⌘N</x-ui.dropdown-menu.shortcut>
        </x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.item disabled>
            New Incognito Window
            <x-ui.dropdown-menu.shortcut>⇧⌘N</x-ui.dropdown-menu.shortcut>
        </x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
```

### With Sub Menu

```blade
<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger>
        <x-ui.button>Open Menu</x-ui.button>
    </x-ui.dropdown-menu.trigger>
    <x-ui.dropdown-menu.content>
        <x-ui.dropdown-menu.item>Profile</x-ui.dropdown-menu.item>
        <x-ui.dropdown-menu.sub>
            <x-ui.dropdown-menu.sub-trigger>More Options</x-ui.dropdown-menu.sub-trigger>
            <x-ui.dropdown-menu.sub-content>
                <x-ui.dropdown-menu.item>Settings</x-ui.dropdown-menu.item>
                <x-ui.dropdown-menu.item>Help</x-ui.dropdown-menu.item>
                <x-ui.dropdown-menu.item>About</x-ui.dropdown-menu.item>
            </x-ui.dropdown-menu.sub-content>
        </x-ui.dropdown-menu.sub>
        <x-ui.dropdown-menu.separator />
        <x-ui.dropdown-menu.item variant="destructive">Logout</x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
```