# Toggle Group Component

A set of two-state buttons that can be toggled on or off.

## Usage

### Single Toggle Group

```blade
<x-ui.toggle-group type="single" defaultValue="center">
    <x-ui.toggle-group.item value="left">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><line x1="21" y1="6" x2="3" y2="6"/><line x1="15" y1="12" x2="3" y2="12"/><line x1="17" y1="18" x2="3" y2="18"/></svg>
        <span class="sr-only">Left</span>
    </x-ui.toggle-group.item>
    <x-ui.toggle-group.item value="center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><line x1="21" y1="6" x2="3" y2="6"/><line x1="18" y1="12" x2="6" y2="12"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
        <span class="sr-only">Center</span>
    </x-ui.toggle-group.item>
    <x-ui.toggle-group.item value="right">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><line x1="21" y1="6" x2="3" y2="6"/><line x1="21" y1="12" x2="9" y2="12"/><line x1="21" y1="18" x2="3" y2="18"/></svg>
        <span class="sr-only">Right</span>
    </x-ui.toggle-group.item>
</x-ui.toggle-group>
```

### Multiple Toggle Group

```blade
<x-ui.toggle-group type="multiple" :defaultValue="['bold', 'italic']">
    <x-ui.toggle-group.item value="bold">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M6 4h8a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/><path d="M6 12h9a4 4 0 0 1 4 4 4 4 0 0 1-4 4H6z"/></svg>
        <span class="sr-only">Bold</span>
    </x-ui.toggle-group.item>
    <x-ui.toggle-group.item value="italic">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><line x1="19" y1="4" x2="10" y2="4"/><line x1="14" y1="20" x2="5" y2="20"/><line x1="15" y1="4" x2="9" y2="20"/></svg>
        <span class="sr-only">Italic</span>
    </x-ui.toggle-group.item>
    <x-ui.toggle-group.item value="underline">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4"><path d="M6 3v7a6 6 0 0 0 6 6 6 6 0 0 0 6-6V3"/><line x1="4" y1="21" x2="20" y2="21"/></svg>
        <span class="sr-only">Underline</span>
    </x-ui.toggle-group.item>
</x-ui.toggle-group>
```

## Toggle Group Props

- `type` (string): The type of toggle group
  - `single`: Only one item can be selected at a time
  - `multiple`: Multiple items can be selected
- `value` (string|array): The controlled value of the toggle group
- `defaultValue` (string|array): The default value of the toggle group
- `variant` (string): The visual style of the toggle group
- `size` (string): The size of the toggle group
- `class` (string): Additional CSS classes

## Toggle Group Item Props

- `value` (string): The value of the toggle item
- `variant` (string): The visual style of the toggle item
  - `default`: Standard toggle style
  - `outline`: Outlined toggle style
- `size` (string): The size of the toggle item
  - `default`: Standard size
  - `sm`: Small size
  - `lg`: Large size
- `disabled` (boolean): Whether the toggle item is disabled
- `class` (string): Additional CSS classes

## Accessibility
- Uses proper ARIA attributes
- Supports keyboard navigation
- Communicates toggle state to assistive technologies