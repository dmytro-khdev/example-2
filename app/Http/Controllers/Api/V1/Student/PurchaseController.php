<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Student\Purchase\PurchaseRequest;
use App\Http\Resources\Student\Purchase\PurchaseCollection;
use App\Http\Resources\Student\Purchase\PurchaseResource;
use App\Services\Api\V1\Student\PurchaseService;
use Illuminate\Http\Response;

class PurchaseController extends Controller
{
    public function __construct(private readonly PurchaseService $purchaseService)
    {
    }

    /**
     * @OA\Get(
     *      path="/student/purchases",
     *      operationId="studentShowPurchases",
     *      tags={"Student Purchases"},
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
     *      path="/student/purchases/{id}",
     *      operationId="studentShowPurchase",
     *      tags={"Student Purchases"},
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
     *      path="/student/purchases",
     *      operationId="studentStorePurchase",
     *      tags={"Student Purchases"},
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
}
