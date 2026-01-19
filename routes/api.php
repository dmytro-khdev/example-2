<?php

use App\Http\Controllers\Api\V1\Admin\BlogCategoryController;
use App\Http\Controllers\Api\V1\Admin\BlogPostController;
use App\Http\Controllers\Api\V1\Admin\CategoryController;
use App\Http\Controllers\Api\V1\Admin\ContentController;
use App\Http\Controllers\Api\V1\Admin\CourseController;
use App\Http\Controllers\Api\V1\Admin\LessonController;
use App\Http\Controllers\Api\V1\Admin\ModuleController;
use App\Http\Controllers\Api\V1\Admin\PageController;
use App\Http\Controllers\Api\V1\Admin\PermissionController;
use App\Http\Controllers\Api\V1\Admin\PurchaseController;
use App\Http\Controllers\Api\V1\Admin\QuestionController;
use App\Http\Controllers\Api\V1\Admin\QuizAnswerController;
use App\Http\Controllers\Api\V1\Admin\QuizController;
use App\Http\Controllers\Api\V1\Admin\RoleController;
use App\Http\Controllers\Api\V1\Admin\SettingController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\TokenController;
use App\Http\Controllers\Api\V1\UploadMediaController;
use App\Http\Controllers\Api\V1\VideoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('v1')->group(function () {
    Route::post('tokens', [TokenController::class, 'store']);

    Route::prefix('categories')->group(function () {
        Route::get('', [\App\Http\Controllers\Api\V1\CategoryController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\V1\CategoryController::class, 'show']);
    });

    Route::prefix('courses')->group(function () {
        Route::get('', [\App\Http\Controllers\Api\V1\CourseController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\V1\CourseController::class, 'show']);
    });

    Route::prefix('modules')->group(function () {
        Route::get('', [\App\Http\Controllers\Api\V1\ModuleController::class, 'index']);
        Route::get('/{id}', [\App\Http\Controllers\Api\V1\ModuleController::class, 'show']);
    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('add-peer', [VideoController::class, 'addPeer']);
        Route::post('offer', [VideoController::class, 'offer']);
        Route::post('answer', [VideoController::class, 'answer']);

        Route::delete('tokens', [TokenController::class, 'destroy']);
        Route::get('iam', [TokenController::class, 'iam']);
        Route::post('login-as', [TokenController::class, 'loginAs'])->middleware('abilities:login-as');
        Route::post('logout-as', [TokenController::class, 'logoutAs']);

        Route::post('upload-media', [UploadMediaController::class, 'upload'])->middleware('abilities:upload-media');
        Route::delete('destroy-media/{id}', [UploadMediaController::class, 'destroy'])->middleware('abilities:destroy-media');

        Route::prefix('student')->group(function () {
            Route::prefix('setting')->group(function () {
                Route::get('/', [\App\Http\Controllers\Api\V1\Student\SettingController::class, 'index'])->middleware('abilities:student.setting.show');
                Route::put('/', [\App\Http\Controllers\Api\V1\Student\SettingController::class, 'update'])->middleware('abilities:student.setting.update');
            });

            Route::prefix('courses')->group(function () {
                Route::get('/', [\App\Http\Controllers\Api\V1\Student\CourseController::class, 'index'])->middleware('abilities:student.course.list');
                Route::get('/learning/{id}', [\App\Http\Controllers\Api\V1\Student\CourseController::class, 'learning'])->middleware('abilities:student.course.learning.show');
            });

            Route::prefix('lessons')->group(function () {
                Route::get('/{id}', [\App\Http\Controllers\Api\V1\Student\LessonController::class, 'show'])->middleware('abilities:student.lessons.show');
                Route::get('/{id}/finish', [\App\Http\Controllers\Api\V1\Student\LessonController::class, 'finishLesson'])->middleware('abilities:student.lessons.finish');
            });

            Route::prefix('quizzes')->group(function () {
                Route::get('/{id}', [\App\Http\Controllers\Api\V1\Student\QuizController::class, 'show'])->middleware('abilities:student.quiz.show');
            });

            Route::prefix('quiz-answers')->group(function () {
                Route::post('', [\App\Http\Controllers\Api\V1\Student\QuizAnswerController::class, 'store'])->middleware('abilities:student.quiz-answers.create');
            });

            Route::prefix('purchases')->group(function () {
                Route::get('', [\App\Http\Controllers\Api\V1\Student\PurchaseController::class, 'index'])->middleware('abilities:student.purchases.list');
                Route::get('/{id}', [\App\Http\Controllers\Api\V1\Student\PurchaseController::class, 'show'])->middleware('abilities:student.purchases.show');
                Route::post('', [\App\Http\Controllers\Api\V1\Student\PurchaseController::class, 'store'])->middleware('abilities:student.purchases.create');
            });
        });

        Route::prefix('admin')->group(function () {
            Route::prefix('roles')->group(function () {
                Route::get('', [RoleController::class, 'index'])->middleware('abilities:admin.roles.list');
                Route::get('/{id}', [RoleController::class, 'show'])->middleware('abilities:admin.roles.show');
                Route::post('', [RoleController::class, 'store'])->middleware('abilities:admin.roles.create');
                Route::put('/{id}', [RoleController::class, 'update'])->middleware('abilities:admin.roles.update');
                Route::delete('/{id}', [RoleController::class, 'destroy'])->middleware('abilities:admin.roles.delete');
            });

            Route::prefix('users')->group(function () {
                Route::get('', [UserController::class, 'index'])->middleware('abilities:admin.users.list');
                Route::get('/{id}', [UserController::class, 'show'])->middleware('abilities:admin.users.show');
                Route::post('', [UserController::class, 'store'])->middleware('abilities:admin.users.create');
                Route::put('/{id}', [UserController::class, 'update'])->middleware('abilities:admin.users.update');
                Route::delete('/{id}', [UserController::class, 'destroy'])->middleware('abilities:admin.users.delete');
            });

            Route::prefix('permissions')->group(function () {
                Route::get('', [PermissionController::class, 'index'])->middleware('abilities:admin.permissions.list');
                Route::get('/{id}', [PermissionController::class, 'show'])->middleware('abilities:admin.permissions.show');
                Route::post('', [PermissionController::class, 'store'])->middleware('abilities:admin.permissions.create');
                Route::put('/{id}', [PermissionController::class, 'update'])->middleware('abilities:admin.permissions.update');
                Route::delete('/{id}', [PermissionController::class, 'destroy'])->middleware('abilities:admin.permissions.delete');
            });

            Route::prefix('categories')->group(function () {
                Route::get('', [CategoryController::class, 'index'])->middleware('abilities:admin.categories.list');
                Route::get('/{id}', [CategoryController::class, 'show'])->middleware('abilities:admin.categories.show');
                Route::post('', [CategoryController::class, 'store'])->middleware('abilities:admin.categories.create');
                Route::put('/{id}', [CategoryController::class, 'update'])->middleware('abilities:admin.categories.update');
                Route::delete('/{id}', [CategoryController::class, 'destroy'])->middleware('abilities:admin.categories.delete');
            });

            Route::prefix('courses')->group(function () {
                Route::get('', [CourseController::class, 'index'])->middleware('abilities:admin.courses.list');
                Route::get('/{id}', [CourseController::class, 'show'])->middleware('abilities:admin.courses.show');
                Route::post('', [CourseController::class, 'store'])->middleware('abilities:admin.courses.create');
                Route::put('/{id}', [CourseController::class, 'update'])->middleware('abilities:admin.courses.update');
                Route::delete('/{id}', [CourseController::class, 'destroy'])->middleware('abilities:admin.courses.delete');
            });

            Route::prefix('modules')->group(function () {
                Route::get('', [ModuleController::class, 'index'])->middleware('abilities:admin.modules.list');
                Route::get('/{id}', [ModuleController::class, 'show'])->middleware('abilities:admin.modules.show');
                Route::post('', [ModuleController::class, 'store'])->middleware('abilities:admin.modules.create');
                Route::put('/{id}', [ModuleController::class, 'update'])->middleware('abilities:admin.modules.update');
                Route::delete('/{id}', [ModuleController::class, 'destroy'])->middleware('abilities:admin.modules.delete');
            });

            Route::prefix('lessons')->group(function () {
                Route::get('', [LessonController::class, 'index'])->middleware('abilities:admin.lessons.list');
                Route::get('/{id}', [LessonController::class, 'show'])->middleware('abilities:admin.lessons.show');
                Route::post('', [LessonController::class, 'store'])->middleware('abilities:admin.lessons.create');
                Route::put('/{id}', [LessonController::class, 'update'])->middleware('abilities:admin.lessons.update');
                Route::delete('/{id}', [LessonController::class, 'destroy'])->middleware('abilities:admin.lessons.delete');
            });

            Route::prefix('contents')->group(function () {
                Route::post('', [ContentController::class, 'store'])->middleware('abilities:admin.contents.create');
                Route::put('/{id}', [ContentController::class, 'update'])->middleware('abilities:admin.contents.update');
                Route::delete('/{id}', [ContentController::class, 'destroy'])->middleware('abilities:admin.contents.delete');
            });

            Route::prefix('quizzes')->group(function () {
                Route::get('', [QuizController::class, 'index'])->middleware('abilities:admin.quizzes.list');
                Route::get('/{id}', [QuizController::class, 'show'])->middleware('abilities:admin.quizzes.show');
                Route::post('', [QuizController::class, 'store'])->middleware('abilities:admin.quizzes.create');
                Route::put('/{id}', [QuizController::class, 'update'])->middleware('abilities:admin.quizzes.update');
                Route::delete('/{id}', [QuizController::class, 'destroy'])->middleware('abilities:admin.quizzes.delete');
            });

            Route::prefix('questions')->group(function () {
                Route::post('', [QuestionController::class, 'store'])->middleware('abilities:admin.questions.create');
                Route::put('/{id}', [QuestionController::class, 'update'])->middleware('abilities:admin.questions.update');
                Route::delete('/{id}', [QuestionController::class, 'destroy'])->middleware('abilities:admin.questions.delete');
            });

            Route::prefix('blog-categories')->group(function () {
                Route::get('', [BlogCategoryController::class, 'index'])->middleware('abilities:admin.blog-categories.list');
                Route::get('/{id}', [BlogCategoryController::class, 'show'])->middleware('abilities:admin.blog-categories.show');
                Route::post('', [BlogCategoryController::class, 'store'])->middleware('abilities:admin.blog-categories.create');
                Route::put('/{id}', [BlogCategoryController::class, 'update'])->middleware('abilities:admin.blog-categories.update');
                Route::delete('/{id}', [BlogCategoryController::class, 'destroy'])->middleware('abilities:admin.blog-categories.delete');
            });

            Route::prefix('blog-posts')->group(function () {
                Route::get('', [BlogPostController::class, 'index'])->middleware('abilities:admin.blog-posts.list');
                Route::get('/{id}', [BlogPostController::class, 'show'])->middleware('abilities:admin.blog-posts.show');
                Route::post('', [BlogPostController::class, 'store'])->middleware('abilities:admin.blog-posts.create');
                Route::put('/{id}', [BlogPostController::class, 'update'])->middleware('abilities:admin.blog-posts.update');
                Route::delete('/{id}', [BlogPostController::class, 'destroy'])->middleware('abilities:admin.blog-posts.delete');
            });

            Route::prefix('pages')->group(function () {
                Route::get('', [PageController::class, 'index'])->middleware('abilities:admin.pages.list');
                Route::get('/{id}', [PageController::class, 'show'])->middleware('abilities:admin.pages.show');
                Route::post('', [PageController::class, 'store'])->middleware('abilities:admin.pages.create');
                Route::put('/{id}', [PageController::class, 'update'])->middleware('abilities:admin.pages.update');
                Route::delete('/{id}', [PageController::class, 'destroy'])->middleware('abilities:admin.pages.delete');
            });

            Route::prefix('settings')->group(function () {
                Route::get('', [SettingController::class, 'index'])->middleware('abilities:admin.settings.list');
                Route::post('', [SettingController::class, 'store'])->middleware('abilities:admin.settings.create');
            });

            Route::prefix('purchases')->group(function () {
                Route::get('', [PurchaseController::class, 'index'])->middleware('abilities:admin.purchases.list');
                Route::get('/{id}', [PurchaseController::class, 'show'])->middleware('abilities:admin.purchases.show');
                Route::post('', [PurchaseController::class, 'store'])->middleware('abilities:admin.purchases.create');
                Route::put('/{id}', [PurchaseController::class, 'update'])->middleware('abilities:admin.purchases.update');
                Route::delete('/{id}', [PurchaseController::class, 'destroy'])->middleware('abilities:admin.purchases.delete');
            });

            Route::prefix('quiz-answers')->group(function () {
                Route::get('', [QuizAnswerController::class, 'index'])->middleware('abilities:admin.quiz-answers.list');
                Route::get('/{id}', [QuizAnswerController::class, 'show'])->middleware('abilities:admin.quiz-answers.show');
                Route::post('', [QuizAnswerController::class, 'store'])->middleware('abilities:admin.quiz-answers.create');
                Route::put('/{id}', [QuizAnswerController::class, 'update'])->middleware('abilities:admin.quiz-answers.update');
                Route::delete('/{id}', [QuizAnswerController::class, 'destroy'])->middleware('abilities:admin.quiz-answers.delete');
            });
        });
    });

});
