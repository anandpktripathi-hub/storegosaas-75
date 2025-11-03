# Tooltip Component

A popup that displays information related to an element when the element receives keyboard focus or the mouse hovers over it.

## Usage

```blade
<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Hover me</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content>
        Add to library
    </x-ui.tooltip.content>
</x-ui.tooltip>
```

## Components

### Tooltip

The main container for the tooltip.

```blade
<x-ui.tooltip>
    <!-- Content -->
</x-ui.tooltip>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| delayDuration | number | 0 | The delay duration in milliseconds before showing the tooltip |

### Tooltip Trigger

The element that triggers the tooltip.

```blade
<x-ui.tooltip.trigger>
    <x-ui.button>Hover me</x-ui.button>
</x-ui.tooltip.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Tooltip Content

The content of the tooltip.

```blade
<x-ui.tooltip.content>
    Add to library
</x-ui.tooltip.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| side | string | 'top' | The side of the trigger to show the tooltip ('top', 'right', 'bottom', 'left') |
| align | string | 'center' | The alignment of the tooltip ('start', 'center', 'end') |
| sideOffset | number | 4 | The distance in pixels from the trigger |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Tooltip

```blade
<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Hover me</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content>
        Add to library
    </x-ui.tooltip.content>
</x-ui.tooltip>
```

### Different Sides

```blade
<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Top</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content side="top">
        This tooltip appears on the top
    </x-ui.tooltip.content>
</x-ui.tooltip>

<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Right</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content side="right">
        This tooltip appears on the right
    </x-ui.tooltip.content>
</x-ui.tooltip>

<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Bottom</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content side="bottom">
        This tooltip appears on the bottom
    </x-ui.tooltip.content>
</x-ui.tooltip>

<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Left</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content side="left">
        This tooltip appears on the left
    </x-ui.tooltip.content>
</x-ui.tooltip>
```

### Different Alignments

```blade
<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Start</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content align="start">
        This tooltip is aligned to the start
    </x-ui.tooltip.content>
</x-ui.tooltip>

<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>Center</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content align="center">
        This tooltip is aligned to the center
    </x-ui.tooltip.content>
</x-ui.tooltip>

<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <x-ui.button>End</x-ui.button>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content align="end">
        This tooltip is aligned to the end
    </x-ui.tooltip.content>
</x-ui.tooltip>
```

### With Icon

```blade
<x-ui.tooltip>
    <x-ui.tooltip.trigger>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 16v-4"/>
            <path d="M12 8h.01"/>
        </svg>
    </x-ui.tooltip.trigger>
    <x-ui.tooltip.content>
        More information
    </x-ui.tooltip.content>
</x-ui.tooltip>
```