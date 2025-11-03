# Select Component

A select component that allows users to select from a list of options.

## Usage

```blade
<x-ui.select name="fruit">
    <x-ui.select.option value="apple">Apple</x-ui.select.option>
    <x-ui.select.option value="banana">Banana</x-ui.select.option>
    <x-ui.select.option value="orange">Orange</x-ui.select.option>
</x-ui.select>
```

## Props

### Select Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| placeholder | string | 'Select an option' | The placeholder text to display when no option is selected |
| disabled | boolean | false | Whether the select is disabled |
| error | boolean | false | Whether the select has an error state |
| size | string | 'default' | The size of the select ('sm' or 'default') |
| class | string | '' | Additional classes to apply to the select |

### Option Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| value | string | '' | The value of the option |
| disabled | boolean | false | Whether the option is disabled |
| selected | boolean | false | Whether the option is selected |

### Group Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| class | string | '' | Additional classes to apply to the group |

### Label Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| class | string | '' | Additional classes to apply to the label |

### Separator Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| class | string | '' | Additional classes to apply to the separator |

## Examples

### Basic Usage

```blade
<x-ui.select name="fruit">
    <x-ui.select.option value="apple">Apple</x-ui.select.option>
    <x-ui.select.option value="banana">Banana</x-ui.select.option>
    <x-ui.select.option value="orange">Orange</x-ui.select.option>
</x-ui.select>
```

### With Custom Placeholder

```blade
<x-ui.select name="country" placeholder="Select a country">
    <x-ui.select.option value="us">United States</x-ui.select.option>
    <x-ui.select.option value="ca">Canada</x-ui.select.option>
    <x-ui.select.option value="mx">Mexico</x-ui.select.option>
</x-ui.select>
```

### With Groups and Labels

```blade
<x-ui.select name="fruit">
    <x-ui.select.group>
        <x-ui.select.label>Fruits</x-ui.select.label>
        <x-ui.select.option value="apple">Apple</x-ui.select.option>
        <x-ui.select.option value="banana">Banana</x-ui.select.option>
    </x-ui.select.group>
    <x-ui.select.separator />
    <x-ui.select.group>
        <x-ui.select.label>Vegetables</x-ui.select.label>
        <x-ui.select.option value="carrot">Carrot</x-ui.select.option>
        <x-ui.select.option value="broccoli">Broccoli</x-ui.select.option>
    </x-ui.select.group>
</x-ui.select>
```

### With Alpine.js Event Handling

```blade
<div x-data="{ selectedValue: '', selectedLabel: '' }">
    <x-ui.select name="demo" @select-changed.window="selectedValue = $event.detail.value; selectedLabel = $event.detail.label">
        <x-ui.select.option value="option1">First Option</x-ui.select.option>
        <x-ui.select.option value="option2">Second Option</x-ui.select.option>
    </x-ui.select>
    
    <div class="mt-2">
        <p x-text="'Selected value: ' + selectedValue"></p>
        <p x-text="'Selected label: ' + selectedLabel"></p>
    </div>
</div>
```