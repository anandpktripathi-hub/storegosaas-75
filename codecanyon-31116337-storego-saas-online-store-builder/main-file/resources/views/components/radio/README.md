# Radio

Radio buttons allow users to select a single option from a list of mutually exclusive options.

## Usage

### Standard Radio

```blade
<x-radio.index name="fruit">
    <x-radio.item value="apple">Apple</x-radio.item>
    <x-radio.item value="banana">Banana</x-radio.item>
    <x-radio.item value="orange">Orange</x-radio.item>
</x-radio.index>
```

### Star Rating Radio

```blade
<x-radio.index name="rating" value="3">
    <x-radio.star value="1" maxStars="5">Rate this product</x-radio.star>
</x-radio.index>
```

## Props

### Radio.Index

| Prop    | Type     | Default | Description                                |
| ------- | -------- | ------- | ------------------------------------------ |
| name    | string   | ''      | The name attribute for the hidden input    |
| value   | string   | null    | The initial selected value                 |
| class   | string   | ''      | Additional classes for the container       |

### Radio.Item

| Prop     | Type     | Default | Description                               |
| -------- | -------- | ------- | ----------------------------------------- |
| value    | string   | ''      | The value of the radio item               |
| id       | string   | null    | The ID for the radio item                 |
| disabled | boolean  | false   | Whether the radio item is disabled        |
| class    | string   | ''      | Additional classes for the label          |

### Radio.Star

| Prop     | Type     | Default   | Description                             |
| -------- | -------- | --------- | --------------------------------------- |
| value    | string   | ''        | The value of the star rating            |
| id       | string   | null      | The ID for the star rating              |
| disabled | boolean  | false     | Whether the star rating is disabled     |
| class    | string   | ''        | Additional classes for the container    |
| maxStars | number   | 5         | Number of stars to display              |
| size     | string   | 'md'      | Size of stars ('sm', 'md', 'lg')        |
| color    | string   | 'primary' | Color of stars ('primary', 'warning', 'danger', 'success', 'yellow') |