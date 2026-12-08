<?php

if (! function_exists('image_url')) {
    /**
     * Resolve a stored image path to a public URL.
     *
     * Supports legacy public paths ("assets/...", "storage/...") and
     * disk-relative uploads ("projects/xxx.webp").
     */
    function image_url(?string $path, string $fallback = ''): string
    {
        $path = $path !== null ? trim($path) : '';

        if ($path === '') {
            return $fallback !== '' ? asset($fallback) : '';
        }

        if (preg_match('#^(https?:)?//#', $path) === 1 || str_starts_with($path, 'data:')) {
            return $path;
        }

        if (str_starts_with($path, 'assets/') || str_starts_with($path, 'storage/')) {
            return asset($path);
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('image_srcset')) {
    /**
     * Build a srcset string of generated WebP variants (empty when not applicable).
     */
    function image_srcset(?string $path, array $widths = [640, 900, 1200]): string
    {
        $parts = [];

        foreach (\App\Support\ResponsiveImage::variants($path, $widths) as $width => $url) {
            $parts[] = $url.' '.$width.'w';
        }

        return implode(', ', $parts);
    }
}

if (! function_exists('image_dims')) {
    /**
     * @return array{0:int,1:int}
     */
    function image_dims(?string $path): array
    {
        return \App\Support\ResponsiveImage::dims($path);
    }
}