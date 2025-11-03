# Separator Component

A visual divider between content.

## Usage

```blade
<x-ui.separator />
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| orientation | string | 'horizontal' | The orientation of the separator ('horizontal', 'vertical') |
| decorative | boolean | true | Whether the separator is purely decorative or has semantic meaning |
| class | string | '' | Additional CSS classes |

## Examples

### Horizontal Separator

```blade
<div>
    <div>Content above</div>
    <x-ui.separator />
    <div>Content below</div>
</div>
```

### Vertical Separator

```blade
<div class="flex h-5 items-center space-x-4">
    <div>Content left</div>
    <x-ui.separator orientation="vertical" />
    <div>Content right</div>
</div>
```

### Non-decorative Separator

```blade
<x-ui.separator :decorative="false" />
```

### Custom Styling

```blade
<x-ui.separator class="my-4" />
```