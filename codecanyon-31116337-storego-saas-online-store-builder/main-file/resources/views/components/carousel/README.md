# Carousel Component

A carousel/slider component for cycling through elements like images or cards.

## Usage

```blade
<x-ui.carousel>
    <x-ui.carousel.item>
        <img src="image1.jpg" alt="Slide 1" class="h-full w-full object-cover" />
    </x-ui.carousel.item>
    <x-ui.carousel.item>
        <img src="image2.jpg" alt="Slide 2" class="h-full w-full object-cover" />
    </x-ui.carousel.item>
    <x-ui.carousel.item>
        <img src="image3.jpg" alt="Slide 3" class="h-full w-full object-cover" />
    </x-ui.carousel.item>
    
    <x-slot:controls>
        <x-ui.carousel.controls />
    </x-slot:controls>
</x-ui.carousel>
```

## Components

### Carousel
The main carousel container.

**Props:**
- `autoplay` (boolean): Whether to automatically cycle through slides
- `interval` (number): Time in milliseconds between slides when autoplay is enabled
- `class` (string): Additional CSS classes

### Carousel Item
Individual slide container.

**Props:**
- `class` (string): Additional CSS classes

### Carousel Controls
Navigation controls for the carousel.

**Props:**
- `class` (string): Additional CSS classes

## Accessibility
- Uses proper ARIA attributes
- Includes screen reader text for controls
- Supports keyboard navigation