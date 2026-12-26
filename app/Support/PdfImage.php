<?php

namespace App\Support;

use App\Models\Asset;

/**
 * Prepares raster images for Dompdf output.
 *
 * Dompdf converts WebP photos to lossless PNGs through GD, which is slow,
 * memory heavy, and bloats multi-page PDFs. Downscaling photos to a compact
 * JPEG here keeps profile PDFs small and fast enough for bulk printing.
 *
 * Photos are also centre-cropped to a uniform 4:3 frame so every profile row
 * has the same height and fits on a single page.
 */
final class PdfImage
{
    private const MAX_SOURCE_PIXELS = 40_000_000;

    private const MAX_FALLBACK_BYTES = 5_242_880;

    private const ASPECT_RATIO = 4 / 3;

    public static function photoDataUri(Asset $asset, int $maxDimension = 600, int $quality = 75): ?string
    {
        $path = $asset->photoAbsolutePath();

        return $path !== null ? self::dataUri($path, $maxDimension, $quality) : null;
    }

    public static function dataUri(string $path, int $maxDimension = 600, int $quality = 75): ?string
    {
        if (! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $info = @getimagesize($path);

        if ($info === false) {
            return null;
        }

        [$width, $height, $type] = $info;

        if ($width < 1 || $height < 1 || $width * $height > self::MAX_SOURCE_PIXELS) {
            return null;
        }

        $contents = @file_get_contents($path);

        if ($contents === false) {
            return null;
        }

        if (function_exists('imagecreatefromstring')) {
            $source = @imagecreatefromstring($contents);

            if ($source !== false) {
                $jpeg = self::toJpeg($source, $width, $height, $maxDimension, $quality);

                if ($jpeg !== null) {
                    return 'data:image/jpeg;base64,'.base64_encode($jpeg);
                }
            }
        }

        // JPEGs embed directly in PDF without GD; keep them as a fallback.
        if ($type === IMAGETYPE_JPEG && strlen($contents) <= self::MAX_FALLBACK_BYTES) {
            return 'data:image/jpeg;base64,'.base64_encode($contents);
        }

        return null;
    }

    private static function toJpeg(\GdImage $source, int $width, int $height, int $maxDimension, int $quality): ?string
    {
        if ($width / $height > self::ASPECT_RATIO) {
            $cropHeight = $height;
            $cropWidth = max(1, (int) round($height * self::ASPECT_RATIO));
        } else {
            $cropWidth = $width;
            $cropHeight = max(1, (int) round($width / self::ASPECT_RATIO));
        }

        $sourceX = (int) floor(($width - $cropWidth) / 2);
        $sourceY = (int) floor(($height - $cropHeight) / 2);

        $targetWidth = max(1, min($cropWidth, $maxDimension));
        $targetHeight = max(1, (int) round($targetWidth / self::ASPECT_RATIO));

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);

        if ($canvas === false) {
            return null;
        }

        // Flatten transparency onto white so the PDF never gets alpha masks.
        $white = imagecolorallocate($canvas, 255, 255, 255);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $white);
        imagecopyresampled(
            $canvas,
            $source,
            0,
            0,
            $sourceX,
            $sourceY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight,
        );

        ob_start();
        $encoded = imagejpeg($canvas, null, max(1, min(100, $quality)));
        $jpeg = (string) ob_get_clean();

        return $encoded && $jpeg !== '' ? $jpeg : null;
    }
}
