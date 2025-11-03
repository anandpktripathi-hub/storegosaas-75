# Date Picker Component

A date picker component with calendar dropdown.

## Usage

```blade
<x-ui.date-picker name="event_date" placeholder="Select event date" />
```

## With Default Value

```blade
<x-ui.date-picker name="start_date" value="2023-06-15" />
```

## With Custom Format

```blade
<x-ui.date-picker name="custom_format_date" format="MM/DD/YYYY" placeholder="MM/DD/YYYY" />
```

## Disabled State

```blade
<x-ui.date-picker name="disabled_date" placeholder="Not available" disabled />
```

## Props

- `name` (string): The name attribute for the hidden input field (default: 'date')
- `value` (string): The initial date value in YYYY-MM-DD format
- `placeholder` (string): Placeholder text when no date is selected (default: 'Pick a date')
- `format` (string): The date format (default: 'YYYY-MM-DD')
- `disabled` (boolean): Whether the date picker is disabled
- `class` (string): Additional CSS classes

## Features

- Calendar dropdown for date selection
- Month navigation
- Today and selected date highlighting
- Keyboard support (Escape to close)
- Formatted date display
- Hidden input with ISO date format for form submission
- Disabled state support
- Custom date format

## Accessibility
- Proper focus management
- Keyboard navigation support
- Screen reader announcements
- ARIA attributes