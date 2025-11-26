<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiResponse {

    /**
     * Success response
     * 
     * @param mixed $data Response data
     * @param string $message Success message
     * @param int $code HTTP status code
     * @return JsonResponse
     */
    public static function success($data = null, string $message = 'Operation successful', int $code = 200): JsonResponse {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
        ], $code);
    }

    /**
     * Error response
     * 
     * @param string $message Error message
     * @param int $code HTTP status code
     * @param mixed $errors Validation errors or additional error details
     * @return JsonResponse
     */
    public static function error(string $message = 'Internal server error', int $code = 500, $errors = null): JsonResponse {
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
     * Not found response (404)
     * 
     * @param string $entity Entity name (e.g., "Author", "Course")
     * @return JsonResponse
     */
    public static function notFound(string $entity = 'Resource'): JsonResponse {
        return self::error("$entity not found", 404);
    }

    /**
     * Unauthorized response (403)
     * 
     * @param string $message Custom message
     * @return JsonResponse
     */
    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse {
        return self::error($message, 403);
    }

    /**
     * Forbidden response (403) - alias for unauthorized
     * 
     * @param string $message Custom message
     * @return JsonResponse
     */
    public static function forbidden(string $message = 'Forbidden'): JsonResponse {
        return self::error($message, 403);
    }

    /**
     * Validation error response (422)
     * 
     * @param mixed $errors Validation errors array
     * @param string $message Custom message
     * @return JsonResponse
     */
    public static function validation($errors, string $message = 'Validation failed'): JsonResponse {
        return self::error($message, 422, $errors);
    }

    /**
     * Bad request response (400)
     * 
     * @param string $message Error message
     * @param mixed $errors Additional error details
     * @return JsonResponse
     */
    public static function badRequest(string $message = 'Bad request', $errors = null): JsonResponse {
        return self::error($message, 400, $errors);
    }

    /**
     * Conflict response (409) - for duplicate resources
     * 
     * @param string $message Error message
     * @return JsonResponse
     */
    public static function conflict(string $message = 'Resource already exists'): JsonResponse {
        return self::error($message, 409);
    }

    /**
     * Unprocessable entity response (422) - alias for validation
     * 
     * @param mixed $errors Validation errors
     * @param string $message Custom message
     * @return JsonResponse
     */
    public static function unprocessable($errors, string $message = 'Unprocessable entity'): JsonResponse {
        return self::validation($errors, $message);
    }

    /**
     * Method not allowed response (405)
     * 
     * @param string $message Error message
     * @return JsonResponse
     */
    public static function methodNotAllowed(string $message = 'Method not allowed'): JsonResponse {
        return self::error($message, 405);
    }

    /**
     * Database error response (500)
     * 
     * @param string $message Error message
     * @return JsonResponse
     */
    public static function databaseError(string $message = 'Database error occurred'): JsonResponse {
        return self::error($message, 500);
    }
}