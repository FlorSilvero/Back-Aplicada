<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\{Model, Collection};

/**
 * BaseVersionableServiceInterface
 * 
 * Para servicios que manejan entidades con sistema de versiones
 * Implementado por: ModuleService, CourseService, DiplomaService
 */

interface BaseVersionableServiceInterface {

    public function getById(int $id): Model;

    public function getByStatus(string $status): Collection;

    public function create(array $data, ?int $parentId = null): Model;

    public function getVersionHistory(int $id): Collection;

    public function update(int $id, array $data): Model;

    public function delete(int $id): bool;

    public function getFormData(): array;

    public function getEditFormData(Model $model): array;
}