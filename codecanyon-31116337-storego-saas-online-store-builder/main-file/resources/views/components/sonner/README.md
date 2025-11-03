# Sonner Component

An opinionated toast component for React, ported to Laravel Blade with Alpine.js.

## Usage

First, include the component in your layout:

```blade
<x-ui.sonner position="bottom-right" />
```

Then, use the JavaScript API to show toasts:

```javascript
// Basic toast
toast('Event has been created');

// With title
toast({
    title: 'Event Created',
    description: 'Your event has been successfully created.'
});

// Success toast
toast.success('Profile updated successfully');

// Error toast
toast.error('Failed to save changes');

// Custom duration (in milliseconds)
toast({
    title: 'Custom Duration',
    description: 'This toast will disappear in 10 seconds',
    duration: 10000
});

// Custom variant
toast({
    title: 'Custom Style',
    description: 'This is a primary toast',
    variant: 'primary'
});
```

## Props

- `position` (string): Where to display the toasts
  - `top-left`
  - `top-center`
  - `top-right`
  - `bottom-left`
  - `bottom-center`
  - `bottom-right` (default)
- `class` (string): Additional CSS classes

## Toast Options

- `title` (string): Toast title
- `description` (string): Toast description
- `variant` (string): Toast style variant
  - `default`
  - `destructive`
  - `primary`
  - `secondary`
- `duration` (number): How long the toast should remain visible in milliseconds (default: 5000)
- `icon` (string): HTML string for a custom icon

## Features

- Multiple positions
- Custom styling with variants
- Auto-dismiss with configurable duration
- Success and error helpers
- Smooth animations
- Accessible with proper ARIA attributes

## Accessibility
- Uses proper ARIA role="alert"
- Includes screen reader text for close button
- Manages focus appropriately