# Skeleton Component

A placeholder for content that is loading.

## Usage

```blade
<x-ui.skeleton class="h-4 w-[250px]" />
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Skeleton

```blade
<x-ui.skeleton class="h-4 w-[250px]" />
```

### Avatar Skeleton

```blade
<x-ui.skeleton class="h-12 w-12 rounded-full" />
```

### Card Skeleton

```blade
<div class="space-y-2">
    <x-ui.skeleton class="h-10 w-[250px]" />
    <x-ui.skeleton class="h-4 w-[200px]" />
    <x-ui.skeleton class="h-4 w-[250px]" />
</div>
```

### Table Skeleton

```blade
<div class="space-y-2">
    <x-ui.skeleton class="h-4 w-full" />
    <x-ui.skeleton class="h-4 w-full" />
    <x-ui.skeleton class="h-4 w-full" />
</div>
```