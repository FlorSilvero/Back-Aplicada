<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;
use App\Support\ApiResponse;
use Throwable;
use InvalidArgumentException;
use RuntimeException;

class Handler extends ExceptionHandler
{
    /**
     * Fields that should not be shown in error messages
     * (for security, to avoid exposing sensitive information)
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Map models to friendly names in English
     * This allows showing "Author not found" instead of just "Model not found"
     */
    protected $modelNames = [
        'Author' => 'Author',
        'Course' => 'Course',
        'Diploma' => 'Diploma',
        'Module' => 'Module',
        'Material' => 'Material',
        'Topic' => 'Topic',
        'AcademicArea' => 'Academic Area',
        'Version' => 'Version',
        'User' => 'User',
    ];

    /**
     * Custom authorization error messages by action
     */
    protected $authorizationMessages = [
        'viewAny' => 'You do not have permission to view the list',
        'view' => 'You do not have permission to view this resource',
        'create' => 'You do not have permission to create',
        'update' => 'You do not have permission to update',
        'delete' => 'You do not have permission to delete',
    ];

    /**
     * Register report handlers (logging) - empty because we don't want logs
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            // No logging - to simplify the system
        });
    }

    /**
     * Render the exception into an HTTP response
     * Only intercepts API requests
     */
    public function render($request, Throwable $e)
    {
        // Only handle exceptions for API routes or JSON requests
        if ($this->isApiRequest($request)) {
            return $this->handleApiException($request, $e);
        }

        // For normal web routes, use default behavior
        return parent::render($request, $e);
    }

    /**
     * Determine if the request should be treated as an API request
     */
    protected function isApiRequest($request): bool
    {
        return $request->is('api/*') || 
               $request->expectsJson() || 
               $request->wantsJson() ||
               $request->header('Accept') === 'application/json' ||
               str_contains($request->header('Accept', ''), 'application/json') ||
               $request->ajax();
    }

    /**
     * Handle specific exceptions for API
     * Priority order matters - most specific first
     */
    protected function handleApiException($request, Throwable $e)
    {
        // 1. UnauthorizedHttpException (401) - JWT specific unauthorized 
        if ($e instanceof UnauthorizedHttpException) {
            return ApiResponse::error('Token inválido', 401);
        }

        // 2. AuthenticationException (401) - User not authenticated
        if ($e instanceof AuthenticationException) {
            return ApiResponse::error('Unauthenticated', 401);
        }

        // 3. AuthorizationException (403) - User without permissions
        if ($e instanceof AuthorizationException) {
            $message = $this->getAuthorizationMessage($e, $request);
            return ApiResponse::unauthorized($message);
        }

        // 4. ThrottleRequestsException (429) - Rate limiting
        if ($e instanceof ThrottleRequestsException) {
            return ApiResponse::error(
                'Too many requests. Please try again later.',
                429
            );
        }

        // 5. ValidationException (422) - Validation errors
        if ($e instanceof ValidationException) {
            return ApiResponse::validation($e->errors());
        }

        // 6. ModelNotFoundException (404) - Resource not found
        if ($e instanceof ModelNotFoundException) {
            $modelName = $this->getModelName($e);
            return ApiResponse::notFound("$modelName not found");
        }

        // 7. NotFoundHttpException (404) - Route not found
        if ($e instanceof NotFoundHttpException) {
            return ApiResponse::notFound('Route not found');
        }

        // 8. MethodNotAllowedHttpException (405) - HTTP method not allowed
        if ($e instanceof MethodNotAllowedHttpException) {
            $allowed = implode(', ', $e->getHeaders());
            return ApiResponse::methodNotAllowed(
                "Method not allowed. Allowed methods: $allowed"
            );
        }

        // 9. InvalidArgumentException (400) - Invalid arguments
        if ($e instanceof InvalidArgumentException) {
            $message = config('app.debug') 
                ? $e->getMessage() 
                : 'Invalid request parameters';
            return ApiResponse::badRequest($message);
        }

        // 10. QueryException (500) - Database errors
        if ($e instanceof QueryException) {
            return $this->handleQueryException($e);
        }

        // 11. HttpException - Generic HTTP exceptions
        if ($e instanceof HttpException) {
            $statusCode = $e->getStatusCode();
            $message = $e->getMessage() ?: $this->getDefaultHttpMessage($statusCode);
            return ApiResponse::error($message, $statusCode);
        }

        // 12. RuntimeException - Runtime errors (could be business logic errors)
        if ($e instanceof RuntimeException) {
            $message = config('app.debug') 
                ? $e->getMessage() 
                : 'An error occurred while processing your request';
            return ApiResponse::error($message, 500);
        }

        // 13. Generic Exception (500) - Any other exception
        return ApiResponse::error(
            config('app.debug') 
                ? $e->getMessage() 
                : 'Internal server error',
            500
        );
    }

