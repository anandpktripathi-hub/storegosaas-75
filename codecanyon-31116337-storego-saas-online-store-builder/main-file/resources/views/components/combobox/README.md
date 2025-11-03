# Combobox Component

An autocomplete input with dropdown selection options.

## Usage

```blade
@php
$countries = [
    ['value' => 'us', 'label' => 'United States'],
    ['value' => 'ca', 'label' => 'Canada'],
    ['value' => 'mx', 'label' => 'Mexico'],
    ['value' => 'uk', 'label' => 'United Kingdom'],
    ['value' => 'fr', 'label' => 'France'],
];
@endphp

<x-ui.combobox 
    name="country" 
    :options="$countries" 
    :selected="['value' => 'us', 'label' => 'United States']" 
    placeholder="Select a country" 
/>
```

## Props

- `name` (string): The name attribute for the hidden input
- `id` (string): The ID attribute (defaults to name if not provided)
- `options` (array): Array of options with value and label keys
- `selected` (array|null): The currently selected option
- `placeholder` (string): Placeholder text when no option is selected
- `class` (string): Additional CSS classes

## Features

- Searchable dropdown
- Keyboard navigation
- Selected item highlighting
- No results message
- Accessible design

## Accessibility
- Uses proper ARIA attributes
- Supports keyboard navigation
- Manages focus appropriately