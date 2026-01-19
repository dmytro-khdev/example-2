<?php

namespace Tests\Feature\Api\V1;

use App\Helpers\TranslationHelper;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class CourseTest extends TestCase
{
    const URL = '/api/v1/courses';
    private array $requestData;
    private mixed $responseData;
    private mixed $repository;

    use RefreshDatabase;

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->setUpAdminUser();
        $this->setUpMediaFile();

        Category::truncate();
    }

    public function test_courses()
    {
        for ($i = 0; $i < 5; $i++) {
            $course = Course::factory()->create(['url' => 'test-url-' . $i]);
            $lesson = Lesson::factory()->create();
            $quiz = Quiz::factory()->create();
            $module = Module::factory()->create();
            $category = Category::factory()->create();

            $module->quizzes()->sync($quiz->id);
            $module->lessons()->sync($lesson->id);
            $course->modules()->sync($module->id);
            $course->categories()->sync($category->id);
        }

        /** List All */
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL)
            ->assertJsonCount(5, 'data')
            ->assertStatus(200);

        $entity = $response->json('data.4');

        /** List By CategoryId */
        $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL . '?category_id=' . $category->id)
            ->assertJsonCount(1, 'data')
            ->assertStatus(200);

        /** Show */
        $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua'
        ])->getJson(self::URL . '/' . $entity['url'])
            ->assertJson(['data' => [
                ...collect($course)->except(['updated_at', 'created_at'])->toArray(),
                ...TranslationHelper::getTranslation($course,'ua')
            ]])
            ->assertStatus(200);
    }
}
