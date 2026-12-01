<?php

namespace Tests\Feature;

use App\Support\ImageUpload;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    public function test_large_images_are_resized_and_stored_as_webp(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->image('large.jpg', 3000, 2000);
        $path = ImageUpload::store($file, 'uploads', 'public', 800, 80);

        $this->assertStringEndsWith('.webp', $path);
        Storage::disk('public')->assertExists($path);

        $contents = Storage::disk('public')->get($path);
        $image = imagecreatefromstring($contents);

        $this->assertNotFalse($image);
        $this->assertLessThanOrEqual(800, max(imagesx($image), imagesy($image)));
    }

    public function test_non_image_files_are_stored_without_conversion(): void
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('document.pdf', 10, 'application/pdf');
        $path = ImageUpload::store($file, 'uploads', 'public');

        $this->assertStringEndsWith('.pdf', $path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_media_files_are_prepared_as_temporary_webp_files(): void
    {
        $file = UploadedFile::fake()->image('avatar.png', 900, 900);
        $prepared = ImageUpload::prepareForMedia($file, 300);

        $this->assertTrue($prepared['cleanup']);
        $this->assertStringEndsWith('.webp', $prepared['path']);
        $this->assertFileExists($prepared['path']);

        @unlink($prepared['path']);
    }
}
