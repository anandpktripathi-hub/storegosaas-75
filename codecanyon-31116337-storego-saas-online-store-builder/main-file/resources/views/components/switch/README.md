# Switch Component

A control that allows the user to toggle between checked and not checked.

## Usage

```blade
<x-ui.switch />
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| checked | boolean | false | Whether the switch is checked |
| disabled | boolean | false | Whether the switch is disabled |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Switch

```blade
<x-ui.switch />
```

### Checked Switch

```blade
<x-ui.switch :checked="true" />
```

### Disabled Switch

```blade
<x-ui.switch disabled />
```

### With Label

```blade
<div class="flex items-center space-x-2">
    <x-ui.switch id="airplane-mode" />
    <label for="airplane-mode">Airplane Mode</label>
</div>
```

### Form Integration

```blade
<form>
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <label for="wifi">Wi-Fi</label>
            <x-ui.switch id="wifi" name="wifi" :checked="true" />
        </div>
        <div class="flex items-center justify-between">
            <label for="bluetooth">Bluetooth</label>
            <x-ui.switch id="bluetooth" name="bluetooth" />
        </div>
        <div class="flex items-center justify-between">
            <label for="airplane-mode">Airplane Mode</label>
            <x-ui.switch id="airplane-mode" name="airplane_mode" disabled />
        </div>
    </div>
</form>
```