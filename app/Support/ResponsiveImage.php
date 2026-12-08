<?php

namespace App\Support;

class ResponsiveImage
{
    public static function absPath(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '' || preg_match('#^(https?:)?//#', $path) === 1) {
            return null;
        }

        if (str_starts_with($path, 'storage/')) {
            return storage_path('app/public/'.substr($path, strlen('storage/')));
        }

        if (str_starts_with($path, 'assets/')) {
            return public_path($path);
        }

        return storage_path('app/public/'.ltrim($path, '/'));
    }

    public static function urlForAbs(string $abs): string
    {
        $abs = str_replace('\\', '/', $abs);
        $public = str_replace('\\', '/', public_path());
        $storage = str_replace('\\', '/', storage_path('app/public'));

        if (str_starts_with($abs, $public.'/')) {
            return asset(ltrim(substr($abs, strlen($public)), '/'));
        }

        if (str_starts_with($abs, $storage.'/')) {
            return asset('storage/'.ltrim(substr($abs, strlen($storage)), '/'));
        }

        return asset('storage/'.basename($abs));
    }

    /**
     * Generate (once) and return width => URL map of WebP variants.
     *
     * @return array<int, string>
     */
    public static function variants(?string $path, array $widths = [640, 900, 1200]): array
    {
        $abs = self::absPath($path);

        if (! $abs || ! is_file($abs)) {
            return [];
        }

        $ext = strtolower(pathinfo($abs, PATHINFO_EXTENSION));

        if (in_array($ext, ['svg', 'gif'], true)) {
            return [];
        }

        $size = @getimagesize($abs);

        if (! $size || $size[0] <= 0) {
            return [];
        }

        $originalWidth = (int) $size[0];
        $dir = dirname($abs);
        $base = pathinfo($abs, PATHINFO_FILENAME);
        $out = [];

        foreach ($widths as $width) {
            $width = (int) $width;

            if ($width <= 0 || $width >= $originalWidth) {
                continue;
            }

            $file = $dir.'/'.$base.'-'.$width.'.webp';

            if (! is_file($file)) {
                self::resize($abs, $file, $width);
            }

            if (is_file($file)) {
                $out[$width] = self::urlForAbs($file);
            }
        }

        return $out;
    }

    public static function dims(?string $path): array
    {
        $abs = self::absPath($path);

        if (! $abs || ! is_file($abs)) {
            return [0, 0];
        }

        $size = @getimagesize($abs);

        return $size ? [(int) $size[0], (int) $size[1]] : [0, 0];
    }

    private static function resize(string $src, string $dst, int $width): void
    {
        $body = @file_get_contents($src);

        if ($body === false) {
            return;
        }

        $img = @imagecreatefromstring($body);

        if ($img === false) {
            return;
        }

        $ow = imagesx($img);
        $oh = imagesy($img);

        if ($ow <= 0 || $oh <= 0) {
            imagedestroy($img);

            return;
        }

        $nh = max(1, (int) round($oh * $width / $ow));
        $dstImg = imagecreatetruecolor($width, $nh);
        imagealphablending($dstImg, false);
        imagesavealpha($dstImg, true);
        imagecopyresampled($dstImg, $img, 0, 0, 0, 0, $width, $nh, $ow, $oh);
        @imagewebp($dstImg, $dst, 82);
        imagedestroy($dstImg);
        imagedestroy($img);
    }
}