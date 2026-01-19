<?php

namespace Tests\Feature\Api\V1\Student;

use App\Models\Question\QuestionCorrectChoice;
use App\Models\Question\QuestionEntryText;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Telescope\Telescope;
use Tests\TestCase;
use Throwable;

class QuizAnswerTest extends TestCase
{
    const URL = '/api/v1/student/quiz-answers';
    private array $requestData;

    use RefreshDatabase;

    public function test_student_quizAnswer()
    {
        /** Create */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json'
        ])
            ->postJson(self::URL, $this->requestData)
            ->assertStatus(201);

        $this->assertCount(3, QuizAnswer::all());
    }

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpStudentUser();
        $this->setUpMockData();

        Telescope::startRecording();
    }

    private function setUpMockData(): void
    {
        $quiz = Quiz::factory()->create();
        $questionCorrectChoice1 = QuestionCorrectChoice::factory()->create();
        $questionCorrectChoice2 = QuestionCorrectChoice::factory()->create();
        $questionEntryText = QuestionEntryText::factory()->create();

        $this->requestData = [
            'answers' => [
                "correctChoice" => [
                    $questionCorrectChoice1->id => $questionCorrectChoice1->variants->where('is_correct', true)
                        ->first()?->id,
                    $questionCorrectChoice2->id => $questionCorrectChoice2->variants->where('is_correct', true)
                        ->first()?->id,
                ],
                "entryText" => [$questionEntryText->id => "asdfasd"]
            ],
            'quiz_id' => $quiz->id,
        ];
    }
}
