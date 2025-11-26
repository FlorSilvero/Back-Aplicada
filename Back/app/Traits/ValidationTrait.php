<?php

// app\Traits\ValidationTrait.php

namespace App\Traits;

use App\Utils\ValidationUtils;

trait ValidationTrait
{
    /**
     * Valida per_page
     */
    protected function validatePerPage(int $perPage): int
    {
        return ValidationUtils::validatePerPage($perPage);
    }

    /**
     * Valida sortBy
     */
    protected function validateSortBy(string $sortBy, array $allowedFields): string
    {
        return ValidationUtils::validateSortBy($sortBy, $allowedFields);
    }

    /**
     * Valida sortDirection
     */
    protected function validateSortDirection(string $direction): string
    {
        return ValidationUtils::validateSortDirection($direction);
    }
}