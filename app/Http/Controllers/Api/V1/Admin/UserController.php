<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\User\StoreUserRequest;
use App\Http\Requests\V1\Admin\User\UpdateUserRequest;
use App\Http\Resources\Admin\User\UserCollection;
use App\Http\Resources\Admin\User\UserResource;
use App\Services\Api\V1\Admin\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UserController extends Controller
{
    public function __construct(private readonly UserService $userService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/users",
     *      operationId="adminShowUsers",
     *      tags={"Admin Users"},
     *      summary="Show users",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="sort_direction", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): UserCollection
    {
        return new UserCollection($this->userService->getAll($request->all()));
    }

    /**
     * @OA\Get(
     *      path="/admin/users/{id}",
     *      operationId="adminShowUser",
     *      tags={"Admin Users"},
     *      summary="Show user",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): UserResource
    {
        return new UserResource($this->userService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/users",
     *      operationId="adminStoreUser",
     *      tags={"Admin Users"},
     *      summary="Store new user",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/UpdateUserRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(StoreUserRequest $request): UserResource
    {
        return new UserResource($this->userService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/users/{id}",
     *      operationId="adminUpdateUser",
     *      tags={"Admin Users"},
     *      summary="Update user",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/UpdateUserRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(UpdateUserRequest $request, int $id): UserResource
    {
        return new UserResource($this->userService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/users/{id}",
     *      operationId="adminDeleteUser",
     *      tags={"Admin Users"},
     *      summary="Delete existing user",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->userService->destroy($id);

        return response()->noContent();
    }
}
