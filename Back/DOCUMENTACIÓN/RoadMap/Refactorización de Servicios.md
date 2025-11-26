# RoadMap Refactor Servicios (Opción A)

Estado: En curso
Alcance: Diplomas, Cursos, Módulos, Materiales, Versiones
No tocar: Sistema de seguridad (JWT, middlewares, rutas auth)

Foco: Diplomas, Cursos, Módulos, Materiales (y Versiones cuando toque). No se tocan controladores ni rutas hasta que confirmes cada fase. Seguridad no se modifica.

## Objetivos
- Interfaces y DI para todos los servicios
- Reducir código repetido (filtros/orden/paginación)
- Validación con FormRequest, salida con Resources
- Menos SQL manual; servicios testeables

## Fases y entregables

- Fase 1: Contratos e inyección
  - [ ] Crear interfaces: Diploma/Course/Module/Material/Version
  - [ ] Implementar interfaces en servicios actuales
  - [ ] Bindings en AppServiceProvider
  - Criterio: el API funciona igual; controladores compilan sin cambios

- Fase 2: BaseService (DRY)
  - [ ] Crear BaseService con applyCommonFilters + paginate
  - [ ] Hacer que servicios extiendan BaseService
  - Criterio: filtros q/status/sort/with y paginación centralizados

- Fase 3: FormRequest por entidad
  - [ ] Store/Update Request (Diploma/Course/Module/Material)
  - [ ] Controladores usan $request->validated()
  - Criterio: 422 consistente; servicios más limpios

- Fase 4: Resources por entidad
  - [ ] XResource para show/store/update y collection para index/list
  - [ ] whenLoaded para relaciones
  - Criterio: JSON uniforme, control de relaciones

- Fase 5: Sanitización de SQL en servicios
  - [ ] VersionService: encapsular DB::table en métodos internos
  - [ ] Otros servicios: preferir Eloquent y scopes
  - Criterio: menos acoplamiento a SQL

- Fase 6: Repos ligeros (si es necesario)
  - [ ] VersionRepository + EloquentVersionRepository
  - [ ] Reemplazo gradual en VersionService
  - Criterio: servicios testeables con repos/mock

- Fase 7: Tests y Docs
  - [ ] Tests de smoke por entidad
  - [ ] Documentación de filtros y contratos
  - Criterio: test verde; docs actualizadas

## Guía de implementación técnica

- Interfaces en `app/Services/Contracts/`
- BaseService en `app/Services/BaseService.php`
- Requests en `app/Http/Requests/{Entidad}/`
- Resources en `app/Http/Resources/`
- (Opcional) Repos en `app/Infrastructure/Persistence/...` y contratos en `app/Domain/Repositories/`

## Estándares de filtros (aplicados por BaseService)
- q: texto; busca por title/description (ILIKE/LOWER LIKE según driver)
- status: published|draft|archived (si aplica)
- with[]: relaciones a cargar (authors, academicAreas, topic, etc.)
- sort: columna opcional con prefijo - para descendente (ej: -created_at)
- per_page: 5–50

## Plan de pruebas
- Por entidad (Diploma/Course/Module/Material):
  - [ ] GET /api/{entity} (index con filtros)
  - [ ] GET /api/{entity}/{id}
  - [ ] POST /api/{entity}
  - [ ] PUT /api/{entity}/{id}
  - [ ] DELETE /api/{entity}/{id}

## Riesgos y mitigación
- Riesgo: Cambios no intencionales en filtros
  - Mitigación: snapshot de respuestas antes/después
- Riesgo: Tipos no compatibles en Resources
  - Mitigación: usar whenLoaded y defaults
- Riesgo: Servicios fuertemente acoplados a SQL
  - Mitigación: Fase 5 para encapsular consultas

## Criterio final de éxito
- +30% menos líneas repetidas en servicios
- Servicios con interfaces y DI funcionando
- Respuestas y validaciones consistentes
- Seguridad intacta y endpoints estables