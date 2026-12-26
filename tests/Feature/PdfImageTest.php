<?php

namespace Tests\Feature;

use App\Support\PdfImage;
use PHPUnit\Framework\TestCase;

class PdfImageTest extends TestCase
{
    public function test_it_downscales_images_to_compact_jpeg_data_uris(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'pdfimg');
        $this->assertNotFalse($path);

        try {
            $image = imagecreatetruecolor(1200, 900);
            $this->assertNotFalse($image);
            imagepng($image, $path);

            $uri = PdfImage::dataUri($path, 300, 70);

            $this->assertNotNull($uri);
            $this->assertStringStartsWith('data:image/jpeg;base64,', $uri);

            $bytes = base64_decode(substr($uri, strlen('data:image/jpeg;base64,')), true);
            $info = getimagesizefromstring((string) $bytes);

            $this->assertSame(300, $info[0]);
            $this->assertSame(225, $info[1]);
            $this->assertSame('image/jpeg', $info['mime']);
        } finally {
            @unlink($path);
        }
    }

    public function test_it_crops_images_to_a_uniform_four_by_three_frame(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'pdfimg');
        $this->assertNotFalse($path);

        try {
            $image = imagecreatetruecolor(800, 1200);
            $this->assertNotFalse($image);
            imagepng($image, $path);

            $uri = PdfImage::dataUri($path, 300, 70);

            $this->assertNotNull($uri);

            $bytes = base64_decode(substr($uri, strlen('data:image/jpeg;base64,')), true);
            $info = getimagesizefromstring((string) $bytes);

            $this->assertSame(300, $info[0]);
            $this->assertSame(225, $info[1]);
        } finally {
            @unlink($path);
        }
    }

    public function test_it_returns_null_for_missing_files(): void
    {
        $this->assertNull(PdfImage::dataUri('/does/not/exist.png'));
    }
}
