<?php

namespace App\Support;

class SiteUrl
{
    // Force the canonical www host on any apex shapirothehero.com URL.
    public static function www(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        return preg_replace('#https?://shapirothehero\.com(?![\w.-])#i', 'https://www.shapirothehero.com', $value);
    }

    // Serve the WebP twin of a local /assets/...png when one exists (originals stay in place for old links).
    public static function webp(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        return preg_replace_callback(
            '#((?:https?://(?:www\.)?shapirothehero\.com)?/?assets/[^"\'\s)]+?)\.png(?![\w])#i',
            function (array $m) {
                $path = preg_replace('#^https?://(?:www\.)?shapirothehero\.com#i', '', $m[1]);

                return is_file(public_path(ltrim($path, '/').'.webp')) ? $m[1].'.webp' : $m[0];
            },
            $value
        );
    }

    // Site origin, no trailing slash; production (or any apex/www host) is pinned to the www origin.
    public static function base(): string
    {
        $root = rtrim((string) self::www(url('/')), '/');

        return app()->isProduction() ? 'https://www.shapirothehero.com' : $root;
    }

    // Absolute asset URL on the site origin.
    public static function asset(string $path): string
    {
        return self::base().'/'.ltrim($path, '/');
    }

    // Canonical form of a page URL: www origin, original path.
    public static function page(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH) ?: '/';

        return app()->isProduction() ? self::base().$path : (string) self::www($url);
    }
}
