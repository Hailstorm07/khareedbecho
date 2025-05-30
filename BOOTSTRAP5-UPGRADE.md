# Bootstrap 5 Upgrade Documentation

## Overview
This document outlines the changes made to upgrade Khareed Becho from Bootstrap 3 to Bootstrap 5, including responsive design improvements.

## Changes Implemented

### Core Files Updated
1. **CSS Files**:
   - Added `bootstrap5.min.css` (Bootstrap 5.3.2)
   - Created `bootstrap-compat.css` for backward compatibility
   - Kept existing custom CSS files

2. **JavaScript Files**:
   - Added `bootstrap.bundle.min.js` (includes Popper.js)
   - Updated `modern.js` with Bootstrap 5 component initializers
   - Maintained jQuery for backward compatibility

3. **Template Files**:
   - Updated `template/head.php` to include Bootstrap 5 CSS
   - Updated `template/scripts.php` to use Bootstrap 5 JS
   - Updated `include/header.php` with Bootstrap 5 navbar structure

## Responsive Breakpoints

Bootstrap 5 uses the following breakpoints, which have been implemented across the site:

| Breakpoint | Class Prefix | Dimensions |
|------------|--------------|------------|
| Extra small | (default) | < 576px |
| Small | sm | ≥ 576px |
| Medium | md | ≥ 768px |
| Large | lg | ≥ 992px |
| Extra large | xl | ≥ 1200px |
| Extra extra large | xxl | ≥ 1400px |

## Key Class Name Changes

### Grid System
- `col-xs-*` → `col-*` (xs is now the default)
- Added support for `col-xxl-*` for extra large screens

### Navigation
- Updated navbar classes to use Bootstrap 5 structure
- Changed `navbar-toggle` to `navbar-toggler`
- Added `navbar-expand-*` for responsive collapsing

### Utilities
- Margin/padding utilities now use the format `.m-*` and `.p-*`
- Added new spacing utilities with responsive variants
- Added flex utilities for alignment and distribution

### Components
- Panels are now Cards
- Wells have been removed (use Cards instead)
- Glyphicons removed (using Font Awesome and Bootstrap Icons)

## Compatibility Layer

A compatibility CSS file (`bootstrap-compat.css`) has been created to maintain support for Bootstrap 3 classes. This allows for a gradual transition to Bootstrap 5 class names.

## JavaScript Enhancements

1. **Automatic Responsive Tables**:
   - Tables are automatically wrapped in `.table-responsive` divs
   - Added `.table` class to tables without it

2. **Responsive Images**:
   - Added `.img-fluid` to images for proper scaling

3. **Form Validation**:
   - Updated to use Bootstrap 5's validation styles
   - Added support for floating labels

## Maintaining Responsive Design

When making future changes to the site, follow these guidelines:

1. **Use Bootstrap 5 Grid System**:
   - Use the 12-column grid with appropriate breakpoint prefixes
   - Leverage the new `xxl` breakpoint for large screens

2. **Mobile-First Approach**:
   - Start with mobile layouts and enhance for larger screens
   - Use responsive utility classes (e.g., `.d-none .d-md-block`)

3. **Component Usage**:
   - Use Bootstrap 5 components with their proper markup
   - Refer to the [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)

4. **Testing**:
   - Test all changes across multiple device sizes
   - Use browser developer tools to simulate different screen sizes

## Future Improvements

1. **Remove jQuery Dependency**:
   - Gradually refactor custom JavaScript to use vanilla JS
   - Bootstrap 5 no longer requires jQuery

2. **Enhance Accessibility**:
   - Implement ARIA attributes for better screen reader support
   - Ensure proper keyboard navigation

3. **Optimize Performance**:
   - Consider lazy loading for images and components
   - Implement CSS and JS minification

## Resources

- [Bootstrap 5 Documentation](https://getbootstrap.com/docs/5.3/)
- [Bootstrap 5 Migration Guide](https://getbootstrap.com/docs/5.0/migration/)
- [Bootstrap Icons](https://icons.getbootstrap.com/)