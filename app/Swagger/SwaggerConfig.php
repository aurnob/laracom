<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\OpenApi(
 *     @OA\Info(
 *         title="Your API Title",
 *         version="1.0.0",
 *         description="API documentation for your application"
 *     ),
 *     @OA\Server(
 *         url="http://localhost:8000",
 *         description="Local Server"
 *     )
 * )
 */
class SwaggerConfig {}
