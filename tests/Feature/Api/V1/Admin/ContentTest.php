<?php

namespace Tests\Feature;

use App\Models\Content\Contentable;
use App\Models\Lesson;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;
use Throwable;

class ContentTest extends TestCase
{
    const URL = '/api/v1/admin/contents';
    const LESSONS_URL = '/api/v1/admin/lessons';

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();

    }

    public function test_admin_content_meetings()
    {
        Contentable::truncate();

        $lessonId = Lesson::factory()->create()->id;

        $data = [
            'type' => 'meeting',
            'lesson_id' => $lessonId,
            'sort' => 2,
            'start_at' => Carbon::now()->format('Y-m-d H:i:s'),
            'finish_at' => Carbon::now()->format('Y-m-d H:i:s'),
        ];

        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $data)
            ->assertJson(['data' => $data])
            ->assertStatus(201);

        $entityId = $response->json('data.id');

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::LESSONS_URL . '/' . $lessonId)
            ->assertJson(['data' => ['content' => [$data]]])
            ->assertStatus(200);

        /** Edit */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/' . $entityId, $data)
            ->assertJson(['data' => $data])
            ->assertStatus(200);

        /** Delete */
        $deleteData = [
            'lesson_id' => $data['lesson_id'],
            'type' => $data['type'],
        ];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId, $deleteData)
            ->assertStatus(204);
    }

    public function test_admin_content_texts()
    {
        Contentable::truncate();

        $lessonId = Lesson::factory()->create()->id;

        $data = [
            'type' => 'text',
            'lesson_id' => $lessonId,
            'sort' => 2,
            'translations' => [
                'en' => [
                    'language' => 'en',
                    'name' => 'title',
                    'text' => 'text',
                ],
                'ua' => [
                    'language' => 'ua',
                    'name' => 'title',
                    'text' => 'text',
                ]
            ],
        ];

        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $data)
            ->assertJson(['data' => $data])
            ->assertStatus(201);

        $entityId = $response->json('data.id');

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::LESSONS_URL . '/' . $lessonId)
            ->assertJson(['data' => ['content' => [collect($data)->except('translations')->toArray()]]])
            ->assertStatus(200);

        /** Edit */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/' . $entityId, $data)
            ->assertJson(['data' => $data])
            ->assertStatus(200);

        /** Delete */
        $deleteData = [
            'lesson_id' => $data['lesson_id'],
            'type' => $data['type'],
        ];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId, $deleteData)
            ->assertStatus(204);
    }

    public function test_admin_content_videos()
    {
        Contentable::truncate();

        $lessonId = Lesson::factory()->create()->id;

        $data = [
            'type' => 'video',
            'lesson_id' => $lessonId,
            'sort' => 2,
            'url' => 'url-video',
        ];

        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $data)
            ->assertJson(['data' => $data])
            ->assertStatus(201);

        $entityId = $response->json('data.id');

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::LESSONS_URL . '/' . $lessonId)
            ->assertJson(['data' => ['content' => [$data]]])
            ->assertStatus(200);

        /** Edit */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/' . $entityId, $data)
            ->assertJson(['data' => $data])
            ->assertStatus(200);

        /** Delete */
        $deleteData = [
            'lesson_id' => $data['lesson_id'],
            'type' => $data['type'],
        ];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId, $deleteData)
            ->assertStatus(204);
    }


}
