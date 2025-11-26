<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Models\Version;

interface VersionableServiceInterface {

    /**
     * Interfaz que anuncia un comportameinto opncional (Aplica para el servicio de Versionado) : Para entidades que tienen Jerarquias o versiones.
     * Se aplica en : Diplomas, Cursos y Modulos.
     * 
     *      - Creacion una raiz
     *      - Creacion de un nodo descendiente
     *      - Obtener el Historial de versiones de una entidad (árbol)
     *      - Obtener una entidad por su estatus
     *      - Modificar una entidad por su estatus
     * 
     *  Los metodos asociados a las veriosnes de la entidad se declaran en esta interfaz porque este dato
     * se encuentra dentro de la tabla Versions dentro de la BD
    */

    // Crear una version : Para crear una raiz o descendencia
    public function create(string $entityType, int $entityId, ?int $parentVersionId ,array $data=[]): Version;
    
    // Modificar el status de una version
    public function updateStatus(Version $version, string $newStatus = 'archived'): Version;
    
    // Obtener el historial de versiones de una entidad
    public function getVersionHistory(string $entityType, int $id): Collection;
    
    // Buscar una version por su Id
    public function getById(int $id, string $entityType): ?Version;

    // Obtener entidades por su estatus
    public function getByStatus(string $entityType, string $status = 'published'): array;

    // Obtener la ultima versiones publicadas de una entidad (hojas de del árbol)
    public function getLatestVersion(string $entityType, string $status='published'): array;

    // Obtener la version más reciente de una entidad
    public function getMostRecentVersion(string $entityType, int $parentId, string $status = 'published'): Version|null;

}