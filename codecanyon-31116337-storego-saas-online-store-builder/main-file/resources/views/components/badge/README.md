# Badge Component

A small visual indicator for highlighting status, counts, or labels.

## Usage

```blade
<x-ui.badge>Badge</x-ui.badge>
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| variant | string | 'default' | The variant of the badge ('default', 'secondary', 'destructive', 'outline') |
| class | string | '' | Additional CSS classes |

## Examples

### Default Badge

```blade
<x-ui.badge>Badge</x-ui.badge>
```

### Secondary Badge

```blade
<x-ui.badge variant="secondary">Secondary</x-ui.badge>
```

### Destructive Badge

```blade
<x-ui.badge variant="destructive">Destructive</x-ui.badge>
```

### Outline Badge

```blade
<x-ui.badge variant="outline">Outline</x-ui.badge>
```

### With Icons

```blade
<x-ui.badge>
    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-3">
        <path d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2 2 6.477 2 12s4.477 10 10 10z"/>
        <path d="m9 12 2 2 4-4"/>
    </svg>
    Success
</x-ui.badge>
```

### Custom Styling

```blade
<x-ui.badge class="bg-blue-500 text-white">Custom</x-ui.badge>
```