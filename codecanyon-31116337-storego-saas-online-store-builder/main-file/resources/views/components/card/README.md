# Card Component

A card component that can be used to display content in a card format.

## Usage

```blade
<x-ui.card>
    <x-ui.card.header>
        <x-ui.card.title>Card Title</x-ui.card.title>
        <x-ui.card.description>Card Description</x-ui.card.description>
    </x-ui.card.header>
    <x-ui.card.content>
        Card Content
    </x-ui.card.content>
    <x-ui.card.footer>
        Card Footer
    </x-ui.card.footer>
</x-ui.card>
```

## Components

### Card

The main container for the card.

```blade
<x-ui.card>
    <!-- Content -->
</x-ui.card>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Card Header

The header section of the card.

```blade
<x-ui.card.header>
    <!-- Content -->
</x-ui.card.header>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Card Title

The title of the card.

```blade
<x-ui.card.title>Card Title</x-ui.card.title>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |
| as | string | 'h3' | The HTML element to use for the title |

### Card Description

The description of the card.

```blade
<x-ui.card.description>Card Description</x-ui.card.description>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |
| as | string | 'p' | The HTML element to use for the description |

### Card Action

The action section of the card header.

```blade
<x-ui.card.action>
    <x-ui.button variant="ghost" size="sm">Action</x-ui.button>
</x-ui.card.action>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Card Content

The content section of the card.

```blade
<x-ui.card.content>
    <!-- Content -->
</x-ui.card.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Card Footer

The footer section of the card.

```blade
<x-ui.card.footer>
    <!-- Content -->
</x-ui.card.footer>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Card

```blade
<x-ui.card>
    <x-ui.card.header>
        <x-ui.card.title>Card Title</x-ui.card.title>
        <x-ui.card.description>Card Description</x-ui.card.description>
    </x-ui.card.header>
    <x-ui.card.content>
        <p>Card Content</p>
    </x-ui.card.content>
    <x-ui.card.footer>
        <x-ui.button>Button</x-ui.button>
    </x-ui.card.footer>
</x-ui.card>
```

### Card with Action

```blade
<x-ui.card>
    <x-ui.card.header>
        <x-ui.card.title>Card Title</x-ui.card.title>
        <x-ui.card.description>Card Description</x-ui.card.description>
        <x-ui.card.action>
            <x-ui.button variant="ghost" size="sm">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="1"/>
                    <circle cx="19" cy="12" r="1"/>
                    <circle cx="5" cy="12" r="1"/>
                </svg>
                <span class="sr-only">More</span>
            </x-ui.button>
        </x-ui.card.action>
    </x-ui.card.header>
    <x-ui.card.content>
        <p>Card Content</p>
    </x-ui.card.content>
    <x-ui.card.footer>
        <x-ui.button>Button</x-ui.button>
    </x-ui.card.footer>
</x-ui.card>
```

### Card with Custom Elements

```blade
<x-ui.card>
    <x-ui.card.header>
        <x-ui.card.title as="h2" class="text-xl">Custom Title</x-ui.card.title>
        <x-ui.card.description as="div">Custom Description</x-ui.card.description>
    </x-ui.card.header>
    <x-ui.card.content>
        <p>Card Content</p>
    </x-ui.card.content>
    <x-ui.card.footer class="justify-between">
        <x-ui.button variant="outline">Cancel</x-ui.button>
        <x-ui.button>Submit</x-ui.button>
    </x-ui.card.footer>
</x-ui.card>
```