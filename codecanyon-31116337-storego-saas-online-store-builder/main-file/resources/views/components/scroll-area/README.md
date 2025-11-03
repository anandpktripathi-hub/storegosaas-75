# Scroll Area Component

Augments native scroll functionality for custom, cross-browser styling.

## Usage

```blade
<x-ui.scroll-area class="h-72 w-48 rounded-md border">
    <div class="p-4">
        <h4 class="mb-4 text-sm font-medium leading-none">Tags</h4>
        @for ($i = 1; $i <= 50; $i++)
            <div class="text-sm">Tag {{ $i }}</div>
        @endfor
    </div>
</x-ui.scroll-area>
```

## Horizontal Scrolling

```blade
<x-ui.scroll-area orientation="horizontal" class="w-96 whitespace-nowrap rounded-md border">
    <div class="flex w-max p-4">
        @for ($i = 1; $i <= 50; $i++)
            <div class="mr-4 w-48 shrink-0 rounded-md border p-4">Item {{ $i }}</div>
        @endfor
    </div>
</x-ui.scroll-area>
```

## Both Directions

```blade
<x-ui.scroll-area orientation="both" class="h-72 w-96 rounded-md border">
    <div class="w-[1000px] p-4">
        <h4 class="mb-4 text-sm font-medium leading-none">Tags</h4>
        @for ($i = 1; $i <= 50; $i++)
            <div class="text-sm">Tag {{ $i }}</div>
        @endfor
    </div>
</x-ui.scroll-area>
```

## Props

- `orientation` (string): The scroll direction
  - `vertical`: Only show vertical scrollbar (default)
  - `horizontal`: Only show horizontal scrollbar
  - `both`: Show both scrollbars
- `class` (string): Additional CSS classes for the container
- `viewportClass` (string): Additional CSS classes for the viewport

## Features

- Custom scrollbar styling
- Scrollbars that hide when not scrolling
- Support for horizontal, vertical, or both scrolling directions
- Maintains native scroll behavior and performance

## Accessibility
- Preserves native scrolling behavior
- Works with keyboard navigation
- Maintains focus management