    /**
     * Handle database query exceptions
     * Provides user-friendly messages for common database errors
     */
    protected function handleQueryException(QueryException $e): JsonResponse
    {
        $errorCode = $e->getCode();

        // PostgreSQL error codes
        // 23505 = Unique violation
        // 23503 = Foreign key violation
        // 23502 = Not null violation
        // 42P01 = Undefined table

        switch ($errorCode) {
            case 23505: // Unique constraint violation
                $message = $this->extractDuplicateField($e->getMessage());
                return ApiResponse::conflict(
                    $message ?: 'Resource already exists'
                );

            case 23503: // Foreign key constraint violation
                return ApiResponse::error(
                    'Cannot perform this operation. The resource is referenced by other records.',
                    409
                );

            case 23502: // Not null constraint violation
                return ApiResponse::badRequest(
                    'Required field is missing'
                );

            default:
                // For development, show actual error
                // For production, show generic message
                $message = config('app.debug')
                    ? $e->getMessage()
                    : 'Database error occurred';
                return ApiResponse::databaseError($message);
        }
    }

    /**
     * Extract duplicate field name from database error message
     * Helps provide more specific error messages
     */
    protected function extractDuplicateField(string $message): ?string
    {
        // PostgreSQL: duplicate key value violates unique constraint "..."
        // Extract field name from constraint name if possible
        if (preg_match('/duplicate key value violates unique constraint "([^"]+)"/', $message, $matches)) {
            $constraint = $matches[1];
            // Common patterns: table_field_unique, field_unique
            if (preg_match('/(?:.*_)?([a-z_]+)_unique/i', $constraint, $fieldMatches)) {
                $field = str_replace('_', ' ', $fieldMatches[1]);
                return ucwords($field) . ' already exists';
            }
        }

        return null;
    }

    /**
     * Get default HTTP error message based on status code
     */
    protected function getDefaultHttpMessage(int $statusCode): string
    {
        $messages = [
            400 => 'Bad request',
            401 => 'Unauthenticated',
            403 => 'Forbidden',
            404 => 'Not found',
            405 => 'Method not allowed',
            422 => 'Unprocessable entity',
            429 => 'Too many requests',
            500 => 'Internal server error',
            503 => 'Service unavailable',
        ];

        return $messages[$statusCode] ?? 'An error occurred';
    }

    /**
     * Get a custom authorization message based on the action
     */
    protected function getAuthorizationMessage(AuthorizationException $e, $request): string
    {
        // If exception already has a custom message, use it
        $message = $e->getMessage();
        if ($message && $message !== 'This action is unauthorized.') {
            return $message;
        }

        // Try to detect action from route
        $action = $request->route()?->getActionMethod();
        
        if ($action && isset($this->authorizationMessages[$action])) {
            return $this->authorizationMessages[$action];
        }

        // Generic message if action is not detected
        return 'You do not have permission to perform this action';
    }

    /**
     * Convert model name to friendly English name
     */
    protected function getModelName(ModelNotFoundException $e): string
    {
        $model = class_basename($e->getModel());
        return $this->modelNames[$model] ?? $model;
    }
}