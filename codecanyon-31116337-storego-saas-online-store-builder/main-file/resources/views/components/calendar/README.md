# Calendar Component

A calendar component for date picking.

## Usage

```blade
<x-ui.calendar />
```

## Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| showOutsideDays | boolean | true | Whether to show days from the previous and next months |
| class | string | '' | Additional CSS classes |

## Events

| Name | Description |
| ---- | ----------- |
| calendar-select | Fired when a date is selected, with the selected date in ISO format (YYYY-MM-DD) |

## Examples

### Basic Calendar

```blade
<x-ui.calendar />
```

### Without Outside Days

```blade
<x-ui.calendar :showOutsideDays="false" />
```

### With Selected Date

```blade
<div x-data="{ selectedDate: '' }">
    <x-ui.calendar @calendar-select="selectedDate = $event.detail" />
    <div class="mt-4">
        Selected date: <span x-text="selectedDate"></span>
    </div>
</div>
```

### Date Picker

```blade
<div x-data="{ open: false, date: '' }">
    <x-ui.popover>
        <x-ui.popover.trigger>
            <x-ui.button>
                <span x-text="date || 'Pick a date'"></span>
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="ml-2 size-4">
                    <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                    <line x1="16" x2="16" y1="2" y2="6"/>
                    <line x1="8" x2="8" y1="2" y2="6"/>
                    <line x1="3" x2="21" y1="10" y2="10"/>
                </svg>
            </x-ui.button>
        </x-ui.popover.trigger>
        <x-ui.popover.content class="w-auto p-0">
            <x-ui.calendar @calendar-select="date = $event.detail; open = false" />
        </x-ui.popover.content>
    </x-ui.popover>
</div>
```

### Date Range Picker

```blade
<div x-data="{ startDate: '', endDate: '', selecting: 'start' }">
    <div class="flex items-center gap-2">
        <x-ui.popover>
            <x-ui.popover.trigger>
                <x-ui.button>
                    <span x-text="startDate || 'Start date'"></span>
                </x-ui.button>
            </x-ui.popover.trigger>
            <x-ui.popover.content class="w-auto p-0">
                <x-ui.calendar @calendar-select="startDate = $event.detail; selecting = 'end'" />
            </x-ui.popover.content>
        </x-ui.popover>
        <span>to</span>
        <x-ui.popover>
            <x-ui.popover.trigger>
                <x-ui.button>
                    <span x-text="endDate || 'End date'"></span>
                </x-ui.button>
            </x-ui.popover.trigger>
            <x-ui.popover.content class="w-auto p-0">
                <x-ui.calendar @calendar-select="endDate = $event.detail; selecting = 'start'" />
            </x-ui.popover.content>
        </x-ui.popover>
    </div>
</div>
```