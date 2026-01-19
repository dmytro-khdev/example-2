<?php

namespace Tests\Feature\Api\V1\Student;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use Throwable;

class SettingTest extends TestCase
{
    const URL = '/api/v1/student/setting';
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
        $this->setUpMediaFile();
        $this->setUpMockData();
    }

    private function setUpMockData(): void
    {
        $this->requestData = [
            'name' => 'Student Updated',
            'email' => 'student_updated@student.com',
            'password' => 'demo1234',
            'password_confirm' => 'demo1234',
            'avatar' => $this->mediaFile,
        ];

        $this->responseData = [
            'name' => 'Student Updated',
            'email' => 'student_updated@student.com',
            'avatar' => ['collection_name' => 'avatar']
        ];
    }

    public function test_student_setting()
    {
        /** Edit */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json'
        ])->putJson(self::URL . '/', $this->requestData)
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);

        /** Get */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json'
        ])->getJson(self::URL . '/')
            ->assertJson(['data' => $this->responseData])
            ->assertStatus(200);
    }
}
