# Popover Component

A popover is a non-modal dialog that floats around a trigger element.

## Usage

```blade
<x-ui.popover>
    <x-ui.popover.trigger>
        <x-ui.button>Open Popover</x-ui.button>
    </x-ui.popover.trigger>
    <x-ui.popover.content>
        <div class="grid gap-4">
            <div class="space-y-2">
                <h4 class="font-medium leading-none">Dimensions</h4>
                <p class="text-sm text-muted-foreground">Set the dimensions for the layer.</p>
            </div>
            <div class="grid gap-2">
                <div class="grid grid-cols-3 items-center gap-4">
                    <label for="width">Width</label>
                    <input id="width" type="number" class="col-span-2 h-8" />
                </div>
                <div class="grid grid-cols-3 items-center gap-4">
                    <label for="height">Height</label>
                    <input id="height" type="number" class="col-span-2 h-8" />
                </div>
            </div>
        </div>
    </x-ui.popover.content>
</x-ui.popover>
```

## Components

### Popover

The main container for the popover.

```blade
<x-ui.popover>
    <!-- Content -->
</x-ui.popover>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| open | boolean | false | Whether the popover is open by default |

### Popover Trigger

The button that toggles the popover.

```blade
<x-ui.popover.trigger>
    <x-ui.button>Open Popover</x-ui.button>
</x-ui.popover.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Popover Content

The content of the popover.

```blade
<x-ui.popover.content>
    <!-- Content -->
</x-ui.popover.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| align | string | 'center' | The alignment of the popover ('start', 'center', 'end') |
| sideOffset | number | 4 | The distance in pixels from the trigger |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Popover

```blade
<x-ui.popover>
    <x-ui.popover.trigger>
        <x-ui.button>Open Popover</x-ui.button>
    </x-ui.popover.trigger>
    <x-ui.popover.content>
        <p>This is the content of the popover.</p>
    </x-ui.popover.content>
</x-ui.popover>
```

### With Form

```blade
<x-ui.popover>
    <x-ui.popover.trigger>
        <x-ui.button>Edit Profile</x-ui.button>
    </x-ui.popover.trigger>
    <x-ui.popover.content>
        <div class="grid gap-4">
            <div class="space-y-2">
                <h4 class="font-medium leading-none">Profile</h4>
                <p class="text-sm text-muted-foreground">Update your profile information.</p>
            </div>
            <div class="grid gap-2">
                <div class="grid grid-cols-3 items-center gap-4">
                    <label for="name">Name</label>
                    <input id="name" type="text" class="col-span-2 h-8" />
                </div>
                <div class="grid grid-cols-3 items-center gap-4">
                    <label for="username">Username</label>
                    <input id="username" type="text" class="col-span-2 h-8" />
                </div>
            </div>
            <x-ui.button size="sm">Save</x-ui.button>
        </div>
    </x-ui.popover.content>
</x-ui.popover>
```

### Different Alignments

```blade
<div class="flex justify-between">
    <x-ui.popover>
        <x-ui.popover.trigger>
            <x-ui.button>Start</x-ui.button>
        </x-ui.popover.trigger>
        <x-ui.popover.content align="start">
            <p>This popover is aligned to the start.</p>
        </x-ui.popover.content>
    </x-ui.popover>

    <x-ui.popover>
        <x-ui.popover.trigger>
            <x-ui.button>Center</x-ui.button>
        </x-ui.popover.trigger>
        <x-ui.popover.content align="center">
            <p>This popover is aligned to the center.</p>
        </x-ui.popover.content>
    </x-ui.popover>

    <x-ui.popover>
        <x-ui.popover.trigger>
            <x-ui.button>End</x-ui.button>
        </x-ui.popover.trigger>
        <x-ui.popover.content align="end">
            <p>This popover is aligned to the end.</p>
        </x-ui.popover.content>
    </x-ui.popover>
</div>
```