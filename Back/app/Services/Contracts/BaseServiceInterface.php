<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Model;

/**
 * BaseServiceInterface
 * Contrato básico para servicios que manejan operaciones CRUD simples
 * Implementado por: AuthorService, TopicService, AcademicAreaService
 */
interface BaseServiceInterface {

    // Obtener todas las entidades
    public function all();

    // Buscar entidad por ID
    public function getById(int $id): Model;

    // Crear nueva entidad
    public function create(array $data): Model;

    // Actualizar entidad existente
    public function update(int $id, array $data): Model;

    // Eliminar entidad
    public function delete(int $id): bool;
}