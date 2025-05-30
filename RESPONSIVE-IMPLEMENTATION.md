# Responsive Implementation Guide for Khareed Becho

This guide provides instructions for implementing responsive design using Bootstrap 5 across the Khareed Becho website.

## Table of Contents

1. [Responsive Breakpoints](#responsive-breakpoints)
2. [Fluid Containers](#fluid-containers)
3. [Responsive Components](#responsive-components)
4. [Migration from Bootstrap 3](#migration-from-bootstrap-3)
5. [Testing Responsive Layouts](#testing-responsive-layouts)

## Responsive Breakpoints

Bootstrap 5 uses the following breakpoints:

| Breakpoint | Class Infix | Dimensions |
|------------|------------|------------|
| Extra small | (none) | < 576px |
| Small | sm | ≥ 576px |
| Medium | md | ≥ 768px |
| Large | lg | ≥ 992px |
| Extra large | xl | ≥ 1200px |
| Extra extra large | xxl | ≥ 1400px |

## Fluid Containers

Bootstrap 5 provides several container options:

### Standard Container

```html
<div class="container">...</div>
```

The standard `.container` class has a fixed maximum width at each breakpoint.

### Fluid Container

```html
<div class="container-fluid">...</div>
```

The `.container-fluid` class provides a full-width container that spans the entire viewport width.

### Responsive Containers

```html
<div class="container-{breakpoint}">...</div>
```

Responsive containers are fluid until they reach the specified breakpoint, then become fixed width.

Options: `.container-sm`, `.container-md`, `.container-lg`, `.container-xl`, `.container-xxl`

### Custom Responsive Container

We've also created a custom container class:

```html
<div class="container-responsive">...</div>
```

This container is fluid on mobile devices and becomes fixed width at the medium (md) breakpoint.

## Responsive Components

We've created custom responsive components in `css/responsive-components.css`:

### Responsive Cards

```html
<div class="card card-responsive">...</div>
```

The `.card-responsive` class ensures cards maintain equal height in a row and properly adjust on different screen sizes.

### Responsive Text

```html
<p class="text-responsive">...</p>
```

The `.text-responsive` class adjusts font size based on screen width.

### Responsive Spacing

```html
<div class="mt-responsive mb-responsive">...</div>
```

The `.mt-responsive` and `.mb-responsive` classes provide margin that increases on larger screens.

### Responsive Forms

```html
<input class="form-control form-control-responsive">...</input>
```

The `.form-control-responsive` class adjusts padding based on screen size.

### Responsive Buttons

```html
<button class="btn btn-primary btn-responsive">...</button>
```

The `.btn-responsive` class adjusts button size based on screen width.

### Responsive Tables

```html
<div class="table-responsive-wrapper">
  <table class="table">...</table>
</div>
```

The `.table-responsive-wrapper` class ensures tables can be scrolled horizontally on small screens.

## Migration from Bootstrap 3

When migrating from Bootstrap 3 to Bootstrap 5:

1. Replace `.col-xs-*` with `.col-*`
2. Replace `.hidden-xs` with `.d-none .d-sm-block`
3. Replace `.hidden-sm` with `.d-sm-none .d-md-block`
4. Replace `.hidden-md` with `.d-md-none .d-lg-block`
5. Replace `.hidden-lg` with `.d-lg-none .d-xl-block`
6. Replace `.visible-xs` with `.d-block .d-sm-none`
7. Replace `.visible-sm` with `.d-none .d-sm-block .d-md-none`
8. Replace `.visible-md` with `.d-none .d-md-block .d-lg-none`
9. Replace `.visible-lg` with `.d-none .d-lg-block .d-xl-none`

The compatibility layer in `css/bootstrap-compat.css` provides support for these classes, but it's recommended to use the native Bootstrap 5 classes for new development.

## Testing Responsive Layouts

Test your responsive layouts at each breakpoint:

1. Extra small (< 576px): Mobile phones
2. Small (≥ 576px): Large phones, small tablets
3. Medium (≥ 768px): Tablets
4. Large (≥ 992px): Desktops, laptops
5. Extra large (≥ 1200px): Large desktops
6. Extra extra large (≥ 1400px): Extra large screens

Use browser developer tools to simulate different screen sizes and test your responsive layouts.

### Testing Checklist

- [ ] Text is readable at all screen sizes
- [ ] Images scale appropriately
- [ ] Navigation is usable on mobile devices
- [ ] Forms are usable on small screens
- [ ] Buttons are appropriately sized for touch devices
- [ ] Tables are scrollable on small screens
- [ ] Content hierarchy is maintained across breakpoints
- [ ] No horizontal scrolling on the main page container
- [ ] Adequate spacing between elements at all sizes
- [ ] Touch targets are at least 44x44 pixels on mobile