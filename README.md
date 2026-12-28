# jdz/frontUi

Framework-agnostic front UI helpers for simple Slim/Twig sites.

The front-end counterpart to [`jdz/adminUi`](https://jdz.joffreydemetz.com/adminui):
a small, dependency-light Twig extension for sites that ship the
`jizy-front.js` / `jizy-front.css` bundle on a plain Slim/Twig front.

## Installation

```bash
composer require jdz/frontui
```

## Requirements

- PHP >= 8.5, tested on 8.5 and 8.6; on PHP 8.2 to 8.4, use `^1.5`
- [`jdz/ui`](https://jdz.joffreydemetz.com/ui) ^2.0 — the shared HTML layer (image tag, content cleaning, attributes)
- `twig/twig` ^3.32.1

The optional thumbnail mode of `jizyImg()` generates thumbnails with GD: install `ext-gd` to use it (neither package requires it).

## Contents

| Namespace | Class | Role |
|---|---|---|
| `JDZ\FrontUi\Twig` | `FrontUiExtension` | Registers the `asset()` and `jizyImg()` Twig functions |

The HTML classes behind it (`Image`, `Helper`, `Attributes`, `Sanitizer`) are in
[`jdz/ui`](https://jdz.joffreydemetz.com/ui).

## Scope

Rendering helpers only — no configuration object, no asset package, no
framework kernel.

- `asset(file, versionable = true)` — root-absolute URL with an optional
  cache-busting `?v=…` query (URL-encoded, before a `#fragment`).
- `jizyImg(src, alt, zoom = false, width = 0)` — `<img loading="lazy">` with
  width/height of the file served; `zoom` adds the `data-zoom`
  attribute the bundled `Modalizer.picviewer` reads to open a gallery layer;
  `width > 0` serves an on-demand cached thumbnail (`src` = thumb, `data-src` =
  original for lozad) — the attributes are then the thumb's.

Without a `width`, a simple front site serves the original asset with native
lazy-loading — thumbnails are opt-in per call.

## Usage

```php
use JDZ\FrontUi\Twig\FrontUiExtension;
use Slim\Views\Twig;

$twig = Twig::create(__DIR__ . '/templates');
$twig->addExtension(new FrontUiExtension(
    __DIR__ . '/public',   // web root, for image dimensions
    '160',                 // asset cache-busting version
    // optional: thumbsDir = 'thumbs' (thumbnail cache under the web root),
    //           cacheLife = 0 (seconds before a thumbnail is rebuilt; 0 = never),
    //           fallbackSrc = '' (placeholder served when a source file is missing)
));
```

```twig
<link rel="stylesheet" href="{{ asset('assets/css/theme.min.css') }}" />
<figure>{{ jizyImg('media/pages/photo.jpg', 'Légende', true) }}</figure>
```

```php
use JDZ\Ui\Html\Helper;
use JDZ\Ui\Html\Sanitizer;

$clean = Helper::clean($redactorContent);   // tag whitelist + FR typography
$tidy  = Sanitizer::clean($clean);          // strip inline styles + empty nodes
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md); [UPGRADE.md](UPGRADE.md) to move from 1.x to 2.0.0.

## License

MIT — see [LICENSE](LICENSE).
