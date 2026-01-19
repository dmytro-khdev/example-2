<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Setting\SettingRequest;
use App\Http\Resources\Admin\Setting\SettingCollection;
use App\Services\Api\V1\Admin\SettingService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(private readonly SettingService $settingService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/settings",
     *      operationId="adminShowSettings",
     *      tags={"Admin Settings"},
     *      summary="Show settings",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(Request $request): SettingCollection
    {
        return new SettingCollection($this->settingService->getAll($request->all()));
    }

    /**
     * @OA\Post(
     *      path="/admin/settings",
     *      operationId="adminStoreSetting",
     *      tags={"Admin Settings"},
     *      summary="Store new setting",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/SettingRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(SettingRequest $request): SettingCollection
    {
        return new SettingCollection($this->settingService->store($request->validated()));
    }
}
