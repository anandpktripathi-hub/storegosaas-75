# Avatar Component

An image element with a fallback for representing the user.

## Usage

```blade
<x-ui.avatar>
    <x-ui.avatar.image src="https://github.com/shadcn.png" alt="@shadcn" />
    <x-ui.avatar.fallback>CN</x-ui.avatar.fallback>
</x-ui.avatar>
```

## Components

### Avatar

The root component that wraps the avatar image and fallback.

```blade
<x-ui.avatar>
    <!-- Content -->
</x-ui.avatar>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Avatar Image

The image to be displayed in the avatar.

```blade
<x-ui.avatar.image src="https://github.com/shadcn.png" alt="@shadcn" />
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| src | string | '' | The source URL of the image |
| alt | string | '' | The alt text for the image |
| class | string | '' | Additional CSS classes |

### Avatar Fallback

The fallback element that is displayed when the image fails to load.

```blade
<x-ui.avatar.fallback>CN</x-ui.avatar.fallback>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Avatar

```blade
<x-ui.avatar>
    <x-ui.avatar.image src="https://github.com/shadcn.png" alt="@shadcn" />
    <x-ui.avatar.fallback>CN</x-ui.avatar.fallback>
</x-ui.avatar>
```

### With Fallback Text

```blade
<x-ui.avatar>
    <x-ui.avatar.image src="/path/to/image.jpg" alt="User" />
    <x-ui.avatar.fallback>JD</x-ui.avatar.fallback>
</x-ui.avatar>
```

### Different Sizes

```blade
<x-ui.avatar class="size-6">
    <x-ui.avatar.image src="/path/to/image.jpg" alt="Small" />
    <x-ui.avatar.fallback>S</x-ui.avatar.fallback>
</x-ui.avatar>

<x-ui.avatar class="size-12">
    <x-ui.avatar.image src="/path/to/image.jpg" alt="Large" />
    <x-ui.avatar.fallback>L</x-ui.avatar.fallback>
</x-ui.avatar>
```