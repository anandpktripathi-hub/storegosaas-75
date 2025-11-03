# Hover Card Component

A card that appears when the user hovers over a trigger element.

## Usage

```blade
<x-ui.hover-card>
    <x-ui.hover-card.trigger>
        <x-ui.button>Hover me</x-ui.button>
    </x-ui.hover-card.trigger>
    <x-ui.hover-card.content>
        <div class="space-y-2">
            <h4 class="text-sm font-semibold">@shadcn</h4>
            <p class="text-sm">The creator of shadcn/ui.</p>
        </div>
    </x-ui.hover-card.content>
</x-ui.hover-card>
```

## Components

### Hover Card

The main container for the hover card.

```blade
<x-ui.hover-card>
    <!-- Content -->
</x-ui.hover-card>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| openDelay | number | 700 | The delay in milliseconds before showing the hover card |
| closeDelay | number | 300 | The delay in milliseconds before hiding the hover card |

### Hover Card Trigger

The element that triggers the hover card.

```blade
<x-ui.hover-card.trigger>
    <x-ui.button>Hover me</x-ui.button>
</x-ui.hover-card.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Hover Card Content

The content of the hover card.

```blade
<x-ui.hover-card.content>
    <!-- Content -->
</x-ui.hover-card.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| align | string | 'center' | The alignment of the hover card ('start', 'center', 'end') |
| sideOffset | number | 4 | The distance in pixels from the trigger |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Hover Card

```blade
<x-ui.hover-card>
    <x-ui.hover-card.trigger>
        <x-ui.button>Hover me</x-ui.button>
    </x-ui.hover-card.trigger>
    <x-ui.hover-card.content>
        <div class="space-y-2">
            <h4 class="text-sm font-semibold">@shadcn</h4>
            <p class="text-sm">The creator of shadcn/ui.</p>
        </div>
    </x-ui.hover-card.content>
</x-ui.hover-card>
```

### User Profile Hover Card

```blade
<x-ui.hover-card>
    <x-ui.hover-card.trigger>
        <div class="flex items-center gap-2">
            <x-ui.avatar>
                <x-ui.avatar.image src="https://github.com/shadcn.png" alt="@shadcn" />
                <x-ui.avatar.fallback>CN</x-ui.avatar.fallback>
            </x-ui.avatar>
            <span>@shadcn</span>
        </div>
    </x-ui.hover-card.trigger>
    <x-ui.hover-card.content>
        <div class="flex justify-between space-x-4">
            <x-ui.avatar>
                <x-ui.avatar.image src="https://github.com/shadcn.png" alt="@shadcn" />
                <x-ui.avatar.fallback>CN</x-ui.avatar.fallback>
            </x-ui.avatar>
            <div class="space-y-1">
                <h4 class="text-sm font-semibold">@shadcn</h4>
                <p class="text-sm">The creator of shadcn/ui.</p>
                <div class="flex items-center pt-2">
                    <span class="text-xs text-muted-foreground">Joined December 2021</span>
                </div>
            </div>
        </div>
    </x-ui.hover-card.content>
</x-ui.hover-card>
```