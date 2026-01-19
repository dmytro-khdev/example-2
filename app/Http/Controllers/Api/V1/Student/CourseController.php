<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Http\Resources\Course\CourseCollection;
use App\Http\Resources\Course\CourseLearningResource;
use App\Services\Api\V1\Student\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService
    )
    {
    }

    /**
     * @OA\Get(
     *      path="/student/courses",
     *      operationId="studentShowCourses",
     *      tags={"Student Courses"},
     *      summary="Show my courses",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): CourseCollection
    {
        return new CourseCollection($this->courseService->getAllByAuthUser($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/student/courses/learning/{id}",
     *      operationId="clientLearnCourse",
     *      tags={"Student Course learning"},
     *      summary="Learn course",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="url", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function learning(string $url): CourseLearningResource
    {
        return new CourseLearningResource($this->courseService->learning($url));
    }
}
