<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

/**
 * API Response Trait
 *
 * Provides standardized JSON response methods for consistent API output.
 * Every response follows the format: { success, message, data/errors }
 */
trait ApiResponse
{
    /**
     * Return a standardized success response.
     *
     * @param  mixed  $data  The response payload
     * @param  string  $message  Human-readable success message
     * @param  int  $code  HTTP status code (default: 200)
     */
    protected function successResponse(mixed $data = null, string $message = 'Success.', int $code = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a standardized error response.
     *
     * @param  string  $message  Human-readable error message
     * @param  int  $code  HTTP status code (default: 400)
     * @param  mixed  $errors  Optional error details
     */
    protected function errorResponse(string $message = 'Error.', int $code = 400, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a standardized validation error response.
     *
     * @param  mixed  $errors  Validation error details
     * @param  string  $message  Human-readable validation message
     */
    protected function validationErrorResponse(mixed $errors, string $message = 'Validation failed.'): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], 422);
    }
}
