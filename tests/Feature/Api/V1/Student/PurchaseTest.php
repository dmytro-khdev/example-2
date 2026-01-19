<?php

namespace Tests\Feature\Api\V1\Student;

use App\Models\Course;
use App\Models\Purchase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class PurchaseTest extends TestCase
{
    const URL = '/api/v1/student/purchases';

    private array $requestData;
    private mixed $responseData;

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpStudentUser();
        $this->setUpMockData();

        Purchase::truncate();
    }

    private function setUpMockData(): void
    {
        $this->requestData = [
            'entity_id' => Course::factory()->create()->id,
            'type' => 'course',
            'payment_method' => 'privat24',
            'cost' => 100,
        ];

        $this->responseData = $this->requestData;
    }

    public function test_student_purchase()
    {
        /** Create */
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json'
        ])->postJson(self::URL, $this->requestData);

        $entityId = $response->json('data.id');

        $response->assertJson(['data' => $this->responseData])
            ->assertStatus(201);

        /** List */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL)
            ->assertJson(['data' => [$this->responseData]])
            ->assertStatus(200);

        /** Show */
        $this->withHeaders ([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL . '/' . $entityId)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);
    }
}
