<?php

namespace Tests\Feature;

use App\Models\Question\QuestionEntryText;
use App\Models\QuizAnswer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class QuizAnswerTest extends TestCase
{
    const URL = '/api/v1/admin/quiz-answers';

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

        QuizAnswer::truncate();
    }

    private function setUpMockData(): void
    {
        $this->requestData = [
            'answerable_id' => 1,
            'answerable_type' => QuestionEntryText::class,
            'answer' => 'Answer',
            'is_correct' => true,
            'is_checked' => true,
        ];

        $this->responseData = $this->requestData;
    }

    public function test_admin_quizAnswer()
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
        $entity = QuizAnswer::factory()->create();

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
