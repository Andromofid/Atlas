<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SocialImage
{
    public const WIDTH = 1200;
    public const HEIGHT = 630;

    private static function path(string $cover): string
    {
        return 'social/'.hash('sha256', $cover).'.jpg';
    }

    private static function marker(string $cover): string
    {
        return 'social-image:'.config('atlas.image_disk').':'.$cover;
    }

    public static function url(?string $cover): ?string
    {
        if (! $cover) {
            return null;
        }

        $name = config('atlas.image_disk');
        $disk = Storage::disk($name);
        $path = self::path($cover);
        $ready = config("filesystems.disks.$name.driver") === 'local'
            ? $disk->exists($cover) && $disk->exists($path)
            : Cache::store('file')->has(self::marker($cover));

        if (! $ready) {
            return null;
        }

        $url = $disk->url($path);

        return str_starts_with($url, '/') ? rtrim(config('app.url'), '/').$url : $url;
    }

    public static function generate(string $cover): void
    {
        $disk = Storage::disk(config('atlas.image_disk'));
        $bytes = $disk->get($cover);
        if (! $bytes || ! $disk->put(self::path($cover), self::jpeg($bytes), 'public')) {
            throw new RuntimeException("Could not generate social image for $cover.");
        }

        if (config('filesystems.disks.'.config('atlas.image_disk').'.driver') !== 'local') {
            Cache::store('file')->forever(self::marker($cover), true);
        }
    }

    public static function remove(string $cover): void
    {
        Storage::disk(config('atlas.image_disk'))->delete(self::path($cover));
        Cache::store('file')->forget(self::marker($cover));
    }

    public static function jpeg(string $bytes): string
    {
        $size = getimagesizefromstring($bytes);
        if (! $size || $size[0] * $size[1] > 24000000) {
            throw new RuntimeException('Unsupported dimensions for social preview.');
        }
        $source = imagecreatefromstring($bytes);
        if (! $source) {
            throw new RuntimeException('Could not decode the cover image.');
        }

        [$width, $height] = $size;
        $scale = min($width / self::WIDTH, $height / self::HEIGHT);
        $cropWidth = (int) round(self::WIDTH * $scale);
        $cropHeight = (int) round(self::HEIGHT * $scale);
        $preview = imagecreatetruecolor(self::WIDTH, self::HEIGHT);
        imagefill($preview, 0, 0, imagecolorallocate($preview, 255, 255, 255));
        imagecopyresampled($preview, $source, 0, 0, intdiv($width - $cropWidth, 2),
            intdiv($height - $cropHeight, 2), self::WIDTH, self::HEIGHT, $cropWidth, $cropHeight);

        $stream = fopen('php://temp', 'w+b');
        try {
            for ($quality = 92; $quality >= 68; $quality -= 8) {
                rewind($stream);
                ftruncate($stream, 0);
                if (! imagejpeg($preview, $stream, $quality)) {
                    throw new RuntimeException('Could not encode the JPEG preview.');
                }
                if (ftell($stream) <= 400000) {
                    break;
                }
            }
            rewind($stream);

            return stream_get_contents($stream);
        } finally {
            fclose($stream);
        }
    }
}
