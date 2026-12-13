<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores images on the public disk.
 * Raster images (jpg, png, webp) are re-encoded to WebP with GD and resized to fit the given box,
 * which also strips metadata and anything that is not image data.
 * SVGs are always passed through SvgSanitizer before they are stored.
 */
class ImageStore
{
    public const DISK = 'public';

    /**
     * @param  UploadedFile|string  $source  an upload or an absolute file path
     * @return string path on the public disk, e.g. "products/tafuri-hrms-8f3k2a.webp"
     */
    public static function store(UploadedFile|string $source, string $directory, ?int $maxWidth = null, ?int $maxHeight = null, int $quality = 82, ?string $name = null): string
    {
        $path = $source instanceof UploadedFile ? $source->getRealPath() : $source;
        $original = $source instanceof UploadedFile ? $source->getClientOriginalName() : basename($source);
        $base = Str::slug($name ?? pathinfo($original, PATHINFO_FILENAME)) ?: 'image';
        $base = Str::limit($base, 60, '').'-'.Str::lower(Str::random(6));

        if (self::isSvg($path, $original)) {
            $clean = SvgSanitizer::clean((string) file_get_contents($path));
            if ($clean === null) {
                throw new RuntimeException('The SVG could not be sanitised.');
            }
            $target = trim($directory, '/')."/{$base}.svg";
            Storage::disk(self::DISK)->put($target, $clean);

            return $target;
        }

        $image = self::load($path);
        $image = self::fit($image, $maxWidth, $maxHeight);

        ob_start();
        imagewebp($image, null, $quality);
        $data = (string) ob_get_clean();
        imagedestroy($image);

        $target = trim($directory, '/')."/{$base}.webp";
        Storage::disk(self::DISK)->put($target, $data);

        return $target;
    }

    public static function delete(?string $path): void
    {
        if ($path && Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }
    }

    public static function isSvg(string $path, ?string $name = null): bool
    {
        $ext = strtolower(pathinfo($name ?? $path, PATHINFO_EXTENSION));

        return $ext === 'svg' || (is_file($path) && str_contains((string) mime_content_type($path), 'svg'));
    }

    /** @return \GdImage */
    private static function load(string $path)
    {
        $info = @getimagesize($path);
        $image = match ($info[2] ?? null) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => @imagecreatefromwebp($path),
            default => false,
        };

        if (! $image) {
            throw new RuntimeException('Unsupported or unreadable image.');
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        return $image;
    }

    /**
     * @param  \GdImage  $image
     * @return \GdImage
     */
    private static function fit($image, ?int $maxWidth, ?int $maxHeight)
    {
        $w = imagesx($image);
        $h = imagesy($image);
        $scale = min(1, $maxWidth ? $maxWidth / $w : 1, $maxHeight ? $maxHeight / $h : 1);

        if ($scale >= 1) {
            return $image;
        }

        $nw = max(1, (int) round($w * $scale));
        $nh = max(1, (int) round($h * $scale));
        $resized = imagecreatetruecolor($nw, $nh);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $nw, $nh, $w, $h);
        imagedestroy($image);

        return $resized;
    }
}
