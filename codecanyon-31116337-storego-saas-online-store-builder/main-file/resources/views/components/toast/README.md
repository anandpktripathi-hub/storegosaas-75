# Toast Component

A toast component for displaying brief notifications.

## Usage

```blade
<x-ui.toast>
    <x-ui.toast.title>Toast Title</x-ui.toast.title>
    <x-ui.toast.description>Toast description text goes here.</x-ui.toast.description>
    <x-ui.toast.close />
</x-ui.toast>
```

## Components

### Toast
The main toast container.

**Props:**
- `variant` (string): The visual style of the toast
  - `default`: Standard toast style
  - `destructive`: Red toast for errors or warnings
- `class` (string): Additional CSS classes

### Toast Title
The title of the toast.

**Props:**
- `class` (string): Additional CSS classes

### Toast Description
The description text of the toast.

**Props:**
- `class` (string): Additional CSS classes

### Toast Close
A close button for dismissing the toast.

**Props:**
- `class` (string): Additional CSS classes

## Accessibility
- Uses proper ARIA role="alert"
- Includes screen reader text for close button
- Manages focus appropriately