# Label Component

Renders an accessible label associated with controls.

## Usage

```blade
<x-ui.label for="email">Email</x-ui.label>
<x-ui.input id="email" type="email" />
```

## Required Fields

```blade
<x-ui.label for="email" :required="true">Email</x-ui.label>
<x-ui.input id="email" type="email" required />
```

## Props

- `for` (string): The ID of the associated form control
- `required` (boolean): Whether to show a required indicator
- `class` (string): Additional CSS classes

## Accessibility
- Associates labels with form controls
- Indicates required fields
- Maintains proper styling when form controls are disabled