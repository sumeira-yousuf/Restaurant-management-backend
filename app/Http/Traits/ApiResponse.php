<?php

namespace App\Http\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{

    protected function successResponse($data = null, string $message = null, int $statusCode = 200): JsonResponse
    {
        $response = ['success' => true];

        if ($message) {
            $response['message'] = $message;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }


    protected function successWithData($data, string $message = null, int $statusCode = 200): JsonResponse
    {
        return $this->successResponse($data, $message, $statusCode);
    }


    protected function successMessage(string $message, int $statusCode = 200): JsonResponse
    {
        return $this->successResponse(null, $message, $statusCode);
    }


    protected function createdResponse($data, string $message = 'Resource created successfully'): JsonResponse
    {
        return $this->successWithData($data, $message, 201);
    }


    protected function updatedResponse($data, string $message = 'Resource updated successfully'): JsonResponse
    {
        return $this->successWithData($data, $message);
    }

   
    protected function deletedResponse(string $message = 'Resource deleted successfully'): JsonResponse
    {
        return $this->successMessage($message);
    }
}
