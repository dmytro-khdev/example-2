<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Course\CourseRequest;
use App\Http\Resources\Admin\Course\CourseCollection;
use App\Http\Resources\Admin\Course\CourseResource;
use App\Services\Api\V1\Admin\CourseService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CourseController extends Controller
{
    public function __construct(private readonly CourseService $courseService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/courses",
     *      operationId="adminShowCourses",
     *      tags={"Admin Courses"},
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
     *      path="/admin/courses/{id}",
     *      operationId="adminShowCourse",
     *      tags={"Admin Courses"},
     *      summary="Show course",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): CourseResource
    {
        return new CourseResource($this->courseService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/courses",
     *      operationId="adminStoreCourse",
     *      tags={"Admin Courses"},
     *      summary="Store new course",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/CourseRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(CourseRequest $request): CourseResource
    {
        return new CourseResource($this->courseService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/courses/{id}",
     *      operationId="adminUpdateCourse",
     *      tags={"Admin Courses"},
     *      summary="Update course",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/CourseRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(CourseRequest $request, int $id): CourseResource
    {
        return new CourseResource($this->courseService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/courses/{id}",
     *      operationId="adminDeleteCourse",
     *      tags={"Admin Courses"},
     *      summary="Delete existing course",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->courseService->destroy($id);

        return response()->noContent();
    }
}
