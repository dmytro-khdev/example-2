<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Throwable;

class CategoryTest extends TestCase
{
    const URL = '/api/v1/admin/categories';
    private array $requestData;
    private mixed $responseData;

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();
        $this->setUpMediaFile();
        $this->setUpMockData();

        Category::truncate();
    }

    private function setUpMockData(): void
    {
        $this->requestData = [
            'parent_id' => null,
            'url' => 'test-url',
            'sort' => 0,
            'status' => true,
            'image' => $this->mediaFile,
            'banner' => $this->mediaFile,
            'translations' => [
                'en' => [
                    'language' => 'en',
                    'name' => 'test name',
                    'description' => 'test description',
                    'short_description' => 'test short description',
                    'meta_title' => 'test meta title',
                    'meta_description' => 'test meta description',
                ],
                'ua' => [
                    'language' => 'ua',
                    'name' => 'test ua name',
                    'description' => 'test ua description',
                    'short_description' => 'test ua short description',
                    'meta_title' => 'test ua meta title',
                    'meta_description' => 'test ua meta description',
                ],
            ]
        ];

        $this->responseData = $this->requestData;
        $this->responseData['image'] = ['collection_name' => 'image'];
        $this->responseData['banner'] = ['collection_name' => 'banner'];
    }

    public function test_admin_categories()
    {
        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $this->requestData);

        $entityId = $response->json('data.id');
        $entityCreated = $response->json('data');

        $response->assertJson(['data' => $this->responseData])
            ->assertStatus(201);

        /** List */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL)
            ->assertJson(['data' => [$this->responseData]])
            ->assertStatus(200);

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL . '/' . $entityId)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);

        /** Edit */
        $this->requestData['image'] = $entityCreated['image'];
        $this->requestData['banner'] = $entityCreated['banner'];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/' . $entityId, $this->requestData)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);

        /** Delete */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId)
            ->assertStatus(204);
    }
}
