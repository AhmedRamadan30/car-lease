<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Success response without data.
     */
    protected function success(string $message, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => null,
        ], $statusCode);
    }

    /**
     * Error response without data.
     */
    protected function error(string $message, int $statusCode = 400): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => null,
        ], $statusCode);
    }

    /**
     * Success response with data.
     *
     * @param  mixed  $data
     */
    protected function successWithData($data, string $message = 'Data retrieved successfully', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
        ], $statusCode);
    }

    /**
     * Validation error response.
     */
    protected function validationError(array $errors, string $message = 'Validation failed', int $statusCode = 422): JsonResponse
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'errors' => $errors,
        ], $statusCode);
    }

    /**
     * Success response with paginated data.
     *
     * @param  mixed  $value
     */
    public function returnDataWithPaginate($value, string $message, string $resourcePath): JsonResponse
    {
        $items = $resourcePath::collection($value);

        return response()->json([
            'status' => true,
            'message' => $message,
            'items' => $items,
            'pagination' => [
                'count' => $value->count(),
                'page' => $value->currentPage(),
                'last_page' => $value->lastPage(),
                'total' => $value->total(),
                'per_page' => $value->perPage(),
            ],
        ]);
    }
}
