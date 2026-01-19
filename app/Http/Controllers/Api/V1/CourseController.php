<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Course\CourseCollection;
use App\Http\Resources\Course\CourseResource;
use App\Services\Api\V1\CourseService;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function __construct(private readonly CourseService $courseService)
    {
    }

    /**
     * @OA\Get(
     *      path="/courses",
     *      operationId="clientShowCourses",
     *      tags={"Courses"},
     *      summary="Show courses",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): CourseCollection
    {
        return new CourseCollection($this->courseService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/courses/{id}",
     *      operationId="clientShowCourse",
     *      tags={"Courses"},
     *      summary="Show course",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(string $url): CourseResource
    {
        return new CourseResource($this->courseService->show($url));
    }
}
