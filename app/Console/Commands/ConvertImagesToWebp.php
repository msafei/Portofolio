<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConvertImagesToWebp extends Command
{
    protected $signature = 'images:webp {--delete-original} {--quality=82} {--max-width=1920}';

    protected $description = 'Convert existing raster images to WebP (public/assets + storage/app/public) and update known DB image paths.';

    private array $targets = [
        'profiles' => ['media_path'],
        'projects' => ['image_path'],
        'experiences' => ['logo_path'],
        'expertises' => ['logo_path'],
        'certificates' => ['image_path'],
        'testimonials' => ['avatar_path'],
    ];

    public function handle(): int
    {
        $quality = (int) $this->option('quality');
        $maxWidth = (int) $this->option('max-width');
        $delete = (bool) $this->option('delete-original');

        $dirs = [public_path('assets/img'), storage_path('app/public')];
        $converted = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($dirs as $root) {
            if (! is_dir($root)) {
                continue;
            }

            $it = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($it as $file) {
                /** @var \SplFileInfo $file */
                if (! $file->isFile()) {
                    continue;
                }

                $ext = strtolower($file->getExtension());
                if (! in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'bmp'], true)) {
                    continue;
                }

                $src = $file->getPathname();
                $webp = preg_replace('/\.(jpe?g|png|gif|bmp)$/i', '.webp', $src);

                if (is_file($webp) && filemtime($webp) >= filemtime($src)) {
                    $skipped++;

                    if ($delete) {
                        @unlink($src);
                    }

                    continue;
                }

                $body = @file_get_contents($src);
                $img = $body !== false ? @imagecreatefromstring($body) : false;

                if ($img === false) {
                    $failed++;

                    continue;
                }

                $w = imagesx($img);
                $h = imagesy($img);

                if ($maxWidth > 0 && $w > $maxWidth) {
                    $nh = max(1, (int) round($h * $maxWidth / $w));
                    $dst = imagecreatetruecolor($maxWidth, $nh);
                    imagealphablending($dst, false);
                    imagesavealpha($dst, true);
                    imagecopyresampled($dst, $img, 0, 0, 0, 0, $maxWidth, $nh, $w, $h);
                    imagedestroy($img);
                    $img = $dst;
                }

                if (@imagewebp($img, $webp, $quality)) {
                    $converted++;

                    if ($delete) {
                        @unlink($src);
                    }
                } else {
                    $failed++;
                }

                imagedestroy($img);
            }
        }

        $this->info("images converted={$converted} skipped={$skipped} failed={$failed}");

        $updated = 0;

        foreach ($this->targets as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                $rows = DB::table($table)->whereNotNull($column)->where($column, '<>', '')->get(['id', $column]);

                foreach ($rows as $row) {
                    $value = (string) $row->{$column};

                    if (! preg_match('/\.(jpe?g|png|gif|bmp)$/i', $value)) {
                        continue;
                    }

                    $abs = $this->resolve($value);
                    $webpAbs = preg_replace('/\.(jpe?g|png|gif|bmp)$/i', '.webp', $abs);

                    if (! is_file($webpAbs)) {
                        continue;
                    }

                    $newValue = preg_replace('/\.(jpe?g|png|gif|bmp)$/i', '.webp', $value);
                    DB::table($table)->where('id', $row->id)->update([$column => $newValue]);
                    $updated++;
                }
            }
        }

        $this->info("db references updated={$updated}");

        return self::SUCCESS;
    }

    private function resolve(string $path): string
    {
        if (str_starts_with($path, 'storage/')) {
            return storage_path('app/public/'.substr($path, strlen('storage/')));
        }

        if (str_starts_with($path, 'assets/')) {
            return public_path($path);
        }

        return storage_path('app/public/'.ltrim($path, '/'));
    }
}