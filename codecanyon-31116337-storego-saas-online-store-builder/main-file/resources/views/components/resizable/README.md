# Resizable Component

Accessible resizable panels.

## Usage

### Horizontal Resizing

```blade
<x-ui.resizable direction="horizontal" class="h-[500px] max-w-3xl border rounded-lg">
    <x-ui.resizable.panel defaultSize="50%" class="p-6">
        <div class="h-full rounded-md border border-dashed flex items-center justify-center">
            Panel 1
        </div>
    </x-ui.resizable.panel>
    
    <x-ui.resizable.handle />
    
    <x-ui.resizable.panel class="p-6">
        <div class="h-full rounded-md border border-dashed flex items-center justify-center">
            Panel 2
        </div>
    </x-ui.resizable.panel>
</x-ui.resizable>
```

### Vertical Resizing

```blade
<x-ui.resizable direction="vertical" class="h-[500px] max-w-3xl border rounded-lg">
    <x-ui.resizable.panel defaultSize="50%" class="p-6">
        <div class="h-full rounded-md border border-dashed flex items-center justify-center">
            Panel 1
        </div>
    </x-ui.resizable.panel>
    
    <x-ui.resizable.handle direction="vertical" />
    
    <x-ui.resizable.panel class="p-6">
        <div class="h-full rounded-md border border-dashed flex items-center justify-center">
            Panel 2
        </div>
    </x-ui.resizable.panel>
</x-ui.resizable>
```

### Both Directions

```blade
<x-ui.resizable direction="both" class="h-[500px] max-w-3xl border rounded-lg">
    <x-ui.resizable.panel defaultSize="50%" class="p-6">
        <div class="h-full rounded-md border border-dashed flex items-center justify-center">
            Panel 1
        </div>
    </x-ui.resizable.panel>
    
    <x-ui.resizable.handle direction="vertical" />
    
    <x-ui.resizable.panel class="p-6">
        <div class="h-full rounded-md border border-dashed flex items-center justify-center">
            Panel 2
        </div>
    </x-ui.resizable.panel>
</x-ui.resizable>
```

## Resizable Props

- `direction` (string): The resize direction
  - `horizontal`: Horizontal resizing only
  - `vertical`: Vertical resizing only
  - `both`: Both horizontal and vertical resizing
- `class` (string): Additional CSS classes

## Resizable Panel Props

- `defaultSize` (string): Initial size of the panel (e.g., '50%', '200px')
- `minSize` (number): Minimum size in pixels
- `maxSize` (number): Maximum size in pixels
- `class` (string): Additional CSS classes

## Resizable Handle Props

- `direction` (string): The handle direction
  - `horizontal`: Horizontal handle (for left/right resizing)
  - `vertical`: Vertical handle (for up/down resizing)
- `withHandle` (boolean): Whether to show the handle indicator
- `class` (string): Additional CSS classes

## Features

- Horizontal and vertical resizing
- Multiple panels support
- Minimum and maximum size constraints
- Customizable handles
- Responsive design

## Accessibility
- Proper cursor indicators
- Keyboard support for resizing
- Focus management