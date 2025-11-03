# File Upload Component

A styled file upload component with drag-and-drop support.

## Usage

```blade
<x-ui.file-upload name="documents" accept=".pdf,.docx" :multiple="true">
    PDF or Word documents up to 10MB
</x-ui.file-upload>
```

## Props

- `name` (string): The name attribute for the file input (default: 'file')
- `accept` (string): File types to accept (e.g., '.pdf,.jpg')
- `multiple` (boolean): Whether to allow multiple file selection (default: false)
- `class` (string): Additional CSS classes

## Features

- Drag and drop file upload
- Click to select files
- Visual feedback during drag
- File list display with remove option
- Support for multiple files
- File type filtering

## Accessibility
- Uses proper label association
- Provides visual feedback
- Includes screen reader text for actions