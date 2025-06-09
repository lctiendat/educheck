<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RefreshTokenRequest;
use App\Http\Resources\User\UserResource;
use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected $service;
    public function __construct(AuthService $service)
    {
        $this->service = $service;
    }

    /**
     * Summary of login
     * @param \App\Http\Requests\Auth\LoginRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/login",
     *     tags={"Auth"},
     *     summary="Login",
     *     description="Login to the system",
     *     @OA\Parameter(
     *         name="platform",
     *         in="query",
     *         required=true,
     *         description="Platform to login (0 for web, 1 for mobile)",
     *         @OA\Schema(type="integer", example="0")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", example="H6mWc@example.com"),
     *             @OA\Property(property="password", type="string", example="password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Success",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", type="object", example="..."),
     *                 @OA\Property(property="access_token", type="string", example="1|w1BYT5mmAUSvNqFNnldp43RPH08DZ2cEiSi92QXG170d182a"),
     *                 @OA\Property(property="refresh_token", type="string", example="your-refresh-token"),
     *                 @OA\Property(property="type", type="string", example="Bearer")
     *             )
     *         )
     *     )
     * )
     */
    public function login(LoginRequest $request)
    {
        $data = $this->service->login($request);
        return $this->response($data);
    }

    /**
     * Summary of refreshToken
     * @param \App\Http\Requests\Auth\RefreshTokenRequest $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/refresh-token",
     *     tags={"Auth"},
     *     summary="Refresh Token",
     *     description="Obtain a new access token using a valid refresh token",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"refresh_token"},
     *             @OA\Property(property="refresh_token", type="string", example="your-refresh-token")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Refresh Token",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="user", type="object", example="..."),
     *                 @OA\Property(property="access_token", type="string", example="1|w1BYT5mmAUSvNqFNnldp43RPH08DZ2cEiSi92QXG170d182a"),
     *                 @OA\Property(property="refresh_token", type="string", example="your-refresh-token"),
     *                 @OA\Property(property="type", type="string", example="Bearer")
     *             )
     *         )
     *     ),
     * )
     */
    public function refreshToken(RefreshTokenRequest $request)
    {
        $data = $this->service->refreshToken($request);
        return $this->response($data);
    }

    /**
     * Summary of logout
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/logout",
     *     tags={"Auth"},
     *     summary="Logout user",
     *     description="Logout the authenticated user",
     *     security={{"bearerAuth":{}}},
     * @OA\Parameter(
     *     name="platform",
     *     in="query",
     *     required=true,
     *     description="Platform to logout from (0 for web, 1 for mobile)",
     *     @OA\Schema(type="integer")
     * ),
     *     @OA\Response(
     *         response=200,
     *         description="Logout",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example={})
     *         )
     *     )
     * )
     */
    public function logout(Request $request)
    {
        $data = $this->service->logout($request);
        return $this->response($data);
    }

    /**
     * Summary of me
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/me",
     *     tags={"Auth"},
     *     summary="Get authenticated user",
     *     description="Retrieve the authenticated user's information",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Authenticated user information",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example="...")
     *         )
     *     )
     * )
     */
    public function me(Request $request)
    {
        $data = $request->user();
        return $this->response(new UserResource($data));
    }

    /**
     * Summary of changePassword
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Post(
     *     path="/api/change-password",
     *     tags={"Auth"},
     *     summary="Change Password",
     *     description="Change the authenticated user's password",
     *     security={{"bearerAuth":{}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"current_password", "new_password", "new_password_confirmation"},
     *             @OA\Property(property="current_password", type="string", example="current_password"),
     *             @OA\Property(property="new_password", type="string", example="new_password"),
     *             @OA\Property(property="new_password_confirmation", type="string", example="new_password_confirmation")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Password changed successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example={})
     *         )
     *     )
     * )
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        $data = $this->service->changePassword($request);
        return $this->response($data);
    }

    /**
     * Summary of getTranscripts
     * @param \Illuminate\Http\Request $request
     * @return mixed|\Illuminate\Http\JsonResponse
     * @OA\Get(
     *     path="/api/transcripts",
     *     tags={"Auth"},
     *     summary="Get Transcripts",
     *     description="Retrieve the authenticated user's transcripts",
     *     security={{"bearerAuth":{}}},
     *     @OA\Response(
     *         response=200,
     *         description="Transcripts retrieved successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Success"),
     *             @OA\Property(property="data", type="object", example={})
     *         )
     *     )
     * )
     */
    public function getTranscripts(Request $request)
    {
        $data = $this->service->getTranscripts($request);
        return $this->response($data);
    }
}
