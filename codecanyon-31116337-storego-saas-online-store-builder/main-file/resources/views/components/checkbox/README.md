# Checkbox Component

A control that allows the user to toggle between checked and not checked.

## Usage

```blade
<x-ui.checkbox id="terms" name="terms" />
```

## With Label

```blade
<div class="flex items-center space-x-2">
    <x-ui.checkbox id="terms" name="terms" />
    <label for="terms" class="text-sm font-medium leading-none peer-disabled:cursor-not-allowed peer-disabled:opacity-70">
        Accept terms and conditions
    </label>
</div>
```

## Checked State

```blade
<x-ui.checkbox id="checked" name="checked" :checked="true" />
```

## Disabled State

```blade
<x-ui.checkbox id="disabled" name="disabled" :disabled="true" />
```

## Props

- `checked` (boolean): Whether the checkbox is checked (default: false)
- `disabled` (boolean): Whether the checkbox is disabled (default: false)
- `name` (string): The name attribute for the checkbox
- `value` (string): The value attribute for the checkbox
- `class` (string): Additional CSS classes

## Features

- Toggle between checked and unchecked states
- Keyboard navigation support
- Disabled state styling
- Customizable appearance

## Accessibility
- Uses proper ARIA attributes
- Supports keyboard navigation
- Proper focus states