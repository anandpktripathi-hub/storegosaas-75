# Typography Components

Styles for headings, paragraphs, lists, and more.

## Usage

### Headings

```blade
<x-ui.typography.h1>Heading 1</x-ui.typography.h1>
<x-ui.typography.h2>Heading 2</x-ui.typography.h2>
<x-ui.typography.h3>Heading 3</x-ui.typography.h3>
<x-ui.typography.h4>Heading 4</x-ui.typography.h4>
```

### Paragraph

```blade
<x-ui.typography.p>
    This is a paragraph of text. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
</x-ui.typography.p>
```

### Lead Paragraph

```blade
<x-ui.typography.lead>
    A larger, more prominent paragraph often used as an introduction.
</x-ui.typography.lead>
```

### Blockquote

```blade
<x-ui.typography.blockquote>
    "The greatest glory in living lies not in never falling, but in rising every time we fall."
</x-ui.typography.blockquote>
```

### Lists

```blade
<x-ui.typography.list>
    <li>Item 1</li>
    <li>Item 2</li>
    <li>Item 3</li>
</x-ui.typography.list>

<x-ui.typography.list type="ol">
    <li>First item</li>
    <li>Second item</li>
    <li>Third item</li>
</x-ui.typography.list>
```

### Text Sizes

```blade
<x-ui.typography.large>Large text</x-ui.typography.large>
<x-ui.typography.small>Small text</x-ui.typography.small>
<x-ui.typography.muted>Muted text</x-ui.typography.muted>
```

## Components

### Typography H1
**Props:**
- `class` (string): Additional CSS classes

### Typography H2
**Props:**
- `class` (string): Additional CSS classes

### Typography H3
**Props:**
- `class` (string): Additional CSS classes

### Typography H4
**Props:**
- `class` (string): Additional CSS classes

### Typography Paragraph
**Props:**
- `class` (string): Additional CSS classes

### Typography Lead
**Props:**
- `class` (string): Additional CSS classes

### Typography Blockquote
**Props:**
- `class` (string): Additional CSS classes

### Typography List
**Props:**
- `type` (string): List type, either 'ul' (unordered) or 'ol' (ordered)
- `class` (string): Additional CSS classes

### Typography Large
**Props:**
- `class` (string): Additional CSS classes

### Typography Small
**Props:**
- `class` (string): Additional CSS classes

### Typography Muted
**Props:**
- `class` (string): Additional CSS classes