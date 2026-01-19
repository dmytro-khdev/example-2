<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Admin\Purchase\PurchaseRequest;
use App\Http\Resources\Admin\Purchase\PurchaseCollection;
use App\Http\Resources\Admin\Purchase\PurchaseResource;
use App\Services\Api\V1\Admin\PurchaseService;
use Illuminate\Http\Response;

class PurchaseController extends Controller
{
    public function __construct(private readonly PurchaseService $purchaseService)
    {
    }

    /**
     * @OA\Get(
     *      path="/admin/purchases",
     *      operationId="adminShowPurchases",
     *      tags={"Admin Purchases"},
     *      summary="Show purchases",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="sort", in="query", required=false),
     *      @OA\Parameter(name="limit", in="query", required=false),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function index(): PurchaseCollection
    {
        return new PurchaseCollection($this->purchaseService->getAll());
    }

    /**
     * @OA\Get(
     *      path="/admin/purchases/{id}",
     *      operationId="adminShowPurchase",
     *      tags={"Admin Purchases"},
     *      summary="Show purchase",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function show(int $id): PurchaseResource
    {
        return new PurchaseResource($this->purchaseService->show($id));
    }

    /**
     * @OA\Post(
     *      path="/admin/purchases",
     *      operationId="adminStorePurchase",
     *      tags={"Admin Purchases"},
     *      summary="Store new purchase",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/PurchaseRequest")
     *      ),
     *      @OA\Response(response=201, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function store(PurchaseRequest $request): PurchaseResource
    {
        return new PurchaseResource($this->purchaseService->store($request->validated()));
    }

    /**
     * @OA\Put(
     *      path="/admin/purchases/{id}",
     *      operationId="adminUpdatePurchase",
     *      tags={"Admin Purchases"},
     *      summary="Update purchase",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\RequestBody(required=true,
     *          @OA\JsonContent(ref="#/components/schemas/PurchaseRequest")
     *      ),
     *      @OA\Response(response=200, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function update(PurchaseRequest $request, int $id): PurchaseResource
    {
        return new PurchaseResource($this->purchaseService->update($request->validated(), $id));
    }

    /**
     * @OA\Delete(
     *      path="/admin/purchases/{id}",
     *      operationId="adminDeletePurchase",
     *      tags={"Admin Purchases"},
     *      summary="Delete existing purchase",
     *      security={{"bearerAuth":{}}},
     *      @OA\Parameter(name="id", in="path", required=true),
     *      @OA\Response(response=204, description="Successful operation", @OA\JsonContent()),
     * )
     */
    public function destroy(int $id): Response
    {
        $this->purchaseService->destroy($id);

        return response()->noContent();
    }
}
