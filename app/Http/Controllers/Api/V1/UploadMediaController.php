<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\UploadMedia\StoreMediaRequest;
use App\Services\Api\V1\UploadMediaService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class UploadMediaController extends Controller
{
    public function __construct(private readonly UploadMediaService $uploadMediaService)
    {
    }

    /**
     * @OA\Post(
     *      path="/upload-media",
     *      operationId="uploadMedia",
     *      tags={"Media Files"},
     *      summary="Upload Media Files",
     *      description="Upload Media Files",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *           @OA\MediaType(
     *               mediaType="multipart/form-data",
     *               @OA\Schema( ref="#/components/schemas/StoreMediaRequest")
     *           )
     *       ),
     *      @OA\Response(
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent(type="object")
     *      )
     * )
     * @throws Exception
     */
    public function upload(StoreMediaRequest $mediaRequest): JsonResponse
    {
        return response()->json($this->uploadMediaService->uploadTempFile($mediaRequest), 201);
    }


    /**
     * @OA\Delete(
     *      path="/destroy-media/{id}",
     *      operationId="destroyMedia",
     *      tags={"Media Files"},
     *      summary="Delete existing media",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->uploadMediaService->destroy($id);

        return response()->noContent();
    }
}
