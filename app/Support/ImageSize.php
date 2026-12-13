<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Display size (CSS px) of an image on the public disk.
 * SVGs use their width/height attributes; raster images are treated as @2x.
 * Results are cached per path and modification time.
 */
class ImageSize
{
    /** @return array{0: int, 1: int}|null */
    public static function display(?string $path, string $disk = 'public'): ?array
    {
        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return null;
        }

        $absolute = Storage::disk($disk)->path($path);
        $key = 'image-size:'.md5($absolute.'|'.filemtime($absolute));

        return Cache::rememberForever($key, function () use ($absolute) {
            if (str_ends_with(strtolower($absolute), '.svg')) {
                return self::svgSize((string) file_get_contents($absolute));
            }

            $info = @getimagesize($absolute);

            return $info ? [(int) round($info[0] / 2), (int) round($info[1] / 2)] : null;
        });
    }

    /** @return array{0: int, 1: int}|null */
    private static function svgSize(string $svg): ?array
    {
        if (preg_match('/<svg[^>]*\bwidth="([\d.]+)(?:px)?"[^>]*\bheight="([\d.]+)(?:px)?"/i', $svg, $m)) {
            return [(int) round((float) $m[1]), (int) round((float) $m[2])];
        }

        if (preg_match('/viewBox="[\d.\-]+\s+[\d.\-]+\s+([\d.]+)\s+([\d.]+)"/i', $svg, $m)) {
            return [(int) round((float) $m[1]), (int) round((float) $m[2])];
        }

        return null;
    }
}
