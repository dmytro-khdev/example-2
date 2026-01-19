<?php

namespace Tests\Feature\Api\V1\Student;

use App\Models\Course;
use App\Models\Module;
use App\Models\Purchase;
use App\Models\Question\QuestionCorrectChoice;
use App\Models\Question\QuestionEntryText;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Telescope\Telescope;
use Tests\TestCase;
use Throwable;

class QuizTest extends TestCase
{
    const URL = '/api/v1/student/quizzes';
    private array $requestData;
    private mixed $responseData;
    private array $requestDataPurchase;

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpStudentUser();

        Quiz::truncate();

        Telescope::startRecording();
    }

    public function test_student_quizzes()
    {
        $course = Course::factory()->create();
        $module = Module::factory()->create();
        $course->modules()->sync($module->id);

        $quiz = Quiz::factory()->create();
        $quiz->modules()->sync($module->id);

        Purchase::factory()->create([
            'user_id' => $this->student->id,
            'purchasable_id' => $course->id,
        ]);

        $questionCorrectChoice = QuestionCorrectChoice::factory()->create();
        $questionCorrectChoice->quizzes()->sync($quiz->id);

        $questionEntryText = QuestionEntryText::factory()->create();
        $questionEntryText->quizzes()->sync($quiz->id);

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',

        ])->getJson(self::URL . '/' . $quiz->id)
            ->assertJson(['data' => [...$quiz->toArray()]])
            ->assertJsonCount(2, 'data.questions')
            ->assertStatus(200);
    }
}
