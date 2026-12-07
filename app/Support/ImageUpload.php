<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class ImageUpload
{
    private const MAX_SOURCE_PIXELS = 40_000_000;

    private static bool $fallbackLogged = false;

    /**
     * Store an upload, converting raster images to compressed WebP.
     * Non-image files (for example PDFs) are stored unchanged.
     */
    public static function store(
        UploadedFile $file,
        string $directory,
        string $disk = 'public',
        int $maxDimension = 1920,
        int $quality = 82,
    ): string {
        $encoded = self::encodeWebp($file, $maxDimension, $quality);

        if ($encoded !== null) {
            try {
                $contents = file_get_contents($encoded);

                if ($contents !== false) {
                    $path = trim($directory, '/').'/'.Str::random(40).'.webp';

                    if (Storage::disk($disk)->put($path, $contents)) {
                        return $path;
                    }
                }
            } finally {
                @unlink($encoded);
            }
        }

        $sourcePath = $file->getRealPath();

        if (! self::$fallbackLogged && $sourcePath !== false && @getimagesize($sourcePath) !== false) {
            self::$fallbackLogged = true;

            Log::warning('ImageUpload: WebP encoding is unavailable on this server; the original image was stored without compression.', [
                'directory' => $directory,
                'mime' => $file->getMimeType(),
            ]);
        }

        return $file->store($directory, $disk);
    }

    /**
     * Prepare a file for Media Library. Images are converted to WebP in a
     * temporary file; callers must remove the returned path when cleanup is true.
     *
     * @return array{path: string, name: string, cleanup: bool}
     */
    public static function prepareForMedia(
        UploadedFile $file,
        int $maxDimension = 1920,
        int $quality = 82,
    ): array {
        $encoded = self::encodeWebp($file, $maxDimension, $quality);

        if ($encoded === null) {
            $path = $file->getRealPath();

            if ($path === false) {
                throw new RuntimeException('File upload tidak dapat dibaca.');
            }

            return [
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'cleanup' => false,
            ];
        }

        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $baseName = $baseName !== '' ? $baseName : 'image';

        return [
            'path' => $encoded,
            'name' => $baseName.'.webp',
            'cleanup' => true,
        ];
    }

    private static function encodeWebp(UploadedFile $file, int $maxDimension, int $quality): ?string
    {
        return self::encodeWebpWithGd($file, $maxDimension, $quality)
            ?? self::encodeWebpWithImagick($file, $maxDimension, $quality);
    }

    private static function encodeWebpWithImagick(UploadedFile $file, int $maxDimension, int $quality): ?string
    {
        if (! extension_loaded('imagick') || ! class_exists(\Imagick::class)) {
            return null;
        }

        $sourcePath = $file->getRealPath();

        if ($sourcePath === false || ! is_file($sourcePath)) {
            return null;
        }

        $info = @getimagesize($sourcePath);

        if ($info === false) {
            return null;
        }

        if (! in_array((int) ($info[2] ?? 0), [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }

        if ((int) ($info[0] ?? 0) < 1 || (int) ($info[1] ?? 0) < 1
            || ((int) $info[0] * (int) $info[1]) > self::MAX_SOURCE_PIXELS) {
            return null;
        }

        $temporaryPath = null;
        $image = null;

        try {
            if (\Imagick::queryFormats('WEBP') === []) {
                return null;
            }

            $image = new \Imagick($sourcePath);
            $image->autoOrient();

            if ($image->getImageWidth() > $maxDimension || $image->getImageHeight() > $maxDimension) {
                $image->thumbnailImage($maxDimension, $maxDimension, true, true);
            }

            $image->setImageFormat('webp');
            $image->setImageCompressionQuality($quality);

            $temporaryPath = tempnam(sys_get_temp_dir(), 'asseta-webp-');

            if ($temporaryPath === false) {
                return null;
            }

            @unlink($temporaryPath);
            $temporaryPath .= '.webp';

            if (! $image->writeImage($temporaryPath) || ! is_file($temporaryPath) || filesize($temporaryPath) < 1) {
                @unlink($temporaryPath);

                return null;
            }

            return $temporaryPath;
        } catch (\Throwable) {
            if ($temporaryPath !== null) {
                @unlink($temporaryPath);
            }

            return null;
        } finally {
            $image?->clear();
        }
    }

    private static function encodeWebpWithGd(UploadedFile $file, int $maxDimension, int $quality): ?string
    {
        if (! function_exists('imagewebp')) {
            return null;
        }

        $sourcePath = $file->getRealPath();

        if ($sourcePath === false || ! is_file($sourcePath)) {
            return null;
        }

        $info = @getimagesize($sourcePath);

        if ($info === false) {
            return null;
        }

        $type = (int) ($info[2] ?? 0);
        $width = (int) ($info[0] ?? 0);
        $height = (int) ($info[1] ?? 0);

        if (! in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
            return null;
        }

        if ($width < 1 || $height < 1 || ($width * $height) > self::MAX_SOURCE_PIXELS) {
            return null;
        }

        $contents = @file_get_contents($sourcePath);
        $image = $contents !== false ? @imagecreatefromstring($contents) : false;

        if ($image === false) {
            return null;
        }

        $image = self::orient($image, $sourcePath, $type);

        $imageWidth = imagesx($image);
        $imageHeight = imagesy($image);
        $scale = min(1, $maxDimension / max($imageWidth, $imageHeight));

        if ($scale < 1) {
            $targetWidth = max(1, (int) round($imageWidth * $scale));
            $targetHeight = max(1, (int) round($imageHeight * $scale));
            $resized = imagecreatetruecolor($targetWidth, $targetHeight);

            if ($resized !== false) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);

                if (imagecopyresampled($resized, $image, 0, 0, 0, 0, $targetWidth, $targetHeight, $imageWidth, $imageHeight)) {
                    $image = $resized;
                }
            }
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $temporaryPath = tempnam(sys_get_temp_dir(), 'asseta-webp-');

        if ($temporaryPath === false) {
            return null;
        }

        @unlink($temporaryPath);
        $temporaryPath .= '.webp';
        $encoded = imagewebp($image, $temporaryPath, $quality);

        if (! $encoded) {
            @unlink($temporaryPath);

            return null;
        }

        return $temporaryPath;
    }

    private static function orient(\GdImage $image, string $path, int $type): \GdImage
    {
        if ($type !== IMAGETYPE_JPEG || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        $angle = match ($orientation) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        if ($angle === 0) {
            return $image;
        }

        $rotated = imagerotate($image, $angle, 0);

        if ($rotated === false) {
            return $image;
        }

        return $rotated;
    }
}
