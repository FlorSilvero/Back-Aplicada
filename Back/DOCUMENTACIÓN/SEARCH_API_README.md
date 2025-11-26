# API de Búsqueda Global - Documentación para Frontend

## Resumen Ejecutivo

Este documento explica cómo integrar los endpoints de búsqueda global en el frontend. Solo hay **2 endpoints activos** (el de cache está comentado).

**URLs Base:** 
- `GET /api/search` - Búsqueda completa con paginación
- `GET /api/search/quick` - Búsqueda rápida para autocomplete

## Endpoint 1: Búsqueda Completa

**URL:** `GET /api/search`

### Parámetros (Query String)

| Parámetro | Tipo | Requerido | Descripción |
|-----------|------|-----------|-------------|
| `query` | string | ✅ **SÍ** | Término de búsqueda. Min: 2 caracteres, Max: 255 |
| `page` | integer | ❌ No | Página actual (default: 1, min: 1) |
| `per_page` | integer | ❌ No | Resultados por página (default: 15, min: 5, max: 50) |
| `entity_type` | string | ❌ No | Filtrar por tipo: `diplomas`, `courses`, `modules`, `materials` |
| `cache` | boolean | ❌ No | Usar caché (default: true) |

### Ejemplo JavaScript (Fetch)

```javascript
// Búsqueda básica
const searchTerm = 'desarrollo web';
const response = await fetch(`/api/search?query=${encodeURIComponent(searchTerm)}`);
const data = await response.json();

// Búsqueda con filtros
const filteredSearch = await fetch(`/api/search?query=${encodeURIComponent('python')}&entity_type=courses&page=1&per_page=10`);
const filteredData = await filteredSearch.json();
```

### Estructura de Respuesta Completa

```json
{
  "success": true,
  "query": "frontend",
  "normalized_query": "frontend", 
  "entity_type": null,
  "results": [
    {
      "id": 6,
      "type": "module",
      "title": "Desarrollo Web Frontend",
      "description": "Crea interfaces web modernas y responsivas...",
      "created_at": "2025-10-10 19:12:52",
      "rank": "0.6079271",
      "title_priority": 1,
      "foto": null
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 15,
    "total": 2,
    "last_page": 1,
    "from": 1,
    "to": 2,
    "has_next_page": false,
    "has_prev_page": false,
    "next_page_url": null,
    "prev_page_url": null
  },
  "summary": {
    "diplomas_count": 1,
    "courses_count": 0,
    "modules_count": 1, 
    "materials_count": 0
  },
  "performance": {
    "total_found": 2,
    "search_type": "tsvector_fulltext"
  },
  "message": "Search completed successfully using tsvector_fulltext"
}
```

### Campos por Tipo de Entidad

**Todos los tipos incluyen:** `id`, `type`, `title`, `description`, `created_at`, `rank`, `title_priority`

**Campos adicionales específicos:**

- **Diplomas y Cursos:** `duration` (duración), `foto` (URL de imagen)
- **Módulos:** `foto` (URL de imagen)  
- **Materiales:** `format` (formato del archivo), `url_resource` (URL del recurso)

## Endpoint 2: Búsqueda Rápida (Autocomplete)

**URL:** `GET /api/search/quick`

### Parámetros

| Parámetro | Tipo | Requerido | Descripción |
|-----------|------|-----------|-------------|
| `query` | string | ✅ **SÍ** | Término de búsqueda. Min: 1 carácter, Max: 255 |
| `limit` | integer | ❌ No | Máximo resultados (default: 8, max: 20) |

### Ejemplo JavaScript

```javascript
// Autocomplete con debounce
let debounceTimer;
function handleSearch(inputValue) {
  clearTimeout(debounceTimer);
  debounceTimer = setTimeout(async () => {
    if (inputValue.length >= 1) {
      const response = await fetch(`/api/search/quick?query=${encodeURIComponent(inputValue)}&limit=8`);
      const data = await response.json();
      displayResults(data.results);
    }
  }, 300);
}
```

