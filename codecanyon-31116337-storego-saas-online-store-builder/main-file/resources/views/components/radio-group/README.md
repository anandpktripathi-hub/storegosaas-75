# Radio Group Component

A set of checkable buttons—known as radio buttons—where no more than one can be checked.

## Usage

```blade
<x-ui.radio-group name="fruits" value="apple">
    <x-ui.radio-group.item value="apple">Apple</x-ui.radio-group.item>
    <x-ui.radio-group.item value="banana">Banana</x-ui.radio-group.item>
    <x-ui.radio-group.item value="orange">Orange</x-ui.radio-group.item>
</x-ui.radio-group>
```

## With Disabled Items

```blade
<x-ui.radio-group name="status" value="active">
    <x-ui.radio-group.item value="active">Active</x-ui.radio-group.item>
    <x-ui.radio-group.item value="inactive">Inactive</x-ui.radio-group.item>
    <x-ui.radio-group.item value="pending" :disabled="true">Pending</x-ui.radio-group.item>
</x-ui.radio-group>
```

## Radio Group Props

- `name` (string): The name of the radio group
- `value` (string): The currently selected value
- `class` (string): Additional CSS classes

## Radio Group Item Props

- `value` (string): The value of the radio button
- `id` (string): The ID of the radio button (auto-generated if not provided)
- `disabled` (boolean): Whether the radio button is disabled
- `class` (string): Additional CSS classes for the label

## Accessibility
- Uses proper ARIA attributes
- Supports keyboard navigation
- Communicates selected state to assistive technologies