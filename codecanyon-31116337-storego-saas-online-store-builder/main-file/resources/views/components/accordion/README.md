# Accordion Component

A vertically stacked set of interactive headings that each reveal a section of content.

## Usage

```blade
<x-ui.accordion>
    <x-ui.accordion.item value="item-1">
        <x-ui.accordion.trigger>Is it accessible?</x-ui.accordion.trigger>
        <x-ui.accordion.content>
            Yes. It adheres to the WAI-ARIA design pattern.
        </x-ui.accordion.content>
    </x-ui.accordion.item>
</x-ui.accordion>
```

## Props

### Accordion Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| type | string | 'single' | The type of accordion ('single' or 'multiple') |
| collapsible | boolean | true | Whether the accordion allows all items to be closed |
| defaultValue | string | null | The default expanded item value |
| class | string | '' | Additional classes to apply to the accordion |

### Accordion Item Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| value | string | '' | The unique identifier for the accordion item |
| disabled | boolean | false | Whether the accordion item is disabled |
| class | string | '' | Additional classes to apply to the item |

### Accordion Trigger Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| value | string | '' | The value of the associated accordion item |
| disabled | boolean | false | Whether the trigger is disabled |
| class | string | '' | Additional classes to apply to the trigger |

### Accordion Content Component

| Prop | Type | Default | Description |
| --- | --- | --- | --- |
| value | string | '' | The value of the associated accordion item |
| class | string | '' | Additional classes to apply to the content |

## Examples

### Single Accordion

```blade
<x-ui.accordion>
    <x-ui.accordion.item value="item-1">
        <x-ui.accordion.trigger>Is it accessible?</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-1">
            Yes. It adheres to the WAI-ARIA design pattern.
        </x-ui.accordion.content>
    </x-ui.accordion.item>
    <x-ui.accordion.item value="item-2">
        <x-ui.accordion.trigger value="item-2">Is it styled?</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-2">
            Yes. It comes with default styles that match the other components.
        </x-ui.accordion.content>
    </x-ui.accordion.item>
</x-ui.accordion>
```

### Multiple Accordion

```blade
<x-ui.accordion type="multiple">
    <x-ui.accordion.item value="item-1">
        <x-ui.accordion.trigger value="item-1">Item 1</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-1">
            Content for item 1
        </x-ui.accordion.content>
    </x-ui.accordion.item>
    <x-ui.accordion.item value="item-2">
        <x-ui.accordion.trigger value="item-2">Item 2</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-2">
            Content for item 2
        </x-ui.accordion.content>
    </x-ui.accordion.item>
</x-ui.accordion>
```

### With Default Value

```blade
<x-ui.accordion defaultValue="item-2">
    <x-ui.accordion.item value="item-1">
        <x-ui.accordion.trigger value="item-1">Item 1</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-1">
            Content for item 1
        </x-ui.accordion.content>
    </x-ui.accordion.item>
    <x-ui.accordion.item value="item-2">
        <x-ui.accordion.trigger value="item-2">Item 2</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-2">
            Content for item 2
        </x-ui.accordion.content>
    </x-ui.accordion.item>
</x-ui.accordion>
```

### Non-collapsible Accordion

```blade
<x-ui.accordion :collapsible="false" defaultValue="item-1">
    <x-ui.accordion.item value="item-1">
        <x-ui.accordion.trigger value="item-1">Item 1</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-1">
            Content for item 1
        </x-ui.accordion.content>
    </x-ui.accordion.item>
    <x-ui.accordion.item value="item-2">
        <x-ui.accordion.trigger value="item-2">Item 2</x-ui.accordion.trigger>
        <x-ui.accordion.content value="item-2">
            Content for item 2
        </x-ui.accordion.content>
    </x-ui.accordion.item>
</x-ui.accordion>
```