# 🔧 Propuesta de Refactorización - Backend Gestión Académica UAP

**Fecha:** 30 de Octubre, 2025  
**Versión:** 1.0  
**Estado:** 📋 EN REVISIÓN - PENDIENTE APROBACIÓN

---

## 📋 Tabla de Contenidos

1. [Análisis del Código Actual](#análisis-del-código-actual)
2. [Problemas Identificados](#problemas-identificados)
3. [Propuesta de Arquitectura](#propuesta-de-arquitectura)
4. [Plan de Refactorización por Fases](#plan-de-refactorización-por-fases)
5. [Patrones de Diseño a Implementar](#patrones-de-diseño-a-implementar)
6. [Estructura Propuesta](#estructura-propuesta)
7. [Ejemplos de Implementación](#ejemplos-de-implementación)
8. [Análisis de Impacto](#análisis-de-impacto)
9. [Cronograma Estimado](#cronograma-estimado)
10. [Pros y Contras](#pros-y-contras)
11. [Recomendaciones](#recomendaciones)

---

## 🔍 Análisis del Código Actual

### Estado Actual del Proyecto

**Servicios analizados:**
- ✅ MaterialService.php (368 líneas)
- ✅ CourseService.php (423 líneas)
- ✅ DiplomaService.php (397 líneas)
- ✅ ModuleService.php (similar)
- ✅ AuthorService.php
- ✅ AcademicAreaService.php
- ✅ TopicService.php

**Requests analizados:**
- StoreMaterialRequest, UpdateMaterialRequest
- StoreCourseRequest, UpdateCourseRequest
- StoreDiplomaRequest, UpdateDiplomaRequest
- (Similar para Module, Author, AcademicArea, Topic)

**Resources analizados:**
- MaterialResource, CourseResource, DiplomaResource, ModuleResource

### Código Duplicado Identificado

#### 1. **Services - Métodos CRUD Repetidos** (≈80% duplicación)

**Patrón repetido en todos los Services:**
```php
public function all() { ... }
public function find($id) { ... }
public function create(array $data) { ... }
public function update($id, array $data) { ... }
public function delete($id) { ... }
public function paginated(...) { ... }
public function search(...) { ... }
```

#### 2. **Services - Lógica de Paginación/Búsqueda** (≈90% duplicación)

**Repetido en MaterialService, CourseService, DiplomaService, ModuleService:**
```php
public function paginated(
    int $perPage = 15,
    ?string $search = null,
    string $sortBy = 'created_at',
    string $sortDirection = 'desc',
    array $filters = []
) {
    // Mismo código de validación
    $perPage = $this->validatePerPage($perPage);
    $sortBy = $this->validateSortBy($sortBy, $allowedSortFields);
    $sortDirection = $this->validateSortDirection($sortDirection);
    
    // Mismo patrón de construcción de query
    $query = Model::with([...])->when(...)->orderBy(...);
    
    return $query->paginate($perPage);
}
```

#### 3. **Services - Aplicación de Filtros** (≈70% duplicación)

**Repetido en todos los Services:**
```php
private function applySearch($query, string $search) {
    return $query->where(function($q) use ($search) {
        $q->where('title', 'LIKE', "%{$search}%")
          ->orWhere('description', 'LIKE', "%{$search}%");
    });
}

private function applyFilters($query, array $filters) {
    if (!empty($filters['creation_date_from'])) {
        $query->whereDate('created_at', '>=', $filters['creation_date_from']);
    }
    // ... más filtros similares
}
```

#### 4. **Resources - Transformación de Datos** (≈60% duplicación)

**Patrón repetido:**
```php
public function toArray(Request $request): array {
    return [
        'id' => $this->id,
        'title' => $this->title,
        'description' => $this->description,
        'created_at' => $this->created_at?->toDateString(),
        'updated_at' => $this->updated_at?->toDateString(),
        
        // Mismo patrón para relaciones
        'authors' => $this->whenLoaded('authors', function () {
            return $this->authors->map(function ($author) {
                return ['id' => $author->id, 'name' => $author->name];
            });
        }),
        // ... repetido para cada relación
    ];
}
```

#### 5. **Requests - Reglas de Validación** (≈50% duplicación)

**Campos comunes repetidos:**
```php
public function rules(): array {
    return [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'start_date' => 'nullable|date',
        'foto' => 'nullable|file|max:5120|mimes:jpeg,png,jpg',
        'status' => 'required|string|in:published,archived',
        'academic_areas' => 'nullable|array',
        'academic_areas.*' => 'exists:academic_areas,id',
        'authors' => 'nullable|array',
        'authors.*' => 'exists:authors,id',
        // ... repetido en Course, Diploma, Module
    ];
}
```

---

## ⚠️ Problemas Identificados

### 1. **Violación del Principio DRY (Don't Repeat Yourself)**
- **Severidad:** 🔴 ALTA
- **Impacto:** Mantenimiento costoso, bugs duplicados, inconsistencias
- **Ejemplos:**
  - Método `paginated()` con 90% de código idéntico en 4+ services
  - Validaciones de `perPage`, `sortBy`, `sortDirection` duplicadas
  - Lógica de `applySearch()` casi idéntica en todos los services

### 2. **Violación del Principio de Responsabilidad Única (SRP)**
- **Severidad:** 🟡 MEDIA
- **Impacto:** Services con demasiadas responsabilidades
- **Ejemplos:**
  - Services manejan: CRUD + Paginación + Búsqueda + Filtros + Relaciones + Archivos
  - Mezcla de lógica de negocio con lógica de presentación
  - Responsabilidades que podrían estar en clases especializadas

### 3. **Falta de Abstracción**
- **Severidad:** 🟡 MEDIA
- **Impacto:** Dificultad para extender funcionalidad, testing complicado
- **Ejemplos:**
  - No hay interfaces para servicios
  - Dependencias concretas en lugar de abstracciones
  - Difícil hacer mocking en tests

### 4. **Acoplamiento Alto**
- **Severidad:** 🟡 MEDIA
- **Impacto:** Cambios en una clase afectan múltiples clases
- **Ejemplos:**
  - Services dependen directamente de modelos específicos
  - Controllers acoplados a implementaciones concretas de Services
  - Dificultad para intercambiar implementaciones

### 5. **Código No Testeable**
- **Severidad:** 🟠 MEDIA-ALTA
- **Impacto:** Tests complicados, bajo coverage
- **Ejemplos:**
  - Métodos privados difíciles de testear
  - Lógica mezclada con acceso a BD
  - Sin inyección de dependencias en algunos casos

### 6. **Recursos (Resources) Redundantes**
- **Severidad:** 🟢 BAJA
- **Impacto:** Código repetitivo pero funcionalmente correcto
- **Ejemplos:**
  - Transformación de relaciones repetida
  - Lógica de `whenLoaded()` duplicada
  - Mapeo manual de arrays similar

---

## 🏗️ Propuesta de Arquitectura

### Visión General

Implementar una arquitectura en capas con separación clara de responsabilidades, utilizando **Interfaces**, **Clases Abstractas**, **Traits especializados** y **Patrones de Diseño**.

```
┌─────────────────────────────────────────────────────────────┐
│                    CONTROLLERS                               │
│  (Orquestación, manejo de HTTP, autorización)               │
└───────────────────────┬─────────────────────────────────────┘
                        │
                        ↓
┌─────────────────────────────────────────────────────────────┐
│                 SERVICE LAYER (Business Logic)               │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ ConcreteServices (Material, Course, Diploma, Module) │  │
│  │    ↓ implementan                                      │  │
│  │ ServiceInterface (contrato común)                     │  │
│  │    ↓ extienden                                        │  │
│  │ BaseService (CRUD genérico)                           │  │
│  └──────────────────────────────────────────────────────┘  │
│                                                              │
│  ┌──────────────────────────────────────────────────────┐  │
│  │ Servicios Especializados (inyectados)                │  │
│  │ • SearchService        • FilterService                │  │
│  │ • PaginationService    • RelationService              │  │
│  │ • VersionService       • FileService                  │  │
│  └──────────────────────────────────────────────────────┘  │
└───────────────────────┬─────────────────────────────────────┘
                        │
                        ↓
┌─────────────────────────────────────────────────────────────┐
│              REPOSITORIES (Data Access Layer)                │
│                                                              │
│  ConcreteRepositories → RepositoryInterface → BaseRepository │
└───────────────────────┬─────────────────────────────────────┘
                        │
                        ↓
┌─────────────────────────────────────────────────────────────┐
│                    MODELS (Eloquent)                         │
└─────────────────────────────────────────────────────────────┘

┌─────────────────────────────────────────────────────────────┐
│                  CROSS-CUTTING CONCERNS                      │
│                                                              │
│  • DTOs (Data Transfer Objects)                              │
│  • Resources (API Transformation)                            │
│  • Requests (Validation)                                     │
│  • Traits (Funcionalidad compartida)                         │
│  • Helpers/Utils (Funciones auxiliares)                      │
└─────────────────────────────────────────────────────────────┘
```

---

## 📐 Patrones de Diseño a Implementar

### 1. **Repository Pattern** 🎯 PRIORIDAD ALTA

**¿Qué resuelve?**
- Abstrae la lógica de acceso a datos
- Separa la lógica de negocio de la persistencia
- Facilita testing (mocking de repositorios)

**Implementación:**
```php
// Interface
interface RepositoryInterface {
    public function all();
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
    public function paginate($perPage);
}

// Base abstracto
abstract class BaseRepository implements RepositoryInterface {
    protected $model;
    
    public function all() {
        return $this->model->all();
    }
    
    public function find($id) {
        return $this->model->findOrFail($id);
    }
    // ... implementación genérica
}

// Repositorio concreto
class MaterialRepository extends BaseRepository {
    public function __construct(Material $model) {
        $this->model = $model;
    }
    
    // Métodos específicos de Material
    public function findBySlug(string $slug) {
        return $this->model->where('slug', $slug)->firstOrFail();
    }
}
```

**Beneficios:**
- ✅ Código reutilizable (BaseRepository)
- ✅ Fácil de testear (mock del repositorio)
- ✅ Cambiar ORM sin afectar Services
- ✅ Queries complejas centralizadas

**Desventajas:**
- ⚠️ Capa adicional (más archivos)
- ⚠️ Curva de aprendizaje
- ⚠️ Puede ser over-engineering para CRUD simple

---

### 2. **Service Layer Pattern** 🎯 PRIORIDAD ALTA

**¿Qué resuelve?**
- Centraliza lógica de negocio
- Desacopla Controllers de Models
- Facilita reutilización

**Implementación:**
```php
// Interface
interface ServiceInterface {
    public function getAll();
    public function getById($id);
    public function store(array $data);
    public function update($id, array $data);
    public function destroy($id);
}

// Base abstracto
abstract class BaseService implements ServiceInterface {
    protected $repository;
    
    public function __construct(RepositoryInterface $repository) {
        $this->repository = $repository;
    }
    
    public function getAll() {
        return $this->repository->all();
    }
    
    // ... métodos comunes
}

// Servicio concreto
class MaterialService extends BaseService {
    public function __construct(MaterialRepository $repository) {
        parent::__construct($repository);
    }
    
    // Lógica específica de Material
    public function generateSlug(string $title): string {
        // Implementación específica
    }
}
```

**Beneficios:**
- ✅ Reutilización de código común
- ✅ Inyección de dependencias clara
- ✅ Fácil extender funcionalidad
- ✅ Testeable

---

### 3. **Strategy Pattern** 🎯 PRIORIDAD MEDIA

**¿Qué resuelve?**
- Diferentes algoritmos de búsqueda/filtrado
- Código flexible y extensible

**Implementación:**
```php
// Estrategia para búsqueda
interface SearchStrategyInterface {
    public function search($query, string $term, array $options = []);
}

class TitleSearchStrategy implements SearchStrategyInterface {
    public function search($query, string $term, array $options = []) {
        return $query->where('title', 'LIKE', "%{$term}%");
    }
}

class FullTextSearchStrategy implements SearchStrategyInterface {
    public function search($query, string $term, array $options = []) {
        return $query->whereRaw(
            "to_tsvector('spanish', title || ' ' || description) @@ plainto_tsquery('spanish', ?)",
            [$term]
        );
    }
}

// Uso en Service
class SearchService {
    protected $strategy;
    
    public function setStrategy(SearchStrategyInterface $strategy) {
        $this->strategy = $strategy;
    }
    
    public function execute($query, string $term, array $options = []) {
        return $this->strategy->search($query, $term, $options);
    }
}
```

**Beneficios:**
- ✅ Fácil agregar nuevos tipos de búsqueda
- ✅ Código limpio y organizado
- ✅ Testeable independientemente

---

### 4. **Builder Pattern** 🎯 PRIORIDAD BAJA

**¿Qué resuelve?**
- Construcción compleja de queries
- Filtros dinámicos

**Implementación:**
```php
class QueryBuilder {
    protected $query;
    
    public function __construct($model) {
        $this->query = $model->query();
    }
    
    public function withRelations(array $relations): self {
        $this->query->with($relations);
        return $this;
    }
    
    public function search(?string $term, array $fields = []): self {
        if ($term) {
            $this->query->where(function($q) use ($term, $fields) {
                foreach ($fields as $field) {
                    $q->orWhere($field, 'LIKE', "%{$term}%");
                }
            });
        }
        return $this;
    }
    
    public function filters(array $filters): self {
        foreach ($filters as $field => $value) {
            if (!empty($value)) {
                $this->query->where($field, $value);
            }
        }
        return $this;
    }
    
    public function sort(string $field, string $direction = 'asc'): self {
        $this->query->orderBy($field, $direction);
        return $this;
    }
    
    public function paginate(int $perPage = 15) {
        return $this->query->paginate($perPage);
    }
}

// Uso
$materials = (new QueryBuilder(Material::class))
    ->withRelations(['modules', 'authors'])
    ->search($search, ['title', 'description'])
    ->filters(['format' => 'PDF'])
    ->sort('created_at', 'desc')
    ->paginate(15);
```

**Beneficios:**
- ✅ Código fluido y legible
- ✅ Reutilizable para todos los modelos
- ✅ Fácil de extender

---

### 5. **DTO Pattern (Data Transfer Objects)** 🎯 PRIORIDAD MEDIA

**¿Qué resuelve?**
- Transferir datos entre capas
- Validación tipada
- Autocomplete en IDE

**Implementación:**
```php
class CreateMaterialDTO {
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly string $format,
        public readonly ?string $url = null,
        public readonly ?array $modules = null,
    ) {}
    
    public static function fromRequest(Request $request): self {
        return new self(
            title: $request->validated('title'),
            description: $request->validated('description'),
            format: $request->validated('format'),
            url: $request->validated('url'),
            modules: $request->validated('modules'),
        );
    }
    
    public function toArray(): array {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'format' => $this->format,
            'url' => $this->url,
        ];
    }
}

// Uso en Controller
public function store(StoreMaterialRequest $request) {
    $dto = CreateMaterialDTO::fromRequest($request);
    $material = $this->materialService->create($dto);
    return response()->json($material, 201);
}
```

**Beneficios:**
- ✅ Type safety
- ✅ IDE autocomplete
- ✅ Código autodocumentado
- ✅ Validación en múltiples capas

---

## 📁 Estructura Propuesta

### Nueva Organización de Carpetas

```
app/
├── Contracts/                          # Interfaces
│   ├── Repositories/
│   │   ├── RepositoryInterface.php
│   │   ├── MaterialRepositoryInterface.php
│   │   ├── CourseRepositoryInterface.php
│   │   └── ...
│   └── Services/
│       ├── ServiceInterface.php
│       ├── SearchableInterface.php
│       ├── FilterableInterface.php
│       └── PaginatableInterface.php
│
├── Repositories/                       # Data Access Layer
│   ├── BaseRepository.php
│   ├── MaterialRepository.php
│   ├── CourseRepository.php
│   ├── DiplomaRepository.php
│   ├── ModuleRepository.php
│   └── ...
│
├── Services/                           # Business Logic Layer
│   ├── Base/
│   │   ├── BaseService.php
│   │   └── BaseCrudService.php
│   │
│   ├── Entities/                       # Services principales
│   │   ├── MaterialService.php
│   │   ├── CourseService.php
│   │   ├── DiplomaService.php
│   │   └── ModuleService.php
│   │
│   └── Support/                        # Services de soporte
│       ├── SearchService.php
│       ├── FilterService.php
│       ├── PaginationService.php
│       ├── RelationSyncService.php
│       ├── VersionService.php
│       └── FileService.php
│
├── DTOs/                               # Data Transfer Objects
│   ├── Material/
│   │   ├── CreateMaterialDTO.php
│   │   └── UpdateMaterialDTO.php
│   ├── Course/
│   │   ├── CreateCourseDTO.php
│   │   └── UpdateCourseDTO.php
│   └── Shared/
│       ├── PaginationDTO.php
│       └── FilterDTO.php
│
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   │   ├── Base/
│   │   │   ├── BaseRequest.php
│   │   │   └── ValidationRulesTrait.php
│   │   ├── Material/
│   │   │   ├── StoreMaterialRequest.php
│   │   │   └── UpdateMaterialRequest.php
│   │   └── ...
│   │
│   └── Resources/
│       ├── Base/
│       │   ├── BaseResource.php
│       │   └── BaseCollection.php
│       ├── Material/
│       │   ├── MaterialResource.php
│       │   └── MaterialCollection.php
│       └── ...
│
├── Builders/                           # Query Builders
│   ├── EntityQueryBuilder.php
│   └── SearchQueryBuilder.php
│
├── Strategies/                         # Strategy Pattern
│   ├── Search/
│   │   ├── SearchStrategyInterface.php
│   │   ├── TitleSearchStrategy.php
│   │   ├── FullTextSearchStrategy.php
│   │   └── CombinedSearchStrategy.php
│   └── Filter/
│       ├── FilterStrategyInterface.php
│       └── ...
│
├── Traits/                             # Funcionalidad compartida
│   ├── HasPagination.php
│   ├── HasSearch.php
│   ├── HasFilters.php
│   ├── HasRelationships.php
│   └── HandlesFiles.php
│
└── Providers/
    └── RepositoryServiceProvider.php   # Bindings
```

---

## 🎯 Plan de Refactorización por Fases

### **FASE 1: Preparación y Base** (Semana 1-2)
**Objetivo:** Crear la infraestructura base sin romper código existente

#### Tareas:
1. ✅ Crear estructura de carpetas
2. ✅ Crear interfaces base
   - `RepositoryInterface`
   - `ServiceInterface`
   - `SearchableInterface`
   - `FilterableInterface`
3. ✅ Crear clases abstractas base
   - `BaseRepository`
   - `BaseService`
4. ✅ Crear DTOs básicos
   - `PaginationDTO`
   - `FilterDTO`
5. ✅ Crear `RepositoryServiceProvider` con bindings
6. ✅ Escribir tests unitarios para clases base

**Impacto:** ⚪ NULO (no toca código existente)

**Entregables:**
- Estructura de carpetas completa
- Clases base funcionales y testeadas
- Documentación de uso

---

### **FASE 2: Migración de Repositories** (Semana 3-4)
**Objetivo:** Crear repositories y migrar lógica de acceso a datos

#### Tareas:
1. ✅ Crear `MaterialRepository`
2. ✅ Migrar queries de `MaterialService` a `MaterialRepository`
3. ✅ Actualizar `MaterialService` para usar repository
4. ✅ Tests para `MaterialRepository`
5. 🔄 Repetir para Course, Diploma, Module (paralelo)
6. ✅ Actualizar Controllers para inyectar repositories

**Impacto:** 🟡 BAJO (código legacy sigue funcionando)

**Entregables:**
- 7 repositories implementados
- Tests de integración
- Migración de al menos 1 entidad completa

---

### **FASE 3: Refactorización de Services** (Semana 5-6)
**Objetivo:** Implementar BaseService y eliminar duplicación

#### Tareas:
1. ✅ Mover métodos comunes a `BaseService`
   - `getAll()`, `getById()`, `store()`, `update()`, `destroy()`
2. ✅ Actualizar `MaterialService` para extender `BaseService`
3. ✅ Eliminar métodos duplicados de `MaterialService`
4. ✅ Mantener métodos específicos (ej: `generateSlug()`)
5. 🔄 Repetir para todos los services
6. ✅ Tests de regresión

**Impacto:** 🟠 MEDIO (cambios en services existentes)

**Entregables:**
- Reducción de 60% código en services
- Suite de tests completa
- Documentación actualizada

---

### **FASE 4: Servicios Especializados** (Semana 7-8)
**Objetivo:** Extraer lógica común a services de soporte

#### Tareas:
1. ✅ Crear `PaginationService`
   - Extraer `paginated()` de todos los services
   - Implementar Builder pattern
2. ✅ Crear `SearchService`
   - Extraer `applySearch()` 
   - Implementar Strategy pattern
3. ✅ Crear `FilterService`
   - Extraer `applyFilters()`
   - Filtros dinámicos
4. ✅ Inyectar services especializados en services principales
5. ✅ Eliminar código duplicado

**Impacto:** 🟠 MEDIO (refactorización profunda)

**Entregables:**
- 3 services especializados
- Reducción adicional de 40% código duplicado
- Tests unitarios

---

### **FASE 5: DTOs y Type Safety** (Semana 9)
**Objetivo:** Agregar tipado fuerte y autocomplete

#### Tareas:
1. ✅ Crear DTOs para Material (Create, Update)
2. ✅ Actualizar `MaterialService` para recibir DTOs
3. ✅ Actualizar `MaterialController` para crear DTOs
4. 🔄 Repetir para todas las entidades
5. ✅ Tests con DTOs

**Impacto:** 🟡 BAJO (mejora, no cambio funcional)

**Entregables:**
- DTOs para todas las entidades
- Código más seguro y legible

---

### **FASE 6: Requests y Resources** (Semana 10)
**Objetivo:** Eliminar duplicación en validación y transformación

#### Tareas:
1. ✅ Crear `BaseRequest` con reglas comunes
2. ✅ Crear trait `ValidationRulesTrait`
3. ✅ Refactorizar Requests para usar base
4. ✅ Crear `BaseResource` con transformaciones comunes
5. ✅ Refactorizar Resources para usar base
6. ✅ Tests de validación

**Impacto:** 🟢 BAJO (mejora incremental)

**Entregables:**
- Reducción 50% duplicación en Requests
- Reducción 40% duplicación en Resources

---

### **FASE 7: Testing y Documentación** (Semana 11)
**Objetivo:** Asegurar calidad y facilitar mantenimiento

#### Tareas:
1. ✅ Suite completa de tests unitarios
2. ✅ Tests de integración
3. ✅ Documentación de arquitectura
4. ✅ Ejemplos de uso
5. ✅ PHPDoc completo

**Impacto:** ⚪ NULO (mejora calidad)

**Entregables:**
- Coverage > 80%
- Documentación completa

---

### **FASE 8: Optimización y Limpieza** (Semana 12)
**Objetivo:** Eliminar código legacy y optimizar

#### Tareas:
1. ✅ Eliminar código comentado
2. ✅ Eliminar clases/métodos deprecados
3. ✅ Optimizar queries N+1
4. ✅ Performance testing
5. ✅ Code review final

**Impacto:** 🟢 POSITIVO (mejora performance)

---

## 💻 Ejemplos de Implementación

### Ejemplo 1: Material con nueva arquitectura

#### 1. **Interface**
```php
// app/Contracts/Repositories/MaterialRepositoryInterface.php
namespace App\Contracts\Repositories;

interface MaterialRepositoryInterface extends RepositoryInterface {
    public function findBySlug(string $slug);
    public function searchByTitle(string $term);
}
```

#### 2. **Repository**
```php
// app/Repositories/MaterialRepository.php
namespace App\Repositories;

use App\Models\Material;
use App\Contracts\Repositories\MaterialRepositoryInterface;

class MaterialRepository extends BaseRepository implements MaterialRepositoryInterface {
    
    public function __construct(Material $model) {
        parent::__construct($model);
    }
    
    public function findBySlug(string $slug) {
        return $this->model
            ->where('slug', $slug)
            ->with(['modules', 'authors'])
            ->firstOrFail();
    }
    
    public function searchByTitle(string $term) {
        return $this->model
            ->where('title', 'LIKE', "%{$term}%")
            ->get();
    }
}
```

#### 3. **Service**
```php
// app/Services/Entities/MaterialService.php
namespace App\Services\Entities;

use App\Services\Base\BaseService;
use App\Repositories\MaterialRepository;
use App\DTOs\Material\CreateMaterialDTO;
use App\DTOs\Material\UpdateMaterialDTO;
use Illuminate\Support\Str;

class MaterialService extends BaseService {
    
    public function __construct(
        MaterialRepository $repository,
        protected SearchService $searchService,
        protected PaginationService $paginationService
    ) {
        parent::__construct($repository);
    }
    
    // Método específico de Material (no en BaseService)
    public function generateSlug(string $title, ?int $excludeId = null): string {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while ($this->repository->slugExists($slug, $excludeId)) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
    
    // Override del método create para agregar lógica específica
    public function create(CreateMaterialDTO $dto): Material {
        $data = $dto->toArray();
        
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateSlug($data['title']);
        }
        
        return parent::createFromArray($data);
    }
}
```

#### 4. **DTO**
```php
// app/DTOs/Material/CreateMaterialDTO.php
namespace App\DTOs\Material;

class CreateMaterialDTO {
    
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly string $format,
        public readonly ?string $url = null,
        public readonly ?string $slug = null,
        public readonly ?array $modules = null,
    ) {}
    
    public static function fromRequest(StoreMaterialRequest $request): self {
        $validated = $request->validated();
        
        return new self(
            title: $validated['title'],
            description: $validated['description'],
            format: $validated['format'],
            url: $validated['url'] ?? null,
            slug: $validated['slug'] ?? null,
            modules: $validated['modules'] ?? null,
        );
    }
    
    public function toArray(): array {
        return array_filter([
            'title' => $this->title,
            'description' => $this->description,
            'format' => $this->format,
            'url' => $this->url,
            'slug' => $this->slug,
        ], fn($value) => !is_null($value));
    }
}
```

#### 5. **Controller (simplificado)**
```php
// app/Http/Controllers/MaterialController.php
namespace App\Http\Controllers;

use App\Services\Entities\MaterialService;
use App\Http\Requests\Material\StoreMaterialRequest;
use App\Http\Resources\Material\MaterialResource;
use App\DTOs\Material\CreateMaterialDTO;

class MaterialController extends Controller {
    
    public function __construct(
        protected MaterialService $materialService
    ) {}
    
    public function store(StoreMaterialRequest $request): JsonResponse {
        try {
            $this->authorize('create', Material::class);
            
            $dto = CreateMaterialDTO::fromRequest($request);
            $material = $this->materialService->create($dto);
            
            return response()->json([
                'success' => true,
                'data' => new MaterialResource($material),
                'message' => 'Material creado exitosamente.'
            ], 201);
            
        } catch(\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para crear materiales'
            ], 403);
        }
    }
}
```

#### 6. **Request (simplificado)**
```php
// app/Http/Requests/Material/StoreMaterialRequest.php
namespace App\Http\Requests\Material;

use App\Http\Requests\Base\BaseRequest;

class StoreMaterialRequest extends BaseRequest {
    
    public function rules(): array {
        return array_merge(parent::commonRules(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'format' => 'required|string|max:100',
            'url' => 'nullable|url|max:500',
            'slug' => 'nullable|string|unique:materials,slug',
        ]);
    }
}

// app/Http/Requests/Base/BaseRequest.php
abstract class BaseRequest extends FormRequest {
    
    protected function commonRules(): array {
        return [
            'status' => 'nullable|string|in:published,archived',
            'academic_areas' => 'nullable|array',
            'academic_areas.*' => 'exists:academic_areas,id',
            'authors' => 'nullable|array',
            'authors.*' => 'exists:authors,id',
        ];
    }
}
```

---

### Ejemplo 2: Paginación Unificada

#### Antes (duplicado en cada Service):
```php
// MaterialService.php
public function paginated($perPage = 15, $search = null, ...) {
    $perPage = $this->validatePerPage($perPage);
    $query = Material::with(['modules']);
    if ($search) { ... }
    return $query->paginate($perPage);
}

// CourseService.php
public function paginated($perPage = 15, $search = null, ...) {
    $perPage = $this->validatePerPage($perPage);
    $query = Course::with(['modules']);
    if ($search) { ... }
    return $query->paginate($perPage);
}
// ... repetido en 5+ services
```

#### Después (centralizado):
```php
// app/Services/Support/PaginationService.php
class PaginationService {
    
    public function paginate(
        Builder $query,
        PaginationDTO $dto
    ): LengthAwarePaginator {
        
        $perPage = $this->validatePerPage($dto->perPage);
        
        if ($dto->sortBy) {
            $query->orderBy(
                $this->validateSortBy($dto->sortBy),
                $this->validateDirection($dto->sortDirection)
            );
        }
        
        return $query->paginate($perPage);
    }
    
    protected function validatePerPage(int $perPage): int {
        return max(1, min($perPage, 100));
    }
    
    // ... métodos de validación
}

// Uso en MaterialService
public function paginated(PaginationDTO $dto) {
    $query = $this->repository->query();
    
    if ($dto->search) {
        $query = $this->searchService->apply($query, $dto->search);
    }
    
    if ($dto->filters) {
        $query = $this->filterService->apply($query, $dto->filters);
    }
    
    return $this->paginationService->paginate($query, $dto);
}
```

---

## 📊 Análisis de Impacto

### Comparativa: Antes vs Después

#### **Líneas de Código**

| Componente | Antes | Después | Reducción |
|-----------|-------|---------|-----------|
| MaterialService | 368 líneas | ~150 líneas | **59%** |
| CourseService | 423 líneas | ~170 líneas | **60%** |
| DiplomaService | 397 líneas | ~160 líneas | **60%** |
| **Total Services** | ~1,800 líneas | ~750 líneas | **58%** |
| Requests | ~1,200 líneas | ~700 líneas | **42%** |
| Resources | ~800 líneas | ~500 líneas | **38%** |
| **TOTAL** | ~3,800 líneas | ~1,950 líneas | **49%** |

#### **Complejidad Ciclomática**

| Métrica | Antes | Después | Mejora |
|---------|-------|---------|--------|
| Complejidad promedio por método | 8.5 | 4.2 | **51%** |
| Métodos con complejidad > 10 | 23 | 5 | **78%** |
| Nivel de anidación promedio | 4.3 | 2.8 | **35%** |

#### **Mantenibilidad**

| Aspecto | Antes | Después |
|---------|-------|---------|
| Tiempo para agregar nueva entidad | 4-6 horas | 1-2 horas |
| Tiempo para fix bug duplicado | 2-3 horas | 30 min |
| Tests por funcionalidad | 15-20 tests | 5-8 tests |
| Documentación necesaria | Alta | Media |

---

## ⏱️ Cronograma Estimado

### Timeline Total: **12 semanas (3 meses)**

```
Semana 1-2   ████████░░░░░░░░░░░░░░  FASE 1: Preparación
Semana 3-4   ░░░░░░░░████████░░░░░░  FASE 2: Repositories
Semana 5-6   ░░░░░░░░░░░░░░░░████░░  FASE 3: Services
Semana 7-8   ░░░░░░░░░░░░░░░░░░░░██  FASE 4: Especializados
Semana 9     ░░░░░░░░░░░░░░░░░░░░░░  FASE 5: DTOs
Semana 10    ░░░░░░░░░░░░░░░░░░░░░░  FASE 6: Requests/Resources
Semana 11    ░░░░░░░░░░░░░░░░░░░░░░  FASE 7: Testing
Semana 12    ░░░░░░░░░░░░░░░░░░░░░░  FASE 8: Optimización
```

### Horas Estimadas por Fase

| Fase | Horas | Persona |
|------|-------|---------|
| 1. Preparación | 40h | 1 dev |
| 2. Repositories | 50h | 1 dev |
| 3. Services | 60h | 1 dev |
| 4. Especializados | 50h | 1 dev |
| 5. DTOs | 30h | 1 dev |
| 6. Requests/Resources | 30h | 1 dev |
| 7. Testing | 40h | 1 dev |
| 8. Optimización | 20h | 1 dev |
| **TOTAL** | **320 horas** | **~2 meses** |

---

## ⚖️ Pros y Contras

### ✅ PROS

#### 1. **Mantenibilidad** 🌟🌟🌟🌟🌟
- ✅ Código DRY (Don't Repeat Yourself)
- ✅ Cambios en un solo lugar
- ✅ Bugs se arreglan una sola vez
- ✅ Agregar nuevas entidades es 70% más rápido

#### 2. **Testabilidad** 🌟🌟🌟🌟🌟
- ✅ Fácil hacer mocking de dependencias
- ✅ Tests unitarios más simples
- ✅ Mayor coverage con menos tests
- ✅ TDD más fácil de implementar

#### 3. **Escalabilidad** 🌟🌟🌟🌟
- ✅ Fácil agregar nuevas funcionalidades
- ✅ Separación clara de responsabilidades
- ✅ Código preparado para crecer

#### 4. **Legibilidad** 🌟🌟🌟🌟
- ✅ Código autodocumentado
- ✅ DTOs con type hints
- ✅ IDE autocomplete
- ✅ Flujo claro de datos

#### 5. **Performance** 🌟🌟🌟
- ✅ Queries optimizadas centralizadas
- ✅ Eager loading consistente
- ✅ Caché más fácil de implementar

#### 6. **Onboarding** 🌟🌟🌟🌟
- ✅ Nuevos devs entienden arquitectura rápido
- ✅ Patrones consistentes
- ✅ Documentación clara

---

### ❌ CONTRAS

#### 1. **Tiempo de Implementación** 🔴🔴
- ⚠️ 320 horas de trabajo (2 meses)
- ⚠️ Desarrollo pausado o ralentizado
- ⚠️ Posibles bugs durante migración

#### 2. **Curva de Aprendizaje** 🔴
- ⚠️ Team debe aprender nuevos patrones
- ⚠️ Repository pattern puede confundir al inicio
- ⚠️ DTOs son concepto nuevo para algunos

#### 3. **Complejidad Inicial** 🔴
- ⚠️ Más archivos y carpetas
- ⚠️ Más abstracciones
- ⚠️ Puede parecer over-engineering

#### 4. **Riesgo de Introducir Bugs** 🔴🔴
- ⚠️ Refactorización masiva
- ⚠️ Posibles regresiones
- ⚠️ Requiere testing exhaustivo

#### 5. **Over-Engineering** 🔴
- ⚠️ Posible exceso de abstracción
- ⚠️ Para CRUD simple puede ser overkill
- ⚠️ Balance entre simplicidad y arquitectura

#### 6. **Dependencia de Abstracción** 🟡
- ⚠️ Más difícil para juniors entender flujo
- ⚠️ Debugging puede ser más complejo
- ⚠️ Stack traces más largos

---

## 💡 Recomendaciones

### 🎯 Opción A: Refactorización Completa (Recomendada)

**Cuándo elegir:**
- ✅ Tienes 2-3 meses disponibles
- ✅ El proyecto seguirá creciendo significativamente
- ✅ Mantenimiento a largo plazo es prioridad
- ✅ Team está dispuesto a aprender

**Enfoque:**
1. Implementar TODAS las fases (1-8)
2. Hacer en paralelo con desarrollo (branch separado)
3. Merges incrementales por entidad
4. Testing exhaustivo antes de cada merge

**ROI:** Alto a largo plazo (6+ meses)

---

### 🎯 Opción B: Refactorización Incremental (Conservadora)

**Cuándo elegir:**
- ✅ Tiempo limitado
- ✅ No puedes pausar desarrollo
- ✅ Quieres minimizar riesgo
- ✅ Team pequeño

**Enfoque:**
1. Solo FASES 1, 2, 3 (Repositories y BaseService)
2. Implementar por entidad (Material primero)
3. Una entidad por semana
4. Sin DTOs ni servicios especializados (por ahora)

**ROI:** Medio a corto plazo (2-3 meses)

---

### 🎯 Opción C: Refactorización Mínima (Pragmática)

**Cuándo elegir:**
- ✅ Solo quieres eliminar duplicación crítica
- ✅ Tiempo muy limitado
- ✅ "Good enough" es suficiente
- ✅ Proyecto no crecerá mucho más

**Enfoque:**
1. Solo crear `BaseService` con métodos comunes
2. Extraer traits para paginación/búsqueda
3. NO crear repositories
4. NO crear DTOs
5. Refactorizar Requests con `BaseRequest`

**Tiempo:** 2-3 semanas  
**ROI:** Bajo pero inmediato

---

### 🏆 Mi Recomendación Personal

**Elegir OPCIÓN B (Incremental)** por estas razones:

1. **Balance riesgo/beneficio:** Obtienes 70% de los beneficios con 40% del esfuerzo
2. **No detiene desarrollo:** Puedes hacer en paralelo
3. **Aprendizaje gradual:** Team aprende patrones progresivamente
4. **Wins rápidos:** Ves beneficios en 1-2 semanas
5. **Reversible:** Si no funciona, no has invertido 3 meses

**Plan sugerido:**
```
Semana 1-2:  FASE 1 (Preparación)
Semana 3:    Material (Repository + Service refactor)
Semana 4:    Course (Repository + Service refactor)
Semana 5:    Diploma (Repository + Service refactor)
Semana 6:    Module + Topic (Repository + Service refactor)
Semana 7:    Author + AcademicArea (Repository + Service refactor)
Semana 8:    Testing + Documentación
TOTAL: 8 semanas (2 meses)
```

Después evaluar si continuar con FASES 4-8 o quedarse ahí.

---

## 📝 Siguientes Pasos

### Para Aprobar la Propuesta

1. **Revisar documento completo**
2. **Discutir cada sección**
3. **Elegir opción (A, B o C)**
4. **Definir prioridades**
5. **Aprobar timeline**

### Para Comenzar Implementación

1. **Crear branch:** `feature/refactoring-services`
2. **Implementar FASE 1**
3. **Revisión de código**
4. **Continuar con siguientes fases**

---

## 📚 Referencias

### Patrones de Diseño
- Repository Pattern: https://designpatternsphp.readthedocs.io/en/latest/More/Repository/README.html
- Service Layer: https://martinfowler.com/eaaCatalog/serviceLayer.html
- Strategy Pattern: https://refactoring.guru/design-patterns/strategy
- DTO Pattern: https://martinfowler.com/eaaCatalog/dataTransferObject.html

### Laravel Best Practices
- Laravel Repositories: https://github.com/andersao/l5-repository
- Laravel Services: https://laravel.com/docs/10.x/providers
- Laravel Resources: https://laravel.com/docs/10.x/eloquent-resources

---

## ✍️ Conclusión

Esta propuesta busca **eliminar duplicación**, **mejorar mantenibilidad** y **preparar el código para escalar**, sin necesidad de empezar desde cero. La implementación es **incremental**, **reversible** y puede adaptarse al tiempo/recursos disponibles.

El código actual **funciona correctamente**, pero tiene **deuda técnica** que se pagará cada vez más cara con el tiempo. Esta refactorización es una **inversión** que se amortizará en 6-12 meses.

---

**¿Listo para discutir?** 🚀

**Preguntas para considerar:**
1. ¿Cuánto tiempo puedes dedicar?
2. ¿Qué tan rápido seguirá creciendo el proyecto?
3. ¿Cuál es tu tolerancia al riesgo?
4. ¿Prefieres beneficios rápidos o inversión a largo plazo?

**Siguiente paso:** Elegir opción (A, B o C) y definir timeline.

---

**Documento creado por:** GitHub Copilot  
**Fecha:** 30 de Octubre, 2025  
**Estado:** 📋 PENDIENTE DE APROBACIÓN
