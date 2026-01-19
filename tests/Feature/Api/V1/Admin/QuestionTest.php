<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\Question\Questionable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class QuestionTest extends TestCase
{
    const URL = '/api/v1/admin/questions';
    const LESSONS_URL = '/api/v1/admin/quizzes';

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();
    }

    public function test_admin_question_correct_choice()
    {
        Questionable::truncate();

        $quizId = Quiz::factory()->create()->id;

        $data = [
            'type' => 'correctChoice',
            'quiz_id' => $quizId,
            'sort' => 2,
            'check_needed' => true,
            'translations' => [
                'en' => [
                    'language' => 'en',
                    'name' => 'title',
                    'description' => 'text',
                ],
                'ua' => [
                    'language' => 'ua',
                    'name' => 'title',
                    'description' => 'text',
                ]
            ],
            'variants' => [
                [
                    'sort' => 4,
                    'is_correct' => true,
                    'translations' => [
                        'en' => [
                            'language' => 'en',
                            'name' => 'title',
                        ],
                        'ua' => [
                            'language' => 'ua',
                            'name' => 'title',
                        ]
                    ],
                ]
            ]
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
        ])->getJson(self::LESSONS_URL . '/' . $quizId)
            ->assertJson(['data' => ['questions' => [$data]]])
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
            'quiz_id' => $data['quiz_id'],
            'type' => $data['type'],
        ];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId, $deleteData)
            ->assertStatus(204);
    }

    public function test_admin_question_entry_text()
    {
        Questionable::truncate();

        $quizId = Quiz::factory()->create()->id;

        $data = [
            'type' => 'entryText',
            'quiz_id' => $quizId,
            'sort' => 2,
            'check_needed' => true,
            'translations' => [
                'en' => [
                    'language' => 'en',
                    'name' => 'title',
                    'description' => 'text',
                ],
                'ua' => [
                    'language' => 'ua',
                    'name' => 'title',
                    'description' => 'text',
                ]
            ]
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
        ])->getJson(self::LESSONS_URL . '/' . $quizId)
            ->assertJson(['data' => ['questions' => [$data]]])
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
            'quiz_id' => $data['quiz_id'],
            'type' => $data['type'],
        ];

        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminBearerToken,
            'Accept' => 'application/json'
        ])->deleteJson(self::URL . '/' . $entityId, $deleteData)
            ->assertStatus(204);
    }


}
