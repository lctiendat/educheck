<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *     title="EduCheck API Documentation",
 *     version="1.0.0",
 *     description="This is the API documentation for the EduCheck application. It provides endpoints for managing users, teachers, and other resources.",
 *     @OA\Contact(
 *         email="admin@educheck.vn"
 *     )
 * )
 * * @OA\SecurityScheme(
 *     type="apiKey",
 *     in="header",
 *     securityScheme="bearerAuth",
 *     name="Authorization",
 *     description="Bearer token for authentication. Example: `Bearer {token}`"
 * )
 */
class SwaggerInfo {}
