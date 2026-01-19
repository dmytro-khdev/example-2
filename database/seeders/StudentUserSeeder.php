<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentUserSeeder extends Seeder
{
    const CRUD_PERMISSIONS = ['list', 'show'];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (self::CRUD_PERMISSIONS as $PERMISSION) {

            Permission::factory()->create([
                'group' => 'Categories',
                'description' => 'Permissions for Categories category entity',
                'permission' => 'categories.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Courses',
                'description' => 'Permissions for Courses entity',
                'permission' => 'courses.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Modules',
                'description' => 'Permissions for Modules entity',
                'permission' => 'modules.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Lessons',
                'description' => 'Permissions for Lessons entity',
                'permission' => 'lessons.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Contents',
                'description' => 'Permissions for Contents entity',
                'permission' => 'contents.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Quizzes',
                'description' => 'Permissions for Quizzes entity',
                'permission' => 'quizzes.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Questions',
                'description' => 'Permissions for Questions entity',
                'permission' => 'questions.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Blog-categories',
                'description' => 'Permissions for Blog-categories entity',
                'permission' => 'blog-categories.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Blog-posts',
                'description' => 'Permissions for Blog-posts entity',
                'permission' => 'blog-posts.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Pages',
                'description' => 'Permissions for Pages entity',
                'permission' => 'pages.' . $PERMISSION,
            ]);
            Permission::factory()->create([
                'group' => 'Purchases',
                'description' => 'Permissions for Purchases entity',
                'permission' => 'purchases.' . $PERMISSION,
            ]);
        }

        Permission::factory()->create([
            'group' => 'Quiz answers',
            'description' => 'Permissions for Quiz answers entity',
            'permission' => 'student.quiz-answers.create',
        ]);
        Permission::factory()->create([
            'group' => 'My Courses',
            'description' => 'Permissions for My Courses',
            'permission' => 'student.course.list',
        ]);
        Permission::factory()->create([
            'group' => 'Course learning',
            'description' => 'Permissions for Course learning entity',
            'permission' => 'student.course.learning.show',
        ]);
        Permission::factory()->create([
            'group' => 'Lesson show',
            'description' => 'Permissions for Lesson show entity',
            'permission' => 'student.lessons.show',
        ]);
        Permission::factory()->create([
            'group' => 'Lesson finish',
            'description' => 'Permissions for Lesson finish lesson',
            'permission' => 'student.lessons.finish',
        ]);

        Permission::factory()->create([
            'group' => 'Quiz show',
            'description' => 'Permissions for Quiz show entity',
            'permission' => 'student.quiz.show',
        ]);

        Permission::factory()->create([
            'group' => 'Setting show',
            'description' => 'Permissions for Setting show',
            'permission' => 'student.setting.show',
        ]);
        Permission::factory()->create([
            'group' => 'Setting update',
            'description' => 'Permissions for Setting update entity',
            'permission' => 'student.setting.update',
        ]);

        Permission::factory()->create([
            'group' => 'Purchases',
            'description' => 'Permissions for Purchases entity',
            'permission' => 'student.purchases.list',
        ]);
        Permission::factory()->create([
            'group' => 'Purchases',
            'description' => 'Permissions for Purchases entity',
            'permission' => 'student.purchases.show',
        ]);
        Permission::factory()->create([
            'group' => 'Purchases',
            'description' => 'Permissions for Purchases entity',
            'permission' => 'student.purchases.create',
        ]);

        $role = Role::factory()->create([
            'name' => 'Student',
        ]);

        $role->permissions()->sync(Permission::all());

        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $users[] = $user = User::factory()->create([
                'name' => 'Student' . $i,
                'email' => 'student' . $i .'@student.com',
                'email_verified_at' => Carbon::now(),
                'password' => Hash::make('demo1234'),
            ]);

            $user->roles()->sync([$role->id]);
        }

        $courses = Course::limit(10)->get();

        foreach ($courses as $course) {
            foreach ($users as $user) {
                $course->purchases()->create([
                    'cost' => 100,
                    'payment_method' => 'seed',
                    'user_id' => $user->id
                ]);
            }
        }
    }
}
