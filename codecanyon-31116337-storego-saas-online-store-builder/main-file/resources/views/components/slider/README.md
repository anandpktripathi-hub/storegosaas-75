# Slider Component

A slider component for selecting a value from a range.

## Usage

```blade
<x-ui.slider :min="0" :max="100" :defaultValue="50" />
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| min | number | 0 | The minimum value of the slider |
| max | number | 100 | The maximum value of the slider |
| step | number | 1 | The step value of the slider |
| defaultValue | number | null | The default value of the slider |
| value | number | null | The controlled value of the slider |
| disabled | boolean | false | Whether the slider is disabled |
| class | string | '' | Additional CSS classes |

## Events

| Name | Description |
| ---- | ----------- |
| slider-change | Fired when the slider value changes |

## Examples

### Basic Slider

```blade
<x-ui.slider :min="0" :max="100" :defaultValue="50" />
```

### With Step

```blade
<x-ui.slider :min="0" :max="100" :step="10" :defaultValue="50" />
```

### Disabled

```blade
<x-ui.slider :min="0" :max="100" :defaultValue="50" :disabled="true" />
```

### With Value Display

```blade
<div x-data="{ value: 50 }">
    <div class="flex items-center justify-between">
        <label for="volume" class="text-sm font-medium">Volume</label>
        <span class="text-sm text-muted-foreground" x-text="value"></span>
    </div>
    <x-ui.slider 
        id="volume" 
        :min="0" 
        :max="100" 
        :defaultValue="50" 
        @slider-change="value = $event.detail"
    />
</div>
```

### Custom Range

```blade
<div x-data="{ value: 0.5 }">
    <div class="flex items-center justify-between">
        <label for="opacity" class="text-sm font-medium">Opacity</label>
        <span class="text-sm text-muted-foreground" x-text="value"></span>
    </div>
    <x-ui.slider 
        id="opacity" 
        :min="0" 
        :max="1" 
        :step="0.01" 
        :defaultValue="0.5" 
        @slider-change="value = $event.detail"
    />
</div>
```