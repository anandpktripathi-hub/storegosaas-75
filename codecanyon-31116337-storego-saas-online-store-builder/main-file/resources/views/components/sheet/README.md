# Sheet Component

A panel that slides out from the edge of the screen.

## Usage

```blade
<x-ui.sheet>
    <x-ui.sheet.trigger>
        <x-ui.button>Open Sheet</x-ui.button>
    </x-ui.sheet.trigger>
    <x-ui.sheet.content>
        <x-ui.sheet.header>
            <x-ui.sheet.title>Sheet Title</x-ui.sheet.title>
            <x-ui.sheet.description>Sheet Description</x-ui.sheet.description>
        </x-ui.sheet.header>
        <div class="p-4">
            <!-- Content -->
        </div>
        <x-ui.sheet.footer>
            <x-ui.button @click="open = false">Close</x-ui.button>
        </x-ui.sheet.footer>
    </x-ui.sheet.content>
</x-ui.sheet>
```

## Components

### Sheet

The main container for the sheet.

```blade
<x-ui.sheet>
    <!-- Content -->
</x-ui.sheet>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| open | boolean | false | Whether the sheet is open by default |

### Sheet Trigger

The button that opens the sheet.

```blade
<x-ui.sheet.trigger>
    <x-ui.button>Open Sheet</x-ui.button>
</x-ui.sheet.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Sheet Content

The content of the sheet.

```blade
<x-ui.sheet.content>
    <!-- Content -->
</x-ui.sheet.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| side | string | 'right' | The side of the screen to show the sheet ('top', 'right', 'bottom', 'left') |
| class | string | '' | Additional CSS classes |

### Sheet Header

The header of the sheet.

```blade
<x-ui.sheet.header>
    <x-ui.sheet.title>Sheet Title</x-ui.sheet.title>
    <x-ui.sheet.description>Sheet Description</x-ui.sheet.description>
</x-ui.sheet.header>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Sheet Footer

The footer of the sheet.

```blade
<x-ui.sheet.footer>
    <x-ui.button @click="open = false">Close</x-ui.button>
</x-ui.sheet.footer>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Sheet Title

The title of the sheet.

```blade
<x-ui.sheet.title>Sheet Title</x-ui.sheet.title>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Sheet Description

The description of the sheet.

```blade
<x-ui.sheet.description>Sheet Description</x-ui.sheet.description>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Sheet Close

A button to close the sheet.

```blade
<x-ui.sheet.close>Close</x-ui.sheet.close>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Right Side Sheet

```blade
<x-ui.sheet>
    <x-ui.sheet.trigger>
        <x-ui.button>Open Right Sheet</x-ui.button>
    </x-ui.sheet.trigger>
    <x-ui.sheet.content side="right">
        <x-ui.sheet.header>
            <x-ui.sheet.title>Right Sheet</x-ui.sheet.title>
            <x-ui.sheet.description>This sheet slides in from the right side.</x-ui.sheet.description>
        </x-ui.sheet.header>
        <div class="p-4">
            <!-- Content -->
        </div>
    </x-ui.sheet.content>
</x-ui.sheet>
```

### Left Side Sheet

```blade
<x-ui.sheet>
    <x-ui.sheet.trigger>
        <x-ui.button>Open Left Sheet</x-ui.button>
    </x-ui.sheet.trigger>
    <x-ui.sheet.content side="left">
        <x-ui.sheet.header>
            <x-ui.sheet.title>Left Sheet</x-ui.sheet.title>
            <x-ui.sheet.description>This sheet slides in from the left side.</x-ui.sheet.description>
        </x-ui.sheet.header>
        <div class="p-4">
            <!-- Content -->
        </div>
    </x-ui.sheet.content>
</x-ui.sheet>
```

### Top Sheet

```blade
<x-ui.sheet>
    <x-ui.sheet.trigger>
        <x-ui.button>Open Top Sheet</x-ui.button>
    </x-ui.sheet.trigger>
    <x-ui.sheet.content side="top">
        <x-ui.sheet.header>
            <x-ui.sheet.title>Top Sheet</x-ui.sheet.title>
            <x-ui.sheet.description>This sheet slides in from the top.</x-ui.sheet.description>
        </x-ui.sheet.header>
        <div class="p-4">
            <!-- Content -->
        </div>
    </x-ui.sheet.content>
</x-ui.sheet>
```

### Bottom Sheet

```blade
<x-ui.sheet>
    <x-ui.sheet.trigger>
        <x-ui.button>Open Bottom Sheet</x-ui.button>
    </x-ui.sheet.trigger>
    <x-ui.sheet.content side="bottom">
        <x-ui.sheet.header>
            <x-ui.sheet.title>Bottom Sheet</x-ui.sheet.title>
            <x-ui.sheet.description>This sheet slides in from the bottom.</x-ui.sheet.description>
        </x-ui.sheet.header>
        <div class="p-4">
            <!-- Content -->
        </div>
    </x-ui.sheet.content>
</x-ui.sheet>
```