<?php

namespace Tests\Feature\Http\Controllers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaControllerTest extends TestCase
{
    public function test_serves_uploaded_product_photo_with_200_and_cache_header(): void
    {
        Storage::fake('public');
        $storedPath = UploadedFile::fake()->image('ayam-bakar.jpg', 400, 300)->store('products', 'public');

        $response = $this->get(route('media.show', ['path' => $storedPath]));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
        $this->assertStringContainsString('max-age=86400', (string) $response->headers->get('Cache-Control'));
    }

    public function test_returns_404_when_product_photo_does_not_exist(): void
    {
        Storage::fake('public');

        $response = $this->get('/media/products/tidak-ada.jpg');

        $response->assertNotFound();
    }

    public function test_returns_404_when_path_targets_disallowed_directory(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('private-notes/rahasia.txt', 'secret');

        $response = $this->get('/media/private-notes/rahasia.txt');

        $response->assertNotFound();
    }
}
