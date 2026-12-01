<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

final class ImageUpload
{
    private const MAX_SOURCE_PIXELS = 40_000_000;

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
                    imagedestroy($image);
                    $image = $resized;
                } else {
                    imagedestroy($resized);
                }
            }
        }

        imagealphablending($image, false);
        imagesavealpha($image, true);

        $temporaryPath = tempnam(sys_get_temp_dir(), 'asseta-webp-');

        if ($temporaryPath === false) {
            imagedestroy($image);

            return null;
        }

        @unlink($temporaryPath);
        $temporaryPath .= '.webp';
        $encoded = imagewebp($image, $temporaryPath, $quality);
        imagedestroy($image);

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

        imagedestroy($image);

        return $rotated;
    }
}
