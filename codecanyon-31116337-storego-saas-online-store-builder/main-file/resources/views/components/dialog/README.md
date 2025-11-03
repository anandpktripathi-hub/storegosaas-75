# Dialog Component

A modal dialog that interrupts the user with important content and expects a response.

## Usage

```blade
<x-ui.dialog>
    <x-ui.dialog.trigger>
        <x-ui.button>Open Dialog</x-ui.button>
    </x-ui.dialog.trigger>
    <x-ui.dialog.content>
        <x-ui.dialog.header>
            <x-ui.dialog.title>Dialog Title</x-ui.dialog.title>
            <x-ui.dialog.description>
                Dialog description goes here.
            </x-ui.dialog.description>
        </x-ui.dialog.header>
        <div>
            <!-- Dialog content -->
        </div>
        <x-ui.dialog.footer>
            <x-ui.button @click="open = false" variant="outline">Cancel</x-ui.button>
            <x-ui.button>Continue</x-ui.button>
        </x-ui.dialog.footer>
    </x-ui.dialog.content>
</x-ui.dialog>
```

## Components

### Dialog

The main container for the dialog.

```blade
<x-ui.dialog>
    <!-- Content -->
</x-ui.dialog>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| open | boolean | false | Whether the dialog is open by default |

### Dialog Trigger

The button that opens the dialog.

```blade
<x-ui.dialog.trigger>
    <x-ui.button>Open Dialog</x-ui.button>
</x-ui.dialog.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dialog Content

The content of the dialog.

```blade
<x-ui.dialog.content>
    <!-- Content -->
</x-ui.dialog.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dialog Header

The header of the dialog.

```blade
<x-ui.dialog.header>
    <x-ui.dialog.title>Dialog Title</x-ui.dialog.title>
    <x-ui.dialog.description>Dialog Description</x-ui.dialog.description>
</x-ui.dialog.header>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dialog Footer

The footer of the dialog.

```blade
<x-ui.dialog.footer>
    <x-ui.button @click="open = false" variant="outline">Cancel</x-ui.button>
    <x-ui.button>Continue</x-ui.button>
</x-ui.dialog.footer>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Dialog Title

The title of the dialog.

```blade
<x-ui.dialog.title>Dialog Title</x-ui.dialog.title>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |
| as | string | 'h2' | The HTML element to use for the title |

### Dialog Description

The description of the dialog.

```blade
<x-ui.dialog.description>Dialog Description</x-ui.dialog.description>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Dialog

```blade
<x-ui.dialog>
    <x-ui.dialog.trigger>
        <x-ui.button>Open Dialog</x-ui.button>
    </x-ui.dialog.trigger>
    <x-ui.dialog.content>
        <x-ui.dialog.header>
            <x-ui.dialog.title>Dialog Title</x-ui.dialog.title>
            <x-ui.dialog.description>
                Dialog description goes here.
            </x-ui.dialog.description>
        </x-ui.dialog.header>
        <div>
            <p>Dialog content goes here.</p>
        </div>
        <x-ui.dialog.footer>
            <x-ui.button @click="open = false" variant="outline">Cancel</x-ui.button>
            <x-ui.button>Continue</x-ui.button>
        </x-ui.dialog.footer>
    </x-ui.dialog.content>
</x-ui.dialog>
```

### Dialog with Form

```blade
<x-ui.dialog>
    <x-ui.dialog.trigger>
        <x-ui.button>Edit Profile</x-ui.button>
    </x-ui.dialog.trigger>
    <x-ui.dialog.content>
        <x-ui.dialog.header>
            <x-ui.dialog.title>Edit Profile</x-ui.dialog.title>
            <x-ui.dialog.description>
                Make changes to your profile here.
            </x-ui.dialog.description>
        </x-ui.dialog.header>
        <div class="grid gap-4 py-4">
            <div class="grid grid-cols-4 items-center gap-4">
                <label for="name" class="text-right text-sm font-medium">Name</label>
                <input id="name" class="col-span-3 rounded-md border px-3 py-2" />
            </div>
            <div class="grid grid-cols-4 items-center gap-4">
                <label for="username" class="text-right text-sm font-medium">Username</label>
                <input id="username" class="col-span-3 rounded-md border px-3 py-2" />
            </div>
        </div>
        <x-ui.dialog.footer>
            <x-ui.button @click="open = false" variant="outline">Cancel</x-ui.button>
            <x-ui.button>Save changes</x-ui.button>
        </x-ui.dialog.footer>
    </x-ui.dialog.content>
</x-ui.dialog>
```