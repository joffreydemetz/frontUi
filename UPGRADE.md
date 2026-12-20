# Upgrade Guide

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5**. Until you move, stay on `^1.5`: 1.5.0 runs on PHP 8.2 to 8.6 without a deprecation and keeps receiving fixes on the `1.5` branch.

### Requirements

- PHP 8.5 or later.
- jdz/ui 2.0.
- PHPUnit 13 for the package's own tests.

### Removed

The aliases of jdz/ui's Html classes, deprecated since 1.5.0. Replace the namespace:

| Removed | Use |
|---|---|
| `JDZ\FrontUi\Html\Attributes` | `JDZ\Ui\Html\Attributes` |
| `JDZ\FrontUi\Html\Helper` | `JDZ\Ui\Html\Helper` |
| `JDZ\FrontUi\Html\Image` | `JDZ\Ui\Html\Image` |

The classes behave the same: the aliases were empty subclasses.
