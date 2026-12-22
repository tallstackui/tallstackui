# TallStackUI: Number

> TallStackUI is a TALL Stack (Tailwind CSS, Alpine.js, Laravel, Livewire)
> component library providing 80+ Blade components for building modern web interfaces.

A numeric input component with increment/decrement buttons, configurable min/max bounds, decimal step support, long-press acceleration, and optional centralized or chevron layouts.

## Basic Usage

```blade
<x-number wire:model="quantity" label="Quantity" />
```

```blade
<x-number wire:model="quantity" label="Quantity" :min="0" :max="100" :step="1" />
```

```blade
<x-number wire:model="price" label="Price" :min="0" :step="0.01" centralized />
```

```blade
<x-number wire:model="count" label="Count" :min="0" :max="10" chevron selectable />
```

## Attributes

| Attribute   | Type                        | Default | Description                                                                                                                        |
|-------------|-----------------------------|---------|------------------------------------------------------------------------------------------------------------------------------------|
| label       | string\|ComponentSlot\|null | null    | Label text displayed above the input                                                                                               |
| hint        | string\|ComponentSlot\|null | null    | Hint text displayed below the input                                                                                                |
| min         | int\|null                   | null    | Minimum allowed value of the steppers. A value below it still renders, validate it in the application                              |
| max         | int\|null                   | null    | Maximum allowed value of the steppers. A value above it still renders, validate it in the application                              |
| delay       | int\|null                   | null    | Press-and-hold repeat interval (`delay * 100ms`, lower is faster; falls back to the global configuration, `2` by default)          |
| selectable  | bool\|null                  | null    | Prevents keyboard input, allowing only button-based changes. The `Tab` key still moves the focus through the input and the buttons |
| chevron     | bool\|null                  | null    | Uses chevron (up/down) icons instead of plus/minus icons                                                                           |
| invalidate  | bool\|null                  | null    | Prevents displaying validation error messages for this input                                                                       |
| centralized | bool\|null                  | null    | Centers the input text and places buttons on opposite sides                                                                        |
| step        | int\|float                  | 1       | Increment/decrement step value. Values less than 1 enable decimal mode                                                             |
| disabled    | bool                        | false   | Locks the input and both steppers. The value is not submitted.                                                                     |
| readonly    | bool                        | false   | Locks the input and both steppers. The value is still submitted.                                                                   |
| required    | bool                        | false   | Marks the label with a red asterisk and forwards `required` to the input.                                                          |

## Additional Options

```blade
<!-- Centralized layout (buttons on both sides) -->
<x-number centralized />

<!-- Chevron style (up/down arrows instead of +/-) -->
<x-number chevron />

<!-- Selectable only (no manual typing) -->
<x-number selectable />

<!-- Delay in seconds for long-press acceleration -->
<x-number delay="1" min="1" max="10" />
```

## Bounds

A `min` greater than `max` throws an `InvalidArgumentException` on render. A value outside the range, whether saved before the bounds changed, set by the Livewire component or typed by the user, renders as it is: validate it in the application. The steppers bring it back into the range, and the blur clears a value outside it.

## Configuration

Global defaults can be configured in `config/tallstackui.php` — the inline prop always wins:

```php
'number' => [
    'centralized' => false,
    'selectable' => false,
    'delay' => 2,
    'chevron' => false,
],
```

## Soft Customization

Soft customization allows you to override default Tailwind CSS classes used by this component at runtime, either through a service provider or scoped per-instance.

### Customization

```php
TallStackUi::customize()
    ->form('number')
    ->block('input.base', 'your-tailwind-classes');
```

### Available Blocks

| Block Name             | Purpose                                      |
|------------------------|----------------------------------------------|
| input.wrapper          | Outer wrapper with ring and focus styles     |
| input.base             | Core input element styles                    |
| input.slot             | Slot text styles                             |
| input.color.base       | Default ring and text colors                 |
| input.color.background | Background color for normal state            |
| input.color.disabled   | Background color for disabled/readonly state |
| buttons.wrapper        | Buttons flex container                       |
| buttons.left.base      | Left (decrement) button layout and cursor    |
| buttons.left.size      | Left button icon dimensions                  |
| buttons.left.color     | Left button icon color                       |
| buttons.left.error     | Left button icon error color                 |
| buttons.right.base     | Right (increment) button layout and cursor   |
| buttons.right.size     | Right button icon dimensions                 |
| buttons.right.color    | Right button icon color                      |
| buttons.right.error    | Right button icon error color                |
| error                  | Error state ring and text styles             |
