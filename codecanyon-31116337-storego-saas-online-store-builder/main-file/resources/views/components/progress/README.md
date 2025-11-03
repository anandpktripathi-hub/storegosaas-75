# Progress Component

A progress bar component to show the completion of a task or process.

## Usage

```blade
<x-ui.progress :value="40" />
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| value | number | 0 | The current value of the progress |
| max | number | 100 | The maximum value of the progress |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Progress

```blade
<x-ui.progress :value="40" />
```

### Custom Max Value

```blade
<x-ui.progress :value="5" :max="10" />
```

### Custom Styling

```blade
<x-ui.progress :value="60" class="h-4 bg-blue-100">
    <div class="bg-blue-500 h-full transition-all"></div>
</x-ui.progress>
```

### With Label

```blade
<div>
    <div class="flex justify-between mb-1">
        <span class="text-sm font-medium">Progress</span>
        <span class="text-sm font-medium">75%</span>
    </div>
    <x-ui.progress :value="75" />
</div>
```

### Indeterminate Progress

```blade
<x-ui.progress class="animate-pulse" />
```