<?php

namespace Tests\Feature\Api\V1\Student;

use App\Helpers\TranslationHelper;
use App\Models\Content\ContentText;
use App\Models\Content\ContentVideo;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Purchase;
use App\Models\User;
use App\Services\Api\V1\Admin\ContentService;
use App\Services\Api\V1\Admin\LessonService;
use App\Services\Api\V1\Admin\PurchaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Telescope\Telescope;
use Tests\TestCase;
use Throwable;

class LessonTest extends TestCase
{
    const URL = '/api/v1/student/lessons';

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpStudentUser();
        $this->setUpMediaFile();

        Lesson::truncate();

        Telescope::startRecording();
    }

    public function test_student_lessons()
    {
        for ($i = 0; $i < 5; $i++) {
            $lesson = Lesson::factory()->create();
            $module = Module::first() ?? Module::factory()->create();
            $course = Course::first() ?? Course::factory()->create();
            $course->modules()->sync($module->id);
            $lesson->modules()->sync([$module->id]);

            Purchase::factory()->create([
                'user_id' => $this->student->id,
                'purchasable_id' => $course->id,
            ]);

            $contentText = ContentText::factory()->create();
            $contentText->lessons()->sync([$lesson->id]);

            $contentVideo = ContentVideo::factory()->create();
            $contentVideo->lessons()->sync([$lesson->id]);
        }

        /** Show */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL . '/' . $lesson->id)
            ->assertJson(['data' => [
                ...collect($lesson)->toArray(),
                ...TranslationHelper::getTranslation($lesson,'ua')
            ]])
            ->assertStatus(200);

        /** Finish lesson */
        $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->studentBearerToken,
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL . '/' . $lesson->id . '/finish')
            ->assertStatus(200);
    }
}
