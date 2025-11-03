# Aspect Ratio Component

A component for maintaining a consistent width/height ratio.

## Usage

```blade
<x-ui.aspect-ratio ratio="16/9">
    <img src="image.jpg" alt="Image" class="object-cover w-full h-full" />
</x-ui.aspect-ratio>
```

## Props

- `ratio` (string): The aspect ratio to maintain (default: "16/9")
  - Common ratios: "16/9", "4/3", "1/1", "3/4", "9/16"
- `class` (string): Additional CSS classes

## Examples

### Basic Usage
```blade
<x-ui.aspect-ratio ratio="16/9">
    <img src="image.jpg" alt="Image" class="object-cover w-full h-full" />
</x-ui.aspect-ratio>
```

### Different Ratios
```blade
<!-- Square -->
<x-ui.aspect-ratio ratio="1/1">
    <img src="square.jpg" alt="Square" class="object-cover w-full h-full" />
</x-ui.aspect-ratio>

<!-- Portrait -->
<x-ui.aspect-ratio ratio="3/4">
    <img src="portrait.jpg" alt="Portrait" class="object-cover w-full h-full" />
</x-ui.aspect-ratio>

<!-- Landscape -->
<x-ui.aspect-ratio ratio="4/3">
    <img src="landscape.jpg" alt="Landscape" class="object-cover w-full h-full" />
</x-ui.aspect-ratio>
```

### Common Use Cases
```blade
<!-- Video Container -->
<x-ui.aspect-ratio ratio="16/9">
    <iframe
        src="https://www.youtube.com/embed/..."
        class="w-full h-full"
        allowfullscreen
    ></iframe>
</x-ui.aspect-ratio>

<!-- Card with Image -->
<div class="w-[300px]">
    <x-ui.aspect-ratio ratio="4/3">
        <img src="card.jpg" alt="Card" class="object-cover w-full h-full rounded-t-lg" />
    </x-ui.aspect-ratio>
    <div class="p-4">
        <h3>Card Title</h3>
        <p>Card content</p>
    </div>
</div>
``` 