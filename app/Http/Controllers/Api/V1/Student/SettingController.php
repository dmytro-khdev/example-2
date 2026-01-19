<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Student\Setting\UpdateSettingRequest;
use App\Http\Resources\Student\Setting\SettingResource;
use App\Services\Api\V1\Student\SettingService;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settingService)
    {
    }

    /**
     * @OA\Get(
     *      path="/student/settings",
     *      operationId="studentShowSettings",
     *      tags={"Student Settings"},
     *      summary="Show settings",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(): SettingResource
    {
        return new SettingResource($this->settingService->get());
    }

    /**
     * @OA\Post(
     *      path="/student/settings",
     *      operationId="studentStoreSetting",
     *      tags={"Student Settings"},
     *      summary="Store new setting",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/UpdateSettingRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(UpdateSettingRequest $request): SettingResource
    {
        return new SettingResource($this->settingService->update($request->validated()));
    }
}
