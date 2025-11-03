# Input OTP Component

Accessible one-time password input.

## Usage

```blade
<x-ui.input-otp name="verification_code" :length="6" />
```

## With Initial Value

```blade
<x-ui.input-otp name="verification_code" :length="4" value="123" />
```

## Custom Placeholder

```blade
<x-ui.input-otp name="verification_code" :length="6" placeholder="•" />
```

## Different Lengths

```blade
<!-- 4-digit code -->
<x-ui.input-otp name="code_4" :length="4" />

<!-- 6-digit code -->
<x-ui.input-otp name="code_6" :length="6" />

<!-- 8-digit code -->
<x-ui.input-otp name="code_8" :length="8" />
```

## Custom Styling

```blade
<x-ui.input-otp name="styled_code" :length="6" class="gap-3" placeholder="0" />
```

## In a Form

```blade
<form>
    <div>
        <x-ui.label for="verification_code">Verification Code</x-ui.label>
        <p class="text-sm text-muted-foreground mb-2">Enter the 6-digit code sent to your email</p>
        <x-ui.input-otp id="verification_code" name="verification_code" :length="6" />
    </div>
    <x-ui.button type="submit" class="mt-4">Verify</x-ui.button>
</form>
```

## Props

- `length` (number): Number of input fields (default: 6)
- `name` (string): Name attribute for the hidden input field
- `value` (string): Initial value
- `placeholder` (string): Placeholder character for empty inputs (default: ○)
- `class` (string): Additional CSS classes

## Features

- Auto-focus on the first input
- Auto-advance to the next input when a digit is entered
- Support for backspace and arrow key navigation
- Mobile-friendly with numeric keyboard
- Accessible with proper ARIA attributes
- Customizable length
- Custom placeholder support
- Custom spacing between inputs

## Accessibility
- Uses proper input types for numeric entry
- Supports keyboard navigation
- Provides visual feedback for focus state