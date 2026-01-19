<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\TempMediaFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Tests\TestCase;
use Throwable;

class UploadMediaTest extends TestCase
{
    const URL = '/api/v1/upload-media';

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();
    }

    public function test_upload_media()
    {
        $file = UploadedFile::fake()->image('image.jpg');

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, [
            'file' => $file,
        ])->assertJsonStructure([
            'id',
            'name',
            'file_name',
            'conversions_disk',
            'collection_name',
            'mime_type',
            'size',
            'custom_properties',
            'generated_conversions',
            'responsive_images',
            'manipulations',
            'model_id',
            'model_type',
            'uuid',
            'order_column',
            'updated_at',
            'created_at',
            'original_url',
            'preview_url',
        ])->assertStatus(201);
    }


    public function test_delete_media()
    {
        $file = UploadedFile::fake()->image('image.jpg');

        $media = TempMediaFile::create(['name' => 'test file'])
            ->addMedia($file->path())
            ->toMediaCollection('temp_media');

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson('/api/v1/destroy-media/' . $media->id)
            ->assertStatus(204);
    }
}
