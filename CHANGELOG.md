# Changelog

## 2.0.0 — 2026-12-28

Requires PHP 8.5 (tested on 8.5 and 8.6), `jdz/ui ^2.0` and `twig/twig ^3.32.1`, the release that fixes Twig's latest advisories. `asset()` and `jizyImg()` give the same output as 1.5.0.

- Removed: the aliases `JDZ\FrontUi\Html\Attributes`, `Helper` and `Image`, deprecated since 1.5.0. See [UPGRADE.md](UPGRADE.md).
- `FrontUiExtension` is `final`.
- PHPUnit 13.

## 1.5.0 — 2026-12-20

PHP 8.2 to 8.6 compatibility; still `php >=8.2`. Read [UPGRADE.md](UPGRADE.md) for what 2.0.0 changes.

- `asset()`: the `?v=…` version goes before a fragment (`asset('img/sprite.svg#icon')` gives `/img/sprite.svg?v=3#icon`; it gave `/img/sprite.svg#icon?v=3`, and the browser never sent the version), and the version is URL-encoded (`rawurlencode()`). A numeric version gives the same URLs as before.
- `jizyImg()`: a source with a NUL byte renders the fallback image. PHP 8.6 throws a `ValueError` on such a path, which made the whole page fail; the guard is in jdz/ui 1.3.0's `Html\Image`, which the extension now uses directly.
- `JDZ\FrontUi\Html\Attributes`, `Helper` and `Image` are `@deprecated`: use `JDZ\Ui\Html\Attributes`, `Helper` and `Image`. They are removed in 2.0.0.
- composer.json: `jdz/ui ^1.3` (the four-argument `Image`, the image dimensions and the NUL guard; `^1.0` allowed releases without them). `twig/twig ^3.31.1`, the release that fixes Twig's advisories. `ext-gd` in `require-dev` for the tests. PHPUnit fails on a deprecation.
- `jizyImg()` with `zoom` writes `data-zoom` as a root-absolute URL (`/img/photo.jpg`), as jdz/ui does since 1.2.3: a site still on an older jdz/ui sees the change with this update.
- Docblocks on the constructor and `getFunctions()`. README: the requirements; the changelog moved to this file.

## 1.4.0 — 2026-09-09

- README wording only.

## 1.3.0 — 2026-08-19

- The Html layer (`Image`, `Helper`, `Attributes`) moved to jdz/ui; `JDZ\FrontUi\Html\*` kept as aliases.

## 1.2.0 — 2026-07-02

- Image fallback (`fallbackSrc`).

## 1.1.0 — 2026-06-30

- Opt-in on-demand thumbnail mode (`jizyImg()` width).

## 1.0.0 — 2026-06-25

- Initial release.
