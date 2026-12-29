<?php

namespace App\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ResponsiveCover
{
    private static function directory(string $cover): string
    {
        return 'responsive/'.hash('sha256', $cover);
    }

    public static function srcset(string $cover): ?string
    {
        $name = config('atlas.image_disk');
        if (config("filesystems.disks.$name.driver") !== 'local') {
            return null;
        }

        $disk = Storage::disk($name);
        $directory = self::directory($cover);
        $manifest = $disk->path($directory.'/widths.json');
        if (! is_file($manifest)) {
            return null;
        }

        $candidates = [];
        foreach (json_decode(File::get($manifest), true, flags: JSON_THROW_ON_ERROR) as $width) {
            $candidates[] = $disk->url("$directory/$width.webp")." {$width}w";
        }

        return implode(', ', $candidates) ?: null;
    }

    public static function generate(string $cover): void
    {
        $name = config('atlas.image_disk');
        if (config("filesystems.disks.$name.driver") !== 'local' || ! function_exists('imagewebp')) {
            return;
        }

        $disk = Storage::disk($name);
        $source = $disk->path($cover);
        $size = is_file($source) ? getimagesize($source) : false;
        // The large originals measured on this site are PNGs.
        if (! $size || $size[2] !== IMAGETYPE_PNG || $size[0] * $size[1] > 24000000) {
            return;
        }

        $directory = self::directory($cover);
        $disk->makeDirectory($directory);
        $original = imagecreatefrompng($source);
        $widths = array_unique([min(480, $size[0]), min(960, $size[0]), min(1440, $size[0])]);
        $published = [];
        foreach ($widths as $width) {
            $height = max(1, (int) round($size[1] * $width / $size[0]));
            $image = imagecreatetruecolor($width, $height);
            imagealphablending($image, false);
            imagesavealpha($image, true);
            imagecopyresampled($image, $original, 0, 0, 0, 0, $width, $height, $size[0], $size[1]);
            $stream = fopen('php://temp', 'w+b');
            try {
                if (! imagewebp($image, $stream, 84) || ftell($stream) === 0) {
                    throw new RuntimeException("Could not encode responsive cover: $cover");
                }
                rewind($stream);
                File::replace($disk->path("$directory/$width.webp"), stream_get_contents($stream), 0644);
            } finally {
                fclose($stream);
            }
            $published[] = $width;
        }
        File::replace($disk->path($directory.'/widths.json'), json_encode($published, JSON_THROW_ON_ERROR), 0644);
    }

    public static function remove(string $cover): void
    {
        $name = config('atlas.image_disk');
        if (config("filesystems.disks.$name.driver") === 'local') {
            Storage::disk($name)->deleteDirectory(self::directory($cover));
        }
    }
}
