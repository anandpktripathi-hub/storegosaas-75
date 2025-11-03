# Notification Component

A component for displaying status messages to users with different styles.

## Usage

```blade
<x-notification.index type="success" message="Operation completed successfully!" />
```

## Props

| Prop    | Type   | Default   | Description                                |
| ------- | ------ | --------- | ------------------------------------------ |
| type    | string | 'success' | Type of notification: success, error, info, warning |
| message | string | ''        | The message to display in the notification |

## Types

- **success**: Green checkmark icon for successful operations
- **error**: Red alert circle icon for errors
- **info**: Blue info icon for informational messages
- **warning**: Yellow triangle icon for warnings

## Features

- Auto-dismisses after 5 seconds
- Can be manually dismissed with the close button
- Appears with a smooth animation
- Positioned in the top-right corner of the screen
- Responsive design that works on all screen sizes