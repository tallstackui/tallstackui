# TallStackUI: Signature

> TallStackUI is a TALL Stack (Tailwind CSS, Alpine.js, Laravel, Livewire)
> component library providing 80+ Blade components for building modern web interfaces.

> **Requires Livewire:** This component must be used within a Livewire component.

A canvas-based signature pad component for capturing handwritten signatures. Supports undo/redo, clearing, exporting as an image file, and customizable pen color, background, and line width. Outputs a base64-encoded image string synced to a Livewire property.

## Basic Usage

```blade
<x-signature wire:model="signature" label="Sign here" />
```

```blade
<x-signature wire:model="signature" clearable exportable color="#1a1a1a" :height="200" />
```

```blade
<x-signature wire:model="signature" label="Signature" hint="Draw your signature above" jpeg :line="3" />
```

## Attributes

| Attribute  | Type             | Default       | Description                                                                                      |
|------------|------------------|---------------|--------------------------------------------------------------------------------------------------|
| label      | string\|null     | null          | Label text displayed above the signature pad                                                     |
| hint       | string\|null     | null          | Hint text displayed below the signature pad                                                      |
| invalidate | bool             | null          | Displays validation error state                                                                  |
| color      | string\|null     | '#000000'     | Pen stroke color (hex format)                                                                    |
| background | string\|null     | 'transparent' | Canvas background color                                                                          |
| line       | int\|float\|null | 2             | Pen stroke width in pixels                                                                       |
| height     | int\|null        | 150           | Canvas height in pixels                                                                          |
| jpeg       | bool             | null          | Exports the signature as JPEG instead of the default PNG                                         |
| clearable  | bool             | null          | Shows a clear (trash) button to erase the entire canvas                                          |
| exportable | bool             | null          | Shows a download button to export the signature as an image file                                 |
| persistent | bool             | null          | Keeps the drawing when the canvas is resized instead of erasing                                  |
| required   | bool             | false         | Marks the label with a red asterisk. Validate it on the server, the browser does not enforce it. |

## Alpine.js Events

| Event       | Description                                      |
|-------------|--------------------------------------------------|
| x-on:export | Fires when the export/download button is clicked |

## Server Changes

The pad follows the property when it is emptied on the server. After
`$this->reset('signature')`, as done once a record is saved, the drawing is wiped along
with the undo and redo history, so the next signature starts on a clean pad.

## Resizing

The canvas tracks the width of its container, so a window resize, a device rotation, the
mobile keyboard opening or a collapsing sidebar all reflow it.

By default a reflow that changes the width erases the drawing, along with the undo and
redo history, and sets the model back to `null`. A resize that leaves the width untouched
does nothing.

Use `persistent` to keep the drawing instead:

```blade
<x-signature wire:model="signature" persistent />
```

The strokes are stored as points rather than pixels and redrawn at the new width, so the
drawing stays sharp however many times the container changes, and the undo/redo history
survives with it. Only the width reflows — `height` is fixed — so a drawing carried across
a resize is stretched horizontally in proportion to the new width.

An untouched canvas keeps the model `null` either way: a resize before anything is drawn
never stores a blank data URL.

## Validation Constraints

- The `line` attribute must be a number (cannot be null).
- The `height` attribute must be at least 10.

## Export Feature

The `exportable` attribute adds a download button. Use `jpeg` for JPEG format (default is PNG):

```blade
<x-signature exportable />
<x-signature exportable jpeg />
```

### Export Event Payload

When exported, the `x-on:export` event provides the signature data URL:

```blade
<!-- $event.detail contains: { signature: 'data:image/png;base64,...' } -->
<x-signature exportable x-on:export="alert('Exported!')" />
```

## Soft Customization

Soft customization allows you to override default Tailwind CSS classes used by this component at runtime, either through a service provider or scoped per-instance.

### Customization

```php
TallStackUi::customize()
    ->signature()
    ->block('wrapper.first', 'your-tailwind-classes');
```

### Available Blocks

| Block Name     | Purpose                                                      |
|----------------|--------------------------------------------------------------|
| wrapper.first  | Outer container styles (background, border, rounded corners) |
| wrapper.second | Toolbar row layout (flex, border-bottom, padding)            |
| wrapper.button | Toolbar button group layout                                  |
| canvas.base    | Canvas element styles (border, dashed, rounded)              |
| canvas.wrapper | Canvas container padding                                     |
| icons          | Toolbar icon styles (dimensions, color)                      |
