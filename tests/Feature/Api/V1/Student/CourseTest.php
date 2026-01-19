<?php

namespace Tests\Feature\Api\V1\Student;

use App\Helpers\TranslationHelper;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Purchase;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class CourseTest extends TestCase
{
    const URL = '/api/v1/student/courses';

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpStudentUser();

        Course::truncate();
    }
    public function test_student_courses()
    {
        for ($i = 0; $i < 5; $i++) {
            $lesson = Lesson::factory()->create();
            $quiz = Quiz::factory()->create();
            $module = Module::factory()->create();
            $course = Course::factory()->create(['url' => 'test-url-' . $i]);
            Purchase::factory()->create([
                'user_id' => $this->student->id,
                'purchasable_id' => $course->id,
            ]);

            $module->quizzes()->sync($quiz->id);
            $module->lessons()->sync($lesson->id);
            $course->modules()->sync($module->id);
        }

        /** My courses */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL)
            ->assertJsonCount(5, 'data')
            ->assertStatus(200);

        /** Learning */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json',
            'Accept-Language' => 'ua'
        ])->getJson(self::URL . '/learning/' . $course['url'])
            ->assertJson(['data' => [
                ...collect($course)->except(['updated_at', 'created_at'])->toArray(),
                ...TranslationHelper::getTranslation($course,'ua')
            ]])
            ->assertJsonCount(2, 'data.modules.0.content')
            ->assertStatus(200);
    }
}
