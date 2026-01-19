<?php

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\ValidationException;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Token\DestroyTokenRequest;
use App\Http\Requests\V1\Token\LoginAsRequest;
use App\Http\Requests\V1\Token\StoreTokenRequest;
use App\Services\Api\V1\TokenService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class TokenController extends Controller
{
    public function __construct(private readonly TokenService $tokenService)
    {
    }

    /**
     * @OA\Post(
     *      path="/tokens",
     *      operationId="storeToken",
     *      tags={"Tokens"},
     *      summary="Store new token",
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/StoreTokenRequest")
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Successful operation",
     *          @OA\JsonContent(type="object")
     *      )
     * )
     * @throws ValidationException
     */
    public function store(StoreTokenRequest $request): JsonResponse
    {
        $token = $this->tokenService->create(
            $request->email, $request->password, $request->device_name
        );

        if (!$token) {
            throw new ValidationException('The provided credentials are incorrect.');
        }

        return response()->json(
            ['token' => $token],
            ResponseAlias::HTTP_CREATED
        );
    }

    /**
     * @OA\Delete(
     *      path="/tokens",
     *      operationId="deleteToken",
     *      tags={"Tokens"},
     *      summary="Delete existing token",
     *      description="Deletes a record and returns no content",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *          required=true,
     *          @OA\JsonContent(ref="#/components/schemas/DestroyTokenRequest")
     *      ),
     *      @OA\Response(
     *          response=204,
     *          description="Undocumented",
     *      )
     * )
     */
    public function destroy(DestroyTokenRequest $request): Response
    {
        Auth::user()->tokens()->whereName($request->device_name)->delete();

        return response()->noContent();
    }

    /**
     * @OA\Get(
     *      path="/iam",
     *      operationId="iam",
     *      tags={"Tokens"},
     *      summary="Get current user",
     *      description="Get current user data",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(type="object")
     *      )
     * )
     * @throws Exception
     */
    public function iam(): JsonResponse
    {
        return \response()->json($this->tokenService->getCurrentUser());
    }

    /**
     * @OA\Post(
     *      path="/login-as",
     *      operationId="loginAs",
     *      tags={"Tokens"},
     *      summary="Login as user",
     *      description="Login as user",
     *      security={{"bearerAuth":{}}},
     *      @OA\RequestBody(
     *           required=true,
     *           @OA\JsonContent(ref="#/components/schemas/LoginAsRequest")
     *       ),
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(type="object")
     *      )
     * )
     * @throws Exception
     */
    public function loginAs(LoginAsRequest $request): JsonResponse
    {
        return \response()->json([
            'token' => $this->tokenService->loginAs($request->user_id)
        ]);
    }

    /**
     * @OA\Post(
     *      path="/logout-as",
     *      operationId="logoutAs",
     *      tags={"Tokens"},
     *      summary="Logout as user",
     *      description="Logout as user",
     *      security={{"bearerAuth":{}}},
     *      @OA\Response(
     *          response=200,
     *          description="Successful operation",
     *          @OA\JsonContent(type="object")
     *      )
     * )
     * @throws Exception
     */
    public function logoutAs(): JsonResponse
    {
        return \response()->json([
            'token' => $this->tokenService->logoutAs()
        ]);
    }
}
