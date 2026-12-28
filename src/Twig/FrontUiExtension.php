<?php

declare(strict_types=1);

namespace JDZ\FrontUi\Twig;

use JDZ\Ui\Html\Image;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Twig helpers shared by simple Slim/Twig front sites:
 *
 *   asset(file, versionable = true)          → versioned URL under the web root
 *   jizyImg(src, alt, zoom = false, width=0) → native lazy <img>, picviewer-ready;
 *                                              width>0 → on-demand cached thumbnail
 *                                              (src=thumb + data-src=original for lozad)
 *
 * Framework-free replacement for the framework's JizyTwigExtension. Register it on
 * the site's Twig environment with the public path, a cache-busting version string,
 * and (optionally) the thumbnail cache dir + cache-life.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
final class FrontUiExtension extends AbstractExtension
{
    private readonly Image $image;

    /**
     * @param string $publicPath   the web root: asset() URLs are relative to it, images are looked up under it
     * @param string $assetVersion appended to versionable asset() URLs as ?v=…; '' appends nothing
     * @param string $thumbsDir    the thumbnail cache folder, under the public path
     * @param int    $cacheLife    seconds a thumbnail is kept; 0: until its source changes
     * @param string $fallbackSrc  the image rendered for a missing source; '' renders the source as given
     */
    public function __construct(
        private string $publicPath,
        private string $assetVersion = '',
        string $thumbsDir = 'thumbs',
        int $cacheLife = 0,
        string $fallbackSrc = '',
    ) {
        $this->publicPath = rtrim($publicPath, '/\\');
        $this->image = new Image($this->publicPath, $thumbsDir, $cacheLife, $fallbackSrc);
    }

    /**
     * `asset()` and `jizyImg()`; jizyImg's output is HTML-safe, so a template does not escape it.
     *
     * @return list<TwigFunction>
     */
    public function getFunctions(): array
    {
        return [
            new TwigFunction('asset', [$this, 'asset']),
            new TwigFunction('jizyImg', [$this, 'jizyImg'], ['is_safe' => ['html']]),
        ];
    }

    /**
     * Root-absolute URL for a file under the web root, with an optional
     * cache-busting ?v=… query: URL-encoded, after an existing query, before a fragment.
     */
    public function asset(string $file, bool $versionable = true): string
    {
        $url = '/' . ltrim($file, '/');

        if ($versionable && '' !== $this->assetVersion) {
            // the version goes before a fragment: after it, the browser never sends it
            $fragment = '';
            if (false !== ($hash = strpos($url, '#'))) {
                $fragment = substr($url, $hash);
                $url = substr($url, 0, $hash);
            }

            $url .= (str_contains($url, '?') ? '&' : '?') . 'v=' . rawurlencode($this->assetVersion) . $fragment;
        }

        return $url;
    }

    /**
     * Native lazy <img>. When $zoom is true the picviewer gallery attribute is
     * added. When $width > 0 an on-demand thumbnail is generated/served. The markup
     * is jdz/ui's Html\Image: a missing source (a NUL byte or a `..` segment included)
     * renders the fallback.
     */
    public function jizyImg(string $src, string $alt = '', bool $zoom = false, int $width = 0): string
    {
        return $this->image->render($src, $alt, $zoom, $width);
    }
}
