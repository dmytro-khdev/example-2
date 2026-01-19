<?php

namespace App\Http\Controllers\Api\V1;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Intent solution LMS",
 *      @OA\Contact(
 *          email="dkashavtsev@gmail.com"
 *      ),
 * )
 *
 * @OA\Tag(
 *     name="Tokens",
 *     description="Auth Endpoints"
 * ),
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer"
 * ),
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST_V1,
 *      description="Starter Kit Laravel API Server"
 * )
 */
class Controller extends \App\Http\Controllers\Controller
{
}
