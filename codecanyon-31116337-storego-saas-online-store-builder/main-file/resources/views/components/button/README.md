# Button Component

A versatile button component that supports multiple variants, sizes, and states.

## Usage

```blade
<x-ui.button>Button</x-ui.button>
```

## Props

- `variant` (string): The visual style of the button
  - `default`: Primary button style
  - `destructive`: Red button for destructive actions
  - `outline`: Outlined button style
  - `secondary`: Secondary button style
  - `ghost`: Ghost button style
  - `link`: Link-style button
- `size` (string): The size of the button
  - `default`: Standard size
  - `sm`: Small size
  - `lg`: Large size
  - `icon`: Square size for icon buttons
- `class` (string): Additional CSS classes
- `disabled` (boolean): Whether the button is disabled

## Accessibility
- Proper button role
- Focus states
- Disabled states
- Keyboard navigation support

## Examples

### Variants
```blade
<x-ui.button>Default</x-ui.button>
<x-ui.button variant="destructive">Destructive</x-ui.button>
<x-ui.button variant="outline">Outline</x-ui.button>
<x-ui.button variant="secondary">Secondary</x-ui.button>
<x-ui.button variant="ghost">Ghost</x-ui.button>
<x-ui.button variant="link">Link</x-ui.button>
```

### Sizes
```blade
<x-ui.button size="sm">Small</x-ui.button>
<x-ui.button size="default">Default</x-ui.button>
<x-ui.button size="lg">Large</x-ui.button>
<x-ui.button size="icon">
    <svg>...</svg>
</x-ui.button>
```

### States
```blade
<x-ui.button disabled>Disabled</x-ui.button>
<x-ui.button class="bg-primary/50">Custom Style</x-ui.button>
```

### With Icons
```blade
<x-ui.button>
    <svg class="mr-2 h-4 w-4">...</svg>
    Button with Icon
</x-ui.button>
``` 