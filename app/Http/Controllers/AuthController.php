<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

/**
 * Authentication Controller
 *
 * Handles JWT-based authentication: login, logout, token refresh, and profile retrieval.
 * All endpoints except login require a valid JWT token.
 */
class AuthController extends Controller
{
    use ApiResponse;

    /**
     * Authenticate a user and return a JWT token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->only(['email', 'password']);

        $token = auth('api')->attempt($credentials);

        if (! $token) {
            return $this->errorResponse('Invalid email or password.', 401);
        }

        return $this->respondWithToken($token);
    }

    /**
     * Invalidate the current token (log the user out).
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return $this->successResponse(null, 'Successfully logged out.');
    }

    /**
     * Refresh the current JWT token.
     *
     * Issues a new token and invalidates the old one.
     */
    public function refresh(): JsonResponse
    {
        $token = auth('api')->refresh();

        return $this->respondWithToken($token);
    }

    /**
     * Get the authenticated user's profile.
     */
    public function me(): JsonResponse
    {
        $user = auth('api')->user();

        return $this->successResponse(
            new UserResource($user),
            'Authenticated user retrieved successfully.'
        );
    }

    /**
     * Build the token response payload.
     */
    protected function respondWithToken(string $token): JsonResponse
    {
        return $this->successResponse([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => new UserResource(auth('api')->user()),
        ], 'Login successful.');
    }
}
