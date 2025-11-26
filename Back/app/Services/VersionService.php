<?php

namespace App\Services;

use App\Models\Version;
use App\Models\Diploma;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\DatabaseManager;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;
use App\Services\Contracts\VersionableServiceInterface;

class VersionService implements VersionableServiceInterface {

    protected $db;

    public function __construct(DatabaseManager $db){
        $this->db = $db;
    }

    
    // Crear una nueva versión (raíz o descendiente)
    public function create( string $entityType, int $entityId, ?int $parentVersionId, array $data = []): Version {
        
        // Validar entity_type
        if (!array_key_exists($entityType, self::ENTITY_TYPES)) {
            throw new InvalidArgumentException("Tipo de entidad inválido: $entityType");
        }

        // Validar que la entidad existe
        $entityModel = self::ENTITY_TYPES[$entityType];
        if (!$entityModel::find($entityId)) {
            throw new InvalidArgumentException("Entidad no encontrada: $entityType ID $entityId");
        }

        return DB::transaction(function () use ($entityType, $entityId, $parentVersionId, $data) {
            $versionData = [
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'parent_version_id' => $parentVersionId,
                'version_number' => $data['version_number'] ?? $this->generateVersionNumber($entityType, $entityId, $parentVersionId),
                'status' => $data['status'] ?? 'published',
            ];

                // Validar status si viene en los datos
                if (isset($data['status']) && !in_array($data['status'], self::VALID_STATUSES, true)) {
                    throw new InvalidArgumentException('Estado de versión inválido: ' . $data['status']);
                }

            // Determinar base_version_id
            if ($parentVersionId) {
                // Heredar base_version_id del padre
                $parentVersion = Version::findOrFail($parentVersionId);
                $versionData['base_version_id'] = $parentVersion->base_version_id;
            } else {
                // Será versión base (se asigna después de crear)
                $versionData['base_version_id'] = null;
            }

            $version = Version::create($versionData);

            // Si es versión base, asignar su propio ID como base_version_id
            if (!$parentVersionId) {
                $version->base_version_id = $version->id;
                $version->save();
            }

            return $version;
        });
    }

    // Buscar una versión por su ID
    public function getById(int $entityId, string $entityType): ?Version {
        return Version::where('entity_id', $entityId)
            ->where('entity_type', $entityType)
            ->first();
  
    }

    // Buscar una version por su status
    public function getByStatus(string $entityType, string $status = 'published'): array {
        
        // Validar el entityType
        if(!array_key_exists($entityType, self::ENTITY_TYPES)){
            throw new InvalidArgumentException("Tipo de entidad inválido: $entityType");
        }

        
        // Obtener todas los ids de las entidades dentro de la tabla Versiones que tienen status = published/archived
        $entityIds = Version::where('entity_type', $entityType)
            ->where('status', $status)
            ->pluck('entity_id')        // <-- Obtener solo los IDs de entidad
            ->unique()                  // <-- Asegurar que sean únicos
            ->values()                  // <-- Reindexar para evitar huecos
            ->all();                    // devolver array simple

        return $entityIds;
    }

