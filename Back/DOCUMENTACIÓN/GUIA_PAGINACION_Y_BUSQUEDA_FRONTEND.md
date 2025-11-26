# Guía Rápida: Paginación y Búsqueda Global - Frontend

## 1. Paginación (Diplomas, Cursos, Módulos)

### Endpoints
```
GET /api/diplomas/paginated  (Se puede buscar publicados, archivados o ambos)
GET /api/courses/paginated
GET /api/modules/paginated
GET /api/diplomas/archived  (archivados, sin paginación)
GET /api/diplomas           (publicados, sin paginación)

GET /api/courses/archived   (sin paginación)
GET /api/courses   (sin paginación)
GET /api/modules/archived   (sin paginación)
GET /api/modules   (sin paginación)
```

### Parámetros Comunes

| Parámetro | Tipo | Descripción | Ejemplo |
|-----------|------|-------------|---------|
| `per_page` | integer | Elementos por página (5-100) | `15` |
| `page` | integer | Número de página | `1` |
| `search` | string | Búsqueda de texto | `"desarrollo"` |
| `sort_by` | string | Campo para ordenar | `created_at`, `title` |
| `sort_direction` | string | Dirección del orden | `asc`, `desc` |
| `status` | string | Estado de publicación | `published`, `archived` |

### Filtros Específicos

**Diplomas y Cursos:**
- `academic_areas`: IDs separados por coma (`"1,2,3"`)
- `topics`: IDs separados por coma (`"1,5"`)
- `start_date`, `start_date_from`, `start_date_to`: Fechas de inicio
- `creation_date`, `creation_date_from`, `creation_date_to`: Fechas de creación
- `duration`: Duración exacta

**Módulos:**
- `academic_area_id`: ID de área académica
- `topic_id`: ID de tema
- `author_id`: ID de autor
- `date_from`, `date_to`: Rango de fechas

### Respuesta
```json
{
  "success": true,
  "data": {
    "data": [...],
    "meta": {
      "current_page": 1,
      "per_page": 15,
      "total": 26,
      "last_page": 2,
      "from": 1,
      "to": 15
    },
    "links": { "first": "...", "last": "...", "prev": null, "next": "..." }
  }
}
```

### Ejemplos de URLs

```bash
# Paginado simple
GET /api/diplomas/paginated?per_page=15

# Con búsqueda
GET /api/diplomas/paginated?search=desarrollo&per_page=10

# Solo archivados
GET /api/diplomas/paginated?status=archived&per_page=15
GET /api/diplomas/archived

# Filtros múltiples
GET /api/diplomas/paginated?status=published&academic_areas=1,3,5&topics=2,7&per_page=20&sort_by=created_at&sort_direction=desc

# Búsqueda + status + ordenamiento
GET /api/courses/paginated?search=digital&status=published&sort_by=title&sort_direction=asc

# Filtros por fecha
GET /api/diplomas/paginated?creation_date_from=2024-01-01&creation_date_to=2024-12-31&status=published
```

---

## 2. Búsqueda Global

### Endpoints
```
GET /api/search        # Búsqueda completa con paginación
GET /api/search/quick  # Búsqueda rápida para autocomplete
```

### Búsqueda Completa - Parámetros

| Parámetro | Tipo | Requerido | Descripción | Valores |
|-----------|------|-----------|-------------|---------|
| `query` | string | Sí | Texto a buscar (min: 2 caracteres) | `"desarrollo"` |
| `entity_type` | string | No | Filtrar por tipo | `diplomas`, `courses`, `modules`, `materials` |
| `search_type` | string | No | Tipo de búsqueda | `title`, `full_text`, `combined` |
| `page` | integer | No | Número de página | `1` |
| `per_page` | integer | No | Resultados por página (5-50) | `15` |
| `status` | string | No | Estado | `published`, `archived` |
| `academic_area_id` | integer | No | Filtrar por área académica | `1` |
| `topic_id` | integer | No | Filtrar por tema | `5` |
| `author_id` | integer | No | Filtrar por autor | `3` |

### Búsqueda Completa - Respuesta
```json
{
  "success": true,
  "query": "desarrollo",
  "entity_type": null,
  "results": [...],
  "pagination": {
    "current_page": 1,
    "per_page": 15,
    "total": 45,
    "last_page": 3,
    "has_next_page": true,
    "has_prev_page": false
  },
  "summary": {
    "total_count": 45,
    "diplomas_count": 12,
    "courses_count": 18,
    "modules_count": 15,
    "materials_count": 0
  },
  "performance": {
    "execution_time_ms": 156,
    "cache_used": false
  }
}
```

### Búsqueda Rápida - Parámetros

| Parámetro | Tipo | Requerido | Descripción |
|-----------|------|-----------|-------------|
| `query` | string | Sí | Texto a buscar (min: 1 carácter) |
| `limit` | integer | No | Máximo de resultados (1-20, default: 8) |

### Búsqueda Rápida - Respuesta
```json
{
  "success": true,
  "query": "desa",
  "total": 5,
  "results": [
    {
      "id": 1,
      "title": "Diplomado en Desarrollo Web Full Stack",
      "type": "diploma",
      "type_label": "Diploma",
      "url": "/diplomas/1"
    }
  ]
}
```

### Ejemplos de URLs

```bash
# Búsqueda simple
GET /api/search?query=desarrollo

# Búsqueda filtrada por tipo
GET /api/search?query=digital&entity_type=diplomas&per_page=20

# Búsqueda con filtros adicionales
GET /api/search?query=programación&entity_type=diplomas&status=published&academic_area_id=7

# Autocomplete
GET /api/search/quick?query=des&limit=5

# Búsqueda solo en títulos
GET /api/search?query=blockchain&search_type=title
```

---

## 3. Notas Importantes

## 3. Notas Importantes

### Status
- `published`: Contenido visible y activo
- `archived`: Contenido archivado
- **Sin status**: Devuelve **tanto publicados como archivados** (aplica para diplomas, cursos y módulos)

### Búsqueda
- Insensible a mayúsculas/minúsculas y tildes
- Busca en: título, descripción, requisitos, notas, etc.
- Resultados ordenados por relevancia

### Performance
- Usar `per_page` pequeño (10-15) para cargas rápidas
- `/search/quick` optimizado para autocomplete
- Búsqueda global usa caché cuando está disponible

---

**Última actualización:** Octubre 2025
