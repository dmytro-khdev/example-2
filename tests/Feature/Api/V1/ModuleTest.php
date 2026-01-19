<?php

namespace Tests\Feature\Api\V1;

use App\Helpers\TranslationHelper;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class ModuleTest extends TestCase
{
    const URL = '/api/v1/modules';
    private array $requestData;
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

        Module::truncate();
    }

    public function test_modules()
    {
        for ($i = 0; $i < 5; $i++) {
            $module = Module::factory()->create();
            $course = Course::factory()->create();
            $module->courses()->sync([$course->id]);
        }

        /** List All */
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL)
            ->assertJsonCount(5, 'data')
            ->assertStatus(200);

        $entity = $response->json('data.4');

        /** List By CourseId */
        $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL . '?course_id=' . $course->id)
            ->assertJsonCount(1, 'data')
            ->assertStatus(200);

        /** Show */
        $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua'
        ])->getJson(self::URL . '/' . $entity['id'])
            ->assertJson(['data' => [
                ...collect($module)->toArray(),
                ...TranslationHelper::getTranslation($module,'ua')
            ]])
            ->assertStatus(200);
    }
}
