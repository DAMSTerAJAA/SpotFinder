<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;

/**
 * Format respons seragam sesuai AGENTS.md §8:
 * sukses {success, message, data[, meta]}, gagal {success, message, errors}.
 */
class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'Request successful', int $status = 200, ?array $meta = null): JsonResponse
    {
        $payload = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if ($meta !== null) {
            $payload['meta'] = $meta;
        }

        return response()->json($payload, $status);
    }

    public static function error(string $message = 'Request failed', array $errors = [], int $status = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => (object) $errors,
        ], $status);
    }

    public static function paginated($paginator, string $message = 'Request successful'): JsonResponse
    {
        return self::success(
            $paginator->items(),
            $message,
            200,
            [
                'page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => $paginator->lastPage(),
            ]
        );
    }
}
