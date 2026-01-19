<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\Module;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class LessonTest extends TestCase
{
    const URL = '/api/v1/admin/lessons';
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

        Lesson::truncate();
    }

    private function setUpMockData(): void
    {
        $module = Module::factory()->create();

        $this->requestData = [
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
                ],
                'ua' => [
                    'language' => 'ua',
                    'name' => 'test ua name',
                    'description' => 'test ua description',
                    'short_description' => 'test ua short description',
                ],
            ],
            'modules' => [$module->id]
        ];

        $this->responseData = $this->requestData;
        $this->responseData['modules'] = [['id' => $module->id, 'translations' => []]];
        $this->responseData['image'] = ['collection_name' => 'image'];
        $this->responseData['banner'] = ['collection_name' => 'banner'];
    }

    public function test_admin_lessons()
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
        $entity = Lesson::factory()->create();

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
