<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebpUpload
{
    /**
     * Store an uploaded image as WebP on the public disk.
     * SVGs and unsupported files fall back to the original stored file.
     *
     * @return string disk-relative path (e.g. "projects/abc.webp")
     */
    public static function store(UploadedFile $file, string $dir = 'images', int $quality = 82, int $maxWidth = 1920): string
    {
        $dir = trim($dir, '/');
        $ext = strtolower($file->getClientOriginalExtension());

        // Keep vector files as-is.
        if ($ext === 'svg') {
            return $file->store($dir, 'public');
        }

        $body = @file_get_contents($file->getRealPath());
        $src = $body !== false ? @imagecreatefromstring($body) : false;

        if ($src === false || ! function_exists('imagewebp')) {
            return $file->store($dir, 'public');
        }

        $rel = $dir.'/'.Str::random(28).'.webp';
        $abs = Storage::disk('public')->path($rel);
        $targetDir = dirname($abs);

        if (! is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        $w = imagesx($src);
        $h = imagesy($src);

        if ($maxWidth > 0 && $w > $maxWidth) {
            $nh = max(1, (int) round($h * $maxWidth / $w));
            $dst = imagecreatetruecolor($maxWidth, $nh);
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
            imagedestroy($src);
            $src = $dst;
        }

        $ok = @imagewebp($src, $abs, $quality);
        imagedestroy($src);

        return $ok ? $rel : $file->store($dir, 'public');
    }
}