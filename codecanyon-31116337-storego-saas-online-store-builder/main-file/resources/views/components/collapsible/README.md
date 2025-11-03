# Collapsible Component

An expandable/collapsible component for toggling content visibility.

## Usage

```blade
<x-ui.collapsible>
    <x-ui.collapsible.trigger>
        Toggle Content
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 transition-transform" :class="{'rotate-180': open}"><path d="m6 9 6 6 6-6"/></svg>
    </x-ui.collapsible.trigger>
    <x-ui.collapsible.content>
        This content can be shown or hidden.
    </x-ui.collapsible.content>
</x-ui.collapsible>
```

## Components

### Collapsible
The main wrapper component that manages the state.

**Props:**
- `open` (boolean): Whether the collapsible is open by default
- `class` (string): Additional CSS classes

### Collapsible Trigger
The button that toggles the collapsible state.

**Props:**
- `class` (string): Additional CSS classes

### Collapsible Content
The content that will be shown or hidden.

**Props:**
- `class` (string): Additional CSS classes

## Accessibility
- Uses proper ARIA attributes
- Supports keyboard navigation
- Maintains focus management