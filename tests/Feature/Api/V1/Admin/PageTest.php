<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class PageTest extends TestCase
{
    const URL = '/api/v1/admin/pages';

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

        Page::truncate();
    }

    private function setUpMockData(): void
    {
        $this->requestData = [
            'url' => 'test-url',
            'status' => true,
            'image' => $this->mediaFile,
            'banner' => $this->mediaFile,
            'translations' => [
                'en' => [
                    'language' => 'en',
                    'name' => 'test name',
                    'description' => 'test description',
                    'meta_title' => 'test meta title',
                    'meta_description' => 'test meta description',
                ],
                'ua' => [
                    'language' => 'ua',
                    'name' => 'test ua name',
                    'description' => 'test ua description',
                    'meta_title' => 'test ua meta title',
                    'meta_description' => 'test ua meta description',
                ],
            ]
        ];

        $this->responseData = $this->requestData;
        $this->responseData['image'] = ['collection_name' => 'image'];
        $this->responseData['banner'] = ['collection_name' => 'banner'];
    }


    public function test_admin_page()
    {
        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $this->requestData);

        $entityId = $response->json('data.id');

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
        $entity = Page::factory()->create();

        $this->requestData['url'] = $this->responseData['url'] = 'test-url-edit';

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/' . $entity->id, $this->requestData)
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
