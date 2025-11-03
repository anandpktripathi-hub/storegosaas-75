# Form Component

Building forms with validation and error handling.

## Usage

```blade
<x-ui.form action="/users" method="POST">
    <x-ui.form.field name="name" label="Name" description="Your full name">
        <x-ui.input id="name" name="name" />
    </x-ui.form.field>
    
    <x-ui.form.field name="email" label="Email">
        <x-ui.input id="email" name="email" type="email" />
    </x-ui.form.field>
    
    <x-ui.form.field name="password" label="Password">
        <x-ui.input id="password" name="password" type="password" />
    </x-ui.form.field>
    
    <x-ui.form.field name="bio" label="Bio" description="Tell us about yourself">
        <x-ui.textarea id="bio" name="bio" />
    </x-ui.form.field>
    
    <x-ui.form.field name="newsletter" label="Email preferences">
        <div class="flex items-center space-x-2">
            <x-ui.checkbox id="newsletter" name="newsletter" />
            <x-ui.form.label for="newsletter">Subscribe to newsletter</x-ui.form.label>
        </div>
    </x-ui.form.field>
    
    <div class="flex justify-end">
        <x-ui.button type="submit">Submit</x-ui.button>
    </div>
</x-ui.form>
```

## Form with Different Field Types

```blade
<x-ui.form action="#" method="POST">
    <x-ui.form.field name="name" label="Name">
        <x-ui.input id="name" name="name" />
    </x-ui.form.field>
    
    <x-ui.form.field name="role" label="Role">
        <x-ui.select name="role" id="role">
            <x-ui.select.option value="user">User</x-ui.select.option>
            <x-ui.select.option value="admin">Admin</x-ui.select.option>
            <x-ui.select.option value="editor">Editor</x-ui.select.option>
        </x-ui.select>
    </x-ui.form.field>
    
    <x-ui.form.field name="bio" label="Bio" description="Tell us about yourself">
        <x-ui.textarea id="bio" name="bio" />
    </x-ui.form.field>
    
    <x-ui.form.field name="newsletter" label="Email preferences">
        <div class="flex items-center space-x-2">
            <x-ui.checkbox id="newsletter" name="newsletter" />
            <x-ui.form.label for="newsletter">Subscribe to newsletter</x-ui.form.label>
        </div>
    </x-ui.form.field>
    
    <div class="flex justify-end">
        <x-ui.button type="submit">Submit</x-ui.button>
    </div>
</x-ui.form>
```

## Form with Required Fields

```blade
<x-ui.form action="#" method="POST">
    <x-ui.form.field name="name" label="Name">
        <x-ui.form.label for="name" :required="true">Name</x-ui.form.label>
        <x-ui.input id="name" name="name" required />
    </x-ui.form.field>
    
    <x-ui.form.field name="email" label="Email">
        <x-ui.form.label for="email" :required="true">Email</x-ui.form.label>
        <x-ui.input id="email" name="email" type="email" required />
    </x-ui.form.field>
    
    <div class="flex justify-end space-x-2">
        <x-ui.button variant="outline" type="reset">Reset</x-ui.button>
        <x-ui.button type="submit">Submit</x-ui.button>
    </div>
</x-ui.form>
```

## Form with Validation Errors

```blade
<x-ui.form action="#" method="POST">
    <x-ui.form.field name="username" label="Username">
        <x-ui.input id="username" name="username" />
    </x-ui.form.field>
    
    <x-ui.form.field name="email" label="Email">
        <x-ui.input id="email" name="email" type="email" />
    </x-ui.form.field>
    
    <div class="flex justify-end">
        <x-ui.button type="submit">Submit</x-ui.button>
    </div>
</x-ui.form>

<script>
    // Example of how to trigger validation errors
    document.addEventListener('DOMContentLoaded', function() {
        window.dispatchEvent(new CustomEvent('form-validation-errors', { 
            detail: { 
                errors: { 
                    username: 'Username is already taken',
                    email: 'Please enter a valid email address'
                } 
            } 
        }));
    });
</script>
```

## Form Props

- `method` (string): HTTP method for the form (default: 'POST')
- `action` (string): Form submission URL
- `enctype` (string): Form encoding type
- `class` (string): Additional CSS classes

## Form Field Props

- `name` (string): Field name for validation and error display
- `label` (string): Field label
- `description` (string): Field description text
- `class` (string): Additional CSS classes

## Form Label Props

- `for` (string): ID of the associated form control
- `required` (boolean): Whether to show a required indicator
- `class` (string): Additional CSS classes

## Form Description Props

- `class` (string): Additional CSS classes

## Form Error Props

- `name` (string): Field name to display errors for
- `class` (string): Additional CSS classes

## Features

- AJAX form submission
- Validation error handling
- Form reset on successful submission
- Event dispatching for form lifecycle events
- Support for all HTTP methods
- CSRF protection
- Required field indicators
- Field descriptions

## Events

- `form-validation-errors`: Dispatched when validation errors occur
- `form-submit-success`: Dispatched on successful form submission
- `form-submit-error`: Dispatched when an error occurs during submission

## Accessibility
- Proper label association
- Error message announcements
- Disabled state styling
- Required field indicators