### Respuesta de Búsqueda Rápida

```json
{
  "success": true,
  "query": "web",
  "total": 4,
  "results": [
    {
      "id": 6,
      "title": "Desarrollo Web Frontend",
      "type": "module",
      "type_label": "Módulo", 
      "url": "/modules/6",
      "created_at": "2025-10-10 19:12:52"
    }
  ],
  "search_type": "tsvector_quick",
  "message": "Quick search completed using tsvector_quick"
}
```

## Manejo de Errores

### Error 422 (Validación)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "query": ["The query field is required."]
  }
}
```

### Error 500 (Servidor)
```json
{
  "success": false,
  "message": "Error performing search: [detalle del error]",
  "error_type": "search_error"
}
```

## Mejores Prácticas para Frontend

### 1. Encoding de URLs
```javascript
// ✅ CORRECTO
const query = encodeURIComponent('programación & diseño');
const url = `/api/search?query=${query}`;

// ❌ INCORRECTO  
const badUrl = `/api/search?query=programación & diseño`;
```

### 2. Debounce para Autocomplete
```javascript
// Implementación con debounce de 300ms
function createDebouncedSearch(delay = 300) {
  let timeoutId;
  return function(searchTerm, callback) {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => callback(searchTerm), delay);
  };
}
```

### 3. Manejo de Estados
```javascript
const [searchState, setSearchState] = useState({
  loading: false,
  results: [],
  error: null,
  hasMore: false
});

async function performSearch(query, page = 1) {
  setSearchState(prev => ({ ...prev, loading: true, error: null }));
  
  try {
    const response = await fetch(`/api/search?query=${encodeURIComponent(query)}&page=${page}`);
    const data = await response.json();
    
    if (data.success) {
      setSearchState({
        loading: false,
        results: data.results,
        error: null,
        hasMore: data.pagination.has_next_page
      });
    } else {
      throw new Error(data.message);
    }
  } catch (error) {
    setSearchState(prev => ({
      ...prev,
      loading: false,
      error: error.message
    }));
  }
}
```

## Información Técnica del Backend

### Motor de Búsqueda
- **Tecnología:** PostgreSQL con extensión `tsvector` y `unaccent`
- **Normalización:** Eliminación automática de acentos y caracteres especiales
- **Ranking:** Los resultados se ordenan por relevancia usando `ts_rank()`
- **Fallback:** Si falla tsvector, usa búsqueda `ILIKE` (campo `search_type: 'like_fallback'`)

### Caché
- **Duración:** 5 minutos para búsqueda completa, 1 minuto para búsqueda rápida
- **Clave:** Basada en MD5 del query + parámetros
- **Control:** Usar `cache=false` para saltarse la caché

## Ejemplos PowerShell para Pruebas

```powershell
# Búsqueda básica
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/search?query=python" -Method Get

# Búsqueda con filtro por tipo
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/search?query=web&entity_type=modules" -Method Get

# Autocomplete
Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/search/quick?query=prog&limit=5" -Method Get
```

## Notas Importantes

1. **Endpoint de Cache Deshabilitado:** `DELETE /api/search/cache` está comentado en las rutas y no está disponible.

2. **Tipos de Búsqueda:** Observa el campo `search_type` en la respuesta:
   - `tsvector_fulltext`: Búsqueda completa exitosa
   - `tsvector_quick`: Búsqueda rápida exitosa  
   - `like_fallback`: Búsqueda de respaldo (menos precisa)

3. **URLs de Navegación:** El backend agrega automáticamente `next_page_url` y `prev_page_url` cuando hay paginación.

4. **Límites:** Respeta los límites de caracteres y paginación para evitar errores de validación.

---
*Documentación generada basada en el análisis del código fuente: routes/api.php, GlobalSearchController.php y AdvancedSearchService.php*