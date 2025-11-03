# Tabs Component

A set of layered sections of content that display one panel of content at a time.

## Usage

```blade
<x-ui.tabs defaultValue="account">
    <x-ui.tabs.list>
        <x-ui.tabs.trigger value="account">Account</x-ui.tabs.trigger>
        <x-ui.tabs.trigger value="password">Password</x-ui.tabs.trigger>
    </x-ui.tabs.list>
    <x-ui.tabs.content value="account">
        Account content
    </x-ui.tabs.content>
    <x-ui.tabs.content value="password">
        Password content
    </x-ui.tabs.content>
</x-ui.tabs>
```

## Components

### Tabs

The main container for the tabs.

```blade
<x-ui.tabs defaultValue="tab1">
    <!-- Content -->
</x-ui.tabs>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| defaultValue | string | null | The value of the tab that should be active by default |
| class | string | '' | Additional CSS classes |

### Tabs List

The container for the tab triggers.

```blade
<x-ui.tabs.list>
    <!-- Triggers -->
</x-ui.tabs.list>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| class | string | '' | Additional CSS classes |

### Tabs Trigger

A button that activates its associated content.

```blade
<x-ui.tabs.trigger value="tab1">Tab 1</x-ui.tabs.trigger>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| value | string | '' | The value of the tab that this trigger activates |
| disabled | boolean | false | Whether the trigger is disabled |
| class | string | '' | Additional CSS classes |

### Tabs Content

The content that is displayed when its associated trigger is active.

```blade
<x-ui.tabs.content value="tab1">
    <!-- Content -->
</x-ui.tabs.content>
```

#### Props

| Name | Type | Default | Description |
| ---- | ---- | ------- | ----------- |
| value | string | '' | The value of the tab that this content is associated with |
| class | string | '' | Additional CSS classes |

## Examples

### Basic Tabs

```blade
<x-ui.tabs defaultValue="account">
    <x-ui.tabs.list>
        <x-ui.tabs.trigger value="account">Account</x-ui.tabs.trigger>
        <x-ui.tabs.trigger value="password">Password</x-ui.tabs.trigger>
    </x-ui.tabs.list>
    <x-ui.tabs.content value="account">
        <p>Make changes to your account here.</p>
    </x-ui.tabs.content>
    <x-ui.tabs.content value="password">
        <p>Change your password here.</p>
    </x-ui.tabs.content>
</x-ui.tabs>
```

### With Icons

```blade
<x-ui.tabs defaultValue="music">
    <x-ui.tabs.list>
        <x-ui.tabs.trigger value="music">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M9 18V5l12-2v13"/>
                <circle cx="6" cy="18" r="3"/>
                <circle cx="18" cy="16" r="3"/>
            </svg>
            Music
        </x-ui.tabs.trigger>
        <x-ui.tabs.trigger value="photos">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M15 8h.01"/>
                <rect width="16" height="16" x="4" y="4" rx="3"/>
                <path d="m4 15 4-4a3 5 0 0 1 3 0l5 5"/>
                <path d="m14 14 1-1a3 5 0 0 1 3 0l2 2"/>
            </svg>
            Photos
        </x-ui.tabs.trigger>
    </x-ui.tabs.list>
    <x-ui.tabs.content value="music">
        <p>Your music collection.</p>
    </x-ui.tabs.content>
    <x-ui.tabs.content value="photos">
        <p>Your photo collection.</p>
    </x-ui.tabs.content>
</x-ui.tabs>
```

### Disabled Trigger

```blade
<x-ui.tabs defaultValue="active">
    <x-ui.tabs.list>
        <x-ui.tabs.trigger value="active">Active</x-ui.tabs.trigger>
        <x-ui.tabs.trigger value="disabled" disabled>Disabled</x-ui.tabs.trigger>
    </x-ui.tabs.list>
    <x-ui.tabs.content value="active">
        <p>This tab is active and can be clicked.</p>
    </x-ui.tabs.content>
    <x-ui.tabs.content value="disabled">
        <p>This tab is disabled and cannot be clicked.</p>
    </x-ui.tabs.content>
</x-ui.tabs>
```