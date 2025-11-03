# Input Component

Displays a form input field.

## Usage

```blade
<x-ui.input type="text" placeholder="Enter your name" />
```

## With Label

```blade
<div class="grid w-full max-w-sm items-center gap-1.5">
    <x-ui.label for="email">Email</x-ui.label>
    <x-ui.input type="email" id="email" placeholder="Email" />
</div>
```

## Input Types

```blade
<x-ui.input type="text" placeholder="Text" />
<x-ui.input type="email" placeholder="Email" />
<x-ui.input type="password" placeholder="Password" />
<x-ui.input type="number" placeholder="Number" />
<x-ui.input type="date" />
<x-ui.input type="file" />
```

## Disabled

```blade
<x-ui.input disabled type="text" placeholder="Disabled" />
```

## With Error State

```blade
<x-ui.input :error="true" type="email" placeholder="Invalid email" />
```

## Different Sizes

```blade
<x-ui.input size="sm" placeholder="Small" />
<x-ui.input size="default" placeholder="Default" />
<x-ui.input size="lg" placeholder="Large" />
```

## Props

- `type` (string): The type of the input (default: 'text')
- `variant` (string): The variant of the input (default: 'default')
  - Options: 'default', 'error'
- `size` (string): The size of the input (default: 'default')
  - Options: 'sm', 'default', 'lg'
- `disabled` (boolean): Whether the input is disabled (default: false)
- `error` (boolean): Whether to show the input in an error state (default: false)
- `class` (string): Additional CSS classes

## Features

- Support for all HTML input types
- Multiple size variants
- Error state styling
- Disabled state
- File input styling
- Responsive design

## Accessibility
- Proper focus states
- Disabled state styling
- Can be paired with labels for better accessibility