    // Obtener las últimas versiones publicadas de una entidad
    public function getLatestVersion(string $entityType, string $status = 'published'): array {
        $items = DB::table('versions as v1')
            ->select('v1.entity_id')
            ->where('v1.entity_type', $entityType)
            ->where('v1.status', $status)
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('versions as v2')
                    ->whereRaw('v2.parent_version_id = v1.id');
            })
            ->pluck('entity_id')
            ->unique();

        // Retornar como array simple de IDs para uso en whereIn()
        return $items->values()->all();
    }
    
    /**
     * Obtener todas las versiones de una entidad (historial completo)
     * 
     * Optimizado usando CTE recursivo para evitar cargar todas las versiones en memoria.
     * Construye la cadena de ancestros desde la versión especificada hasta la raíz.
     */
    public function getVersionHistory(string $entityType, int $id): Collection {
        // Query recursivo optimizado usando CTE (Common Table Expression)
        // Sigue la cadena de parent_version_id hasta la raíz
        $ancestorChain = DB::select("
            WITH RECURSIVE version_chain AS (
                -- Caso base: versión inicial
                SELECT 
                    v.id,
                    v.entity_id,
                    v.entity_type,
                    v.parent_version_id,
                    v.version_number,
                    1 as depth
                FROM versions v
                WHERE v.entity_type = ? 
                  AND v.entity_id = ?
                
                UNION ALL
                
                -- Caso recursivo: seguir hacia arriba por parent_version_id
                SELECT 
                    v.id,
                    v.entity_id,
                    v.entity_type,
                    v.parent_version_id,
                    v.version_number,
                    vc.depth + 1
                FROM versions v
                INNER JOIN version_chain vc ON v.id = vc.parent_version_id
                WHERE vc.parent_version_id IS NOT NULL
            )
            SELECT entity_id 
            FROM version_chain
            ORDER BY depth ASC
        ", [$entityType, $id]);

        // Extraer solo los entity_id
        $entityIds = collect($ancestorChain)->pluck('entity_id');
        
        return new \Illuminate\Database\Eloquent\Collection($entityIds);
    }


    // Modificar el estado de una versión (publica / despublicar)
    public function updateStatus(Version $version, string $newStatus = 'archived'): Version {
        // Validar entradas básicas
        if (!$version->entity_type || !$version->entity_id) {
            throw new InvalidArgumentException("La versión debe tener entity_type y entity_id validos.");
        }

        // Validar nuevo estado
        if (!in_array($newStatus, self::VALID_STATUSES, true)) {
            throw new InvalidArgumentException("Estado inválido: $newStatus");
        }

        return DB::transaction(function () use ($version, $newStatus) {
            // Refrescar la versión desde la base de datos
            $version->refresh();

            // Si ya está en el estado solicitado, devolverla
            if ($version->status === $newStatus) {
                return $version;
            }

            // Cambiar y persistir
            $version->status = $newStatus;
            $version->save();

            // Devolver instancia actualizada
            return $version->fresh();
        });
    }

    // Obtener la version más reciente de una entidad
    public function getMostRecentVersion(string $entityType, int $parentId, string $status = 'published'): Version|null{
        return Version::where('entity_type', $entityType)
                ->where('entity_id', $parentId)
                ->where('status', $status)
                ->orderBy('created_at', 'desc')
                ->first();
    }


    //////////////////////////////////////////////
    //////             Funciones Privadas 
    ////////////////////////////////////////////

    /**
     * Tipos de entidades válidas
     */
    private const ENTITY_TYPES = [
        'diploma' => Diploma::class,
        'course' => Course::class,
        'module' => Module::class,
    ];
    
    /**
     * Estados válidos para una versión
     */
    private const VALID_STATUSES = ['draft', 'published', 'archived'];
    

    /**
     * Parsear numeros de version a array de enteros
     * Ej: "1.2.3" => [1,2,3]
     */
    private function parseVersionNumber(string $v): array {
        return array_map('intval', explode('.', $v));
    }


    /**
     * Formatear array de enteros a numero de version
     * Ej: [1,2,3] => "1.2.3"
     */
    private function formatVersionNumber(array $parts, int $minLength = 3): string {
        // Pad to minLength with zeros on the right
        if (count($parts) < $minLength) {
            $parts = array_pad($parts, $minLength, 0);
        }
        // Trim trailing zeros if you prefer e.g. '1.0' instead of '1.0.0'
        // but for consistency usamos join directo:
        return implode('.', $parts);
    }

    
    /**
     * Generar número de versión automático
     */
    private function generateVersionNumber(string $entityType, int $entityId, ?int $parentVersionId): string {

        if (!$parentVersionId) {
            return '1.0'; // Primera versión
        }

        $parentVersion = Version::find($parentVersionId);
        if (!$parentVersion) {
            return '1.0';
        }

        // Incrementar versión simple (ejemplo: 1.0 → 1.1)
        return $this->incrementVersionNumber($parentVersion->version_number);
    }

    /**
     * Incrementar número de versión
     */
    private function incrementVersionNumber(string $currentVersion): string {

        $parts = explode('.', $currentVersion);
        $lastPart = (int) end($parts);
        $parts[count($parts) - 1] = $lastPart + 1;
        
        return implode('.', $parts);
    }

    /**
     * Generar siguiente número de versión para la entidad
     */
    private function generateNextVersionNumber(string $entityType, int $entityId): string {

        $latestVersion = Version::forEntity($entityType, $entityId)
            ->orderByDesc('created_at')
            ->first();

        if (!$latestVersion) {
            return '1.0';
        }

        return $this->incrementVersionNumber($latestVersion->version_number);
    }
    


    /**
     * Generar siguiente numero de version del nodo hijo
     * Ej: Si la version actual es 1.2.3, la siguiente será 1.2.4
     */
    public function generateNextChildVersionNumber(Version $parentVersion): string{
        $parentParts = explode('.', $parentVersion->version_number);
        
        // Obtener hermanos (otros hijos del mismo padre) para evitar duplicados
        $siblings = DB::table('versions')
            ->select('version_number')
            ->where('parent_version_id', $parentVersion->id)
            ->pluck('version_number');
        
        // Lógica diferenciada según si es versión base o derivada:
        $isBaseVersion = (count($parentParts) == 2 && (int)$parentParts[1] == 0);
        
        if ($isBaseVersion) {
            // Caso 1: Padre es versión base (X.0) -> Incrementar minor
            // Padre "1.0" → Hijos "1.1", "1.2", "1.3"
            $major = (int) $parentParts[0];
            $minor = (int) $parentParts[1];
            
            do {
                $minor++;
                $newVersion = $major . '.' . $minor;
            } while ($siblings->contains($newVersion));
            
        } else {
            // Caso 2: Padre es versión derivada (cualquier otra) -> Agregar nivel patch
            // Padre "1.1" → Hijos "1.1.1", "1.1.2", "1.1.3"
            // Padre "2.5" → Hijos "2.5.1", "2.5.2", "2.5.3"
            // Padre "2.5.1" → Hijos "2.5.1.1", "2.5.1.2", "2.5.1.3"
            $patch = 1;
            
            do {
                $newVersion = implode('.', $parentParts) . '.' . $patch;
                $patch++;
            } while ($siblings->contains($newVersion));
        }
        
        return $newVersion;
    }


}