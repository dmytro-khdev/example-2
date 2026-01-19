<?php

namespace Tests\Feature;

use App\Helpers\TranslationHelper;
use App\Models\Category;
use App\Models\Course;
use App\Repositories\CategoryRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Throwable;

class CategoryTest extends TestCase
{
    const URL = '/api/v1/categories';
    private mixed $responseData;
    private mixed $repository;

    use RefreshDatabase;

    public function test_categories()
    {
        for ($i = 0; $i < 5; $i++) {
            $category = Category::factory()->create(['url' => 'category-course-url-' . $i]);

            $course = Course::factory()->create(['url' => 'url-courses-' . $i]);

            $course->categories()->sync($category->id);
        }

        /** List */
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua',
        ])->getJson(self::URL)
            ->assertJsonCount(5, 'data')
            ->assertStatus(200);

        $entity = $response->json('data.4');

        /** Show */
        $this->withHeaders([
            'Accept' => 'application/json',
            'Accept-Language' => 'ua'
        ])->getJson(self::URL . '/' . $entity['url'])
            ->assertJson(['data' => [
                ...collect($category)->except(['parent_id', 'updated_at', 'created_at'])->toArray(),
                ...TranslationHelper::getTranslation($category,'ua')
            ]])
            ->assertStatus(200);
    }

    /**
     * @throws Throwable
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = app(CategoryRepository::class);

        $this->setUpAdminUser();
        $this->setUpMediaFile();

        Category::truncate();
    }
 }
