# Alert Dialog Component

A modal dialog that interrupts the user with important content and expects a response.

## Usage

```blade
<x-ui.alert-dialog>
    <x-ui.alert-dialog.trigger>
        <x-ui.button variant="outline">Delete Account</x-ui.button>
    </x-ui.alert-dialog.trigger>
    <x-ui.alert-dialog.content>
        <x-ui.alert-dialog.header>
            <x-ui.alert-dialog.title>Are you absolutely sure?</x-ui.alert-dialog.title>
            <x-ui.alert-dialog.description>
                This action cannot be undone. This will permanently delete your account
                and remove your data from our servers.
            </x-ui.alert-dialog.description>
        </x-ui.alert-dialog.header>
        <x-ui.alert-dialog.footer>
            <x-ui.alert-dialog.cancel>Cancel</x-ui.alert-dialog.cancel>
            <x-ui.alert-dialog.action>Continue</x-ui.alert-dialog.action>
        </x-ui.alert-dialog.footer>
    </x-ui.alert-dialog.content>
</x-ui.alert-dialog>
```

## Destructive Alert Dialog

```blade
<x-ui.alert-dialog>
    <x-ui.alert-dialog.trigger>
        <x-ui.button variant="destructive">Delete Account</x-ui.button>
    </x-ui.alert-dialog.trigger>
    <x-ui.alert-dialog.content>
        <x-ui.alert-dialog.header>
            <x-ui.alert-dialog.title>Delete Account</x-ui.alert-dialog.title>
            <x-ui.alert-dialog.description>
                Are you sure you want to delete your account? All of your data will be permanently removed.
                This action cannot be undone.
            </x-ui.alert-dialog.description>
        </x-ui.alert-dialog.header>
        <x-ui.alert-dialog.footer>
            <x-ui.alert-dialog.cancel>Cancel</x-ui.alert-dialog.cancel>
            <x-ui.alert-dialog.action class="bg-destructive text-destructive-foreground hover:bg-destructive/90">
                Delete
            </x-ui.alert-dialog.action>
        </x-ui.alert-dialog.footer>
    </x-ui.alert-dialog.content>
</x-ui.alert-dialog>
```

## Alert Dialog with Custom Content

```blade
<x-ui.alert-dialog>
    <x-ui.alert-dialog.trigger>
        <x-ui.button>Show Custom Alert</x-ui.button>
    </x-ui.alert-dialog.trigger>
    <x-ui.alert-dialog.content>
        <x-ui.alert-dialog.header>
            <x-ui.alert-dialog.title>Confirm Subscription</x-ui.alert-dialog.title>
            <x-ui.alert-dialog.description>
                You are about to subscribe to the premium plan.
            </x-ui.alert-dialog.description>
        </x-ui.alert-dialog.header>
        
        <div class="py-4">
            <div class="rounded-lg border bg-card p-4 text-card-foreground shadow-sm">
                <div class="flex flex-col space-y-1.5">
                    <h3 class="text-lg font-semibold">Premium Plan</h3>
                    <p class="text-sm text-muted-foreground">$19.99/month</p>
                </div>
                <div class="mt-4 space-y-2">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-4 w-4 text-primary"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span class="text-sm">Unlimited access</span>
                    </div>
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2 h-4 w-4 text-primary"><polyline points="20 6 9 17 4 12"></polyline></svg>
                        <span class="text-sm">Priority support</span>
                    </div>
                </div>
            </div>
        </div>
        
        <x-ui.alert-dialog.footer>
            <x-ui.alert-dialog.cancel>Cancel</x-ui.alert-dialog.cancel>
            <x-ui.alert-dialog.action class="bg-primary text-primary-foreground">
                Subscribe
            </x-ui.alert-dialog.action>
        </x-ui.alert-dialog.footer>
    </x-ui.alert-dialog.content>
</x-ui.alert-dialog>
```

## Components

### Alert Dialog
The main wrapper component that manages the state.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Trigger
The button that opens the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Content
The content container for the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Header
The header section of the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Title
The title of the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Description
The description text of the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Footer
The footer section of the alert dialog, typically containing action buttons.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Cancel
The cancel button for the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

### Alert Dialog Action
The primary action button for the alert dialog.

**Props:**
- `class` (string): Additional CSS classes

## Accessibility
- Uses proper ARIA attributes
- Manages focus appropriately
- Supports keyboard navigation
- Traps focus within the dialog when open