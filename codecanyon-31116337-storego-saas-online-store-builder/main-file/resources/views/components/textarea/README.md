# Textarea Component

Displays a form textarea control.

## Usage

```blade
<x-ui.textarea placeholder="Type your message here." />
```

## With Label

```blade
<div class="grid w-full gap-1.5">
    <x-ui.label for="message">Your message</x-ui.label>
    <x-ui.textarea id="message" placeholder="Type your message here." />
</div>
```

## With Custom Rows

```blade
<x-ui.textarea :rows="5" placeholder="Type your message here." />
```

## Disabled

```blade
<x-ui.textarea disabled placeholder="You cannot edit this field." />
```

## With Error State

```blade
<x-ui.textarea :error="true" placeholder="This field has an error." />
```

## Different Sizes

```blade
<x-ui.textarea size="sm" placeholder="Small textarea" />
<x-ui.textarea size="default" placeholder="Default textarea" />
<x-ui.textarea size="lg" placeholder="Large textarea" />
```

## Props

- `variant` (string): The variant of the textarea (default: 'default')
  - Options: 'default', 'error'
- `size` (string): The size of the textarea (default: 'default')
  - Options: 'sm', 'default', 'lg'
- `disabled` (boolean): Whether the textarea is disabled (default: false)
- `error` (boolean): Whether to show the textarea in an error state (default: false)
- `rows` (number): The number of visible text lines (default: 3)
- `class` (string): Additional CSS classes

## Features

- Multiple size variants
- Error state styling
- Disabled state
- Customizable number of rows
- Responsive design

## Accessibility
- Proper focus states
- Disabled state styling
- Can be paired with labels for better accessibility