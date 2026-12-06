<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class ApiController extends Controller
{
    protected function success($data = null, string $message = 'Success', int $code = 200): \Illuminate\Http\JsonResponse
    {
        $response = ['success' => true, 'message' => $message];

        if (! is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    protected function error(string $message = 'Error', int $code = 400, array $errors = []): \Illuminate\Http\JsonResponse
    {
        $response = ['success' => false, 'message' => $message];

        if (! empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    protected function notFound(string $message = 'Resource not found'): \Illuminate\Http\JsonResponse
    {
        return $this->error($message, 404);
    }
}
