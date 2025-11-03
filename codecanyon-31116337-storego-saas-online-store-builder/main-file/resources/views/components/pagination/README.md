# Pagination Component

A pagination component for navigating through multi-page content.

## Usage

```blade
<x-ui.pagination :currentPage="2" :totalPages="10" />
```

## Props

- `currentPage` (number): The current active page (default: 1)
- `totalPages` (number): The total number of pages (default: 1)
- `class` (string): Additional CSS classes

## Features

- Shows current page indicator
- Provides previous and next buttons
- Displays ellipsis for large page ranges
- Always shows first and last page numbers
- Responsive design

## Accessibility
- Uses proper navigation role
- Includes aria-current for the active page
- Provides aria-disabled for unavailable navigation
- Includes screen reader text for navigation buttons