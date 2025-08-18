<?php

namespace App\Traits;

trait ResponseTrait
{
    /**
     * Success response
     */
    protected function successResponse($data = null, string $message = 'Success', int $status = 200): array
    {
        return [
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'status_code' => $status
        ];
    }

    /**
     * Error response
     */
    protected function errorResponse(string $message = 'Error occurred', $errors = null, int $status = 500): array
    {
        $response = [
            'status' => 'error',
            'message' => $message,
            'status_code' => $status
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return $response;
    }

    /**
     * Validation error response
     */
    protected function validationErrorResponse($errors, string $message = 'Validation failed'): array
    {
        return $this->errorResponse($message, $errors, 422);
    }

    /**
     * Not found response
     */
    protected function notFoundResponse(string $message = 'Resource not found'): array
    {
        return $this->errorResponse($message, null, 404);
    }

    /**
     * Unauthorized response
     */
    protected function unauthorizedResponse(string $message = 'Unauthorized access'): array
    {
        return $this->errorResponse($message, null, 401);
    }

    /**
     * Forbidden response
     */
    protected function forbiddenResponse(string $message = 'Access forbidden'): array
    {
        return $this->errorResponse($message, null, 403);
    }

    /**
     * Conflict response
     */
    protected function conflictResponse(string $message = 'Resource conflict'): array
    {
        return $this->errorResponse($message, null, 409);
    }

    /**
     * Created response
     */
    protected function createdResponse($data = null, string $message = 'Resource created successfully'): array
    {
        return $this->successResponse($data, $message, 201);
    }

    /**
     * Updated response
     */
    protected function updatedResponse($data = null, string $message = 'Resource updated successfully'): array
    {
        return $this->successResponse($data, $message, 200);
    }

    /**
     * Deleted response
     */
    protected function deletedResponse(string $message = 'Resource deleted successfully'): array
    {
        return $this->successResponse(null, $message, 200);
    }

    /**
     * Paginated response
     */
    protected function paginatedResponse($data, string $message = 'Data retrieved successfully'): array
    {
        return [
            'status' => 'success',
            'message' => $message,
            'data' => $data->items(),
            'pagination' => [
                'current_page' => $data->currentPage(),
                'last_page' => $data->lastPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'from' => $data->firstItem(),
                'to' => $data->lastItem()
            ],
            'status_code' => 200
        ];
    }

    /**
     * Collection response
     */
    protected function collectionResponse($data, string $message = 'Data retrieved successfully'): array
    {
        return [
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'count' => $data->count(),
            'status_code' => 200
        ];
    }

    /**
     * Single item response
     */
    protected function itemResponse($item, string $message = 'Item retrieved successfully'): array
    {
        return $this->successResponse($item, $message);
    }

    /**
     * Boolean response
     */
    protected function booleanResponse(bool $result, string $successMessage = 'Operation successful', string $errorMessage = 'Operation failed'): array
    {
        if ($result) {
            return $this->successResponse(null, $successMessage);
        }

        return $this->errorResponse($errorMessage);
    }

    /**
     * Custom response with status
     */
    protected function customResponse(string $status, string $message, $data = null, int $statusCode = 200): array
    {
        $response = [
            'status' => $status,
            'message' => $message,
            'status_code' => $statusCode
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return $response;
    }
}
