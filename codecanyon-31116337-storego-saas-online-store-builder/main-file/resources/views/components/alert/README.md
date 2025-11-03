# Alert Component

A component that displays a brief, important message in a way that attracts the user's attention.

## Usage

```blade
<x-ui.alert>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/>
        <line x1="12" y1="17" x2="12.01" y2="17"/>
    </svg>
    <x-ui.alert.title>Alert Title</x-ui.alert.title>
    <x-ui.alert.description>Alert Description</x-ui.alert.description>
</x-ui.alert>
```

## Components

### Alert

The main container for the alert.

```blade
<x-ui.alert>
    <!-- Content -->
</x-ui.alert>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| variant | string | 'default' | The variant of the alert ('default', 'destructive') |
| class | string | '' | Additional CSS classes |

### Alert Title

The title of the alert.

```blade
<x-ui.alert.title>Alert Title</x-ui.alert.title>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Alert Description

The description of the alert.

```blade
<x-ui.alert.description>Alert Description</x-ui.alert.description>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Default Alert

```blade
<x-ui.alert>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/>
        <line x1="12" y1="17" x2="12.01" y2="17"/>
    </svg>
    <x-ui.alert.title>Alert</x-ui.alert.title>
    <x-ui.alert.description>This is a default alert.</x-ui.alert.description>
</x-ui.alert>
```

### Destructive Alert

```blade
<x-ui.alert variant="destructive">
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/>
        <line x1="12" y1="17" x2="12.01" y2="17"/>
    </svg>
    <x-ui.alert.title>Error</x-ui.alert.title>
    <x-ui.alert.description>This is a destructive alert.</x-ui.alert.description>
</x-ui.alert>
```

### Without Icon

```blade
<x-ui.alert>
    <x-ui.alert.title>Note</x-ui.alert.title>
    <x-ui.alert.description>This is an alert without an icon.</x-ui.alert.description>
</x-ui.alert>
```