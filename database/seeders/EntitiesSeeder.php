<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Content\ContentMeeting;
use App\Models\Content\ContentText;
use App\Models\Content\ContentVideo;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Question\QuestionCorrectChoice;
use App\Models\Question\QuestionCorrectChoiceVariant;
use App\Models\Quiz;
use App\Models\Setting;
use Faker\Factory;
use Illuminate\Database\Seeder;

class EntitiesSeeder extends Seeder
{
    private const NUMBER_FAKES = 30;

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Factory::create();
        $fakerUA = Factory::create('uk_UA');

        // Categories
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            Category::factory()->create(['url' => 'url-category-' .$i]);
        }

        $categories = Category::all()->pluck('id');

        // Courses
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $course = Course::factory()->create(['url' => 'url-courses-' .$i]);
            $course->categories()->sync($categories->random(3));
        }
        $courses = Course::all()->pluck('id');

        // Modules
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $module = Module::factory()->create();
            $module->courses()->sync($courses->random(3));
        }

        $modules = Module::all()->pluck('id');

        // Lessons
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $lesson = Lesson::factory()->create();
            $lesson->modules()->sync($modules->random(3));
        }

        $lessons = Lesson::all()->pluck('id');

        // Content TEXT
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $contentText = ContentText::factory()->create();
            $contentText->lessons()->sync($lessons->random(5));
        }

        // Content VIDEO
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $contentVideo = ContentVideo::factory()->create();
            $contentVideo->lessons()->sync($lessons->random(5));
        }

        // Content MEETINGS
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $contentVideo = ContentMeeting::factory()->create();
            $contentVideo->lessons()->sync($lessons->random(5));
        }

        // Quizzes
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $quiz = Quiz::factory()->create();
            $quiz->modules()->sync($modules->random(3));
        }

        $quizzes = Quiz::all()->pluck('id');

        // Question correct choice
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            $questionCorrectChoice = QuestionCorrectChoice::factory()->create();
            $questionCorrectChoice->quizzes()->sync($quizzes->random(5));

            QuestionCorrectChoiceVariant::factory()
                ->create(['question_correct_choice_id' => $questionCorrectChoice->id]);
        }

        // Blog categories
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            BlogCategory::factory()->create(['url' => 'url-category-' .$i]);
        }

        $blogCategories = BlogCategory::all()->pluck('id');

        // Blog posts
        for ($i = 0; $i <= self::NUMBER_FAKES; $i++) {
            BlogPost::factory()->create([
                'blog_category_id' => $blogCategories->shift(),
                'url' => 'url-posts-' .$i
            ]);
        }

        // Settings array
        $setting = Setting::factory()->create([
            'key' => 'array',
            'value' => ['var'=>'common data']
        ]);

        $setting->translations()->create([
            'language' => 'ua',
            'value' => ['var'=>$fakerUA->realText(30)],
        ]);

        $setting->translations()->create([
            'language' => 'en',
            'value' => ['var'=>$faker->realText(30)],
        ]);

        // Settings string
        $setting = Setting::factory()->create([
            'key' => 'array',
            'value' => 'common data'
        ]);

        $setting->translations()->create([
            'language' => 'ua',
            'value' => $fakerUA->realText(30),
        ]);

        $setting->translations()->create([
            'language' => 'en',
            'value' => $faker->realText(30),
        ]);
    }
}
