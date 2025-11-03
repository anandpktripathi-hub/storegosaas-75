# Toggle Component

A two-state button that can be either on or off.

## Usage

```blade
<x-ui.toggle>Toggle</x-ui.toggle>
```

## With Default State

```blade
<x-ui.toggle :pressed="true">Toggle</x-ui.toggle>
```

## Variants

```blade
<x-ui.toggle variant="default">Default</x-ui.toggle>
<x-ui.toggle variant="outline">Outline</x-ui.toggle>
```

## Sizes

```blade
<x-ui.toggle size="sm">Small</x-ui.toggle>
<x-ui.toggle size="default">Default</x-ui.toggle>
<x-ui.toggle size="lg">Large</x-ui.toggle>
```

## Props

- `pressed` (boolean): Whether the toggle is pressed by default
- `variant` (string): The visual style of the toggle
  - `default`: Standard toggle style
  - `outline`: Outlined toggle style
- `size` (string): The size of the toggle
  - `default`: Standard size
  - `sm`: Small size
  - `lg`: Large size
- `class` (string): Additional CSS classes

## Accessibility
- Uses proper ARIA attributes
- Supports keyboard navigation
- Communicates toggle state to assistive technologies