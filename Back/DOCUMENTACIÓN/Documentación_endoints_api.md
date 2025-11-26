# Documentación de Endpoints de la API

## Introducción
Esta documentación describe los endpoints disponibles en la API para la gestión académica completa. Proporciona detalles sobre cómo interactuar con cada endpoint, los métodos HTTP utilizados, los parámetros requeridos y ejemplos de solicitudes y respuestas.

> 🔥 **ACTUALIZADO**: **Sistema de Versionado Centralizado** para **Diplomas, Cursos y Módulos**  
> 📖 **Documentación Completa**: [`VERSIONS_API_DOCUMENTATION.md`](./VERSIONS_API_DOCUMENTATION.md)  
> ⚡ **Nuevas Características**: 
> - ❌ **Campos `version` eliminados** de tablas principales (diplomas, courses, modules)
> - ✅ **Gestión centralizada** en tabla `versions` polimórfica
> - 🔢 **Numeración automática** de versiones (1.0 → 1.1 → 1.1.1)
> - 🌳 **Árbol genealógico** completo de versiones
> - 📊 **API optimizada** mostrando solo últimas versiones

---

## Índice
- [📚 Endpoints - MATERIALS](#-endpoints---materials)
- [🎓 Endpoints - DIPLOMAS](#-endpoints---diplomas)
- [🏫 Endpoints - ACADEMIC AREAS](#-endpoints---academic-areas)
- [🧩 Endpoints - TOPICS](#-endpoints---topics)
- [✍️ Endpoints - AUTHORS](#️-endpoints---authors)
- [📖 Endpoints - MODULES](#-endpoints---modules)
- [📚 Endpoints - COURSES](#-endpoints---courses)
- [📄 **ENDPOINTS DE PAGINACIÓN**](#-endpoints-de-paginación)
  - [🎓 Paginación - DIPLOMAS](#-endpoint-de-paginación---diplomas)
  - [📚 Paginación - CURSOS](#-endpoint-de-paginación---cursos)
  - [📖 Paginación - MÓDULOS](#-endpoint-de-paginación---módulos)
  - [📄 Paginación - MATERIALES](#-endpoint-de-paginación---materiales)
- [� **ENDPOINTS DE BÚSQUEDA GLOBAL**](#-endpoints-de-búsqueda-global)
- [�🔧 Manejo de Archivos (Fotos)](#-manejo-de-archivos-fotos)

---

## 📚 Endpoints - MATERIALS

### 1. Obtener todos los materiales
- **URL**: `/api/materials`
- **Método**: `GET`
- **Descripción**: Devuelve una lista de todos los materiales disponibles.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (array): Lista de materiales.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Material 1",
      "description": "Descripción del material 1",
      "format": "PDF",
      "url": "https://example.com/material1.pdf",
      "slug": "material-1"
    }
  ],
  "message": "Materials retrieved successfully"
}
```

---

### 2. Crear un nuevo material
- **URL**: `/api/materials`
- **Método**: `POST`
- **Descripción**: Crea un nuevo material.
- **Lo que el front debe enviar**:
  - `title` (string, requerido): Título del material.
  - `description` (string, requerido): Descripción del material.
  - `format` (string, requerido): Formato del material (e.g., PDF, Video).
  - `url` (string, opcional): URL del material.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del material creado.
  - `message` (string): Mensaje descriptivo.
- **Ejemplo de solicitud**:
```json
{
  "title": "Nuevo Material",
  "description": "Descripción del nuevo material",
  "format": "PDF",
  "url": "https://example.com/nuevo-material.pdf"
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 2,
    "title": "Nuevo Material",
    "description": "Descripción del nuevo material",
    "format": "PDF",
    "url": "https://example.com/nuevo-material.pdf",
    "slug": "nuevo-material"
  },
  "message": "Material creado exitosamente."
}
```

---

### 3. Obtener un material específico
- **URL**: `/api/materials/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los detalles de un material específico.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del material solicitado.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Material 1",
    "description": "Descripción del material 1",
    "format": "PDF",
    "url": "https://example.com/material1.pdf",
    "slug": "material-1"
  },
  "message": "Material retrieved successfully"
}
```

---

### 4. Actualizar un material
- **URL**: `/api/materials/{id}`
- **Método**: `PUT` o `PATCH`
- **Descripción**: Actualiza los detalles de un material existente.
- **Lo que el front debe enviar**:
  - `title` (string, requerido): Título actualizado.
  - `description` (string, requerido): Descripción actualizada.
  - `format` (string, requerido): Formato actualizado.
  - `url` (string, opcional): URL actualizada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del material actualizado.
  - `message` (string): Mensaje descriptivo.
- **Ejemplo de solicitud**:
```json
{
  "title": "Material Actualizado",
  "description": "Descripción actualizada",
  "format": "Video",
  "url": "https://example.com/material-actualizado.mp4"
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Material Actualizado",
    "description": "Descripción actualizada",
    "format": "Video",
    "url": "https://example.com/material-actualizado.mp4",
    "slug": "material-actualizado"
  },
  "message": "Material actualizado exitosamente."
}
```

---

### 5. Eliminar un material
- **URL**: `/api/materials/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un material existente.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "message": "Material eliminado exitosamente."
}
```

---

## 🎓 Endpoints - DIPLOMAS

### 1. Obtener todos los diplomas
- **URL**: `/api/diplomas`
- **Método**: `GET`
- **Descripción**: Devuelve una lista de todos los diplomas con sus relaciones cargadas.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (array): Lista de diplomas con relaciones.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "version": "1.0",
      "title": "Diploma en Programación",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "duration": "6 meses",
      "description": "Diploma completo en programación",
      "enrollment_requirements": "Conocimientos básicos",
      "certification_requirements": "Completar todos los módulos",
      "notes": "Incluye certificado",
      "foto": "http://127.0.0.1:8000/storage/uploads/diploma.jpg",
      "topic": {
        "id": 1,
        "name": "Programación"
      },
      "academic_areas": [
        {
          "id": 1,
          "name": "Informática"
        }
      ],
      "authors": [
        {
          "id": 1,
          "name": "Juan",
          "lastname": "Pérez"
        }
      ],
      "courses": [],
      "modules": [],
      "materials": [],
      "created_at": "2025-09-05T20:00:00.000000Z",
      "updated_at": "2025-09-05T20:00:00.000000Z"
    }
  ],
  "message": "Diplomas retrieved successfully"
}
```

---

### 2. Obtener datos para crear diploma
- **URL**: `/api/diplomas/create`
- **Método**: `GET`
- **Descripción**: Devuelve todos los datos necesarios para llenar formularios de creación (academic_areas, topics, authors, etc.).
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Objeto con todas las opciones disponibles.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "academic_areas": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Matemáticas"}
    ],
    "topics": [
      {"id": 1, "name": "Programación"},
      {"id": 2, "name": "Algoritmos"}
    ],
    "authors": [
      {"id": 1, "name": "Juan", "lastname": "Pérez"},
      {"id": 2, "name": "María", "lastname": "García"}
    ],
    "courses": [
      {"id": 1, "title": "Curso Básico", "description": "Introducción"},
      {"id": 2, "title": "Curso Avanzado", "description": "Nivel avanzado"}
    ],
    "modules": [
      {"id": 1, "title": "Módulo 1", "description": "Fundamentos"},
      {"id": 2, "title": "Módulo 2", "description": "Prácticas"}
    ],
    "materials": [
      {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
      {"id": 2, "title": "Material 2", "format": "Video", "url": "https://example.com/video.mp4"}
    ]
  },
  "message": "Form data retrieved successfully"
}
```

---

### 3. Crear un nuevo diploma
- **URL**: `/api/diplomas`
- **Método**: `POST`
- **Content-Type**: `multipart/form-data` (si incluye foto) o `application/json`
- **Descripción**: Crea un nuevo diploma con sus relaciones.
- **Lo que el front debe enviar**:
  - `version` (string, requerido): Versión del diploma.
  - `title` (string, requerido): Título del diploma.
  - `creation_date` (date, requerido): Fecha de creación.
  - `duration` (string, requerido): Duración del diploma.
  - `description` (string, requerido): Descripción del diploma.
  - `enrollment_requirements` (string, requerido): Requisitos de inscripción.
  - `certification_requirements` (string, requerido): Requisitos de certificación.
  - `notes` (string, opcional): Notas adicionales.
  - `foto` (file, opcional): Archivo de imagen (jpeg, png, jpg, máx 10MB).
  - `academic_areas` (array, opcional): Array de IDs de áreas académicas.
  - `topics` (array, opcional): Array de IDs de topics.
  - `authors` (array, opcional): Array de IDs de autores.
  - `courses` (array, opcional): Array de IDs de cursos.
  - `modules` (array, opcional): Array de IDs de módulos.
  - `materials` (array, opcional): Array de IDs de materiales.
- **Ejemplo de solicitud JSON**:
```json
{
  "version": "1.0",
  "title": "Diploma en Programación Web",
  "creation_date": "2025-01-15",
  "duration": "8 meses",
  "description": "Diploma completo en desarrollo web moderno",
  "enrollment_requirements": "Conocimientos básicos de HTML/CSS",
  "certification_requirements": "Completar proyecto final",
  "notes": "Incluye prácticas laborales",
  "academic_areas": [1, 2],
  "topics": [1],
  "authors": [1, 2],
  "courses": [1],
  "modules": [1, 2],
  "materials": [1]
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 2,
    "version": "1.0",
    "title": "Diploma en Programación Web",
    "creation_date": "2025-01-15T00:00:00.000000Z",
    "duration": "8 meses",
    "description": "Diploma completo en desarrollo web moderno",
    "enrollment_requirements": "Conocimientos básicos de HTML/CSS",
    "certification_requirements": "Completar proyecto final",
    "notes": "Incluye prácticas laborales",
    "foto": null,
    "topic": {
      "id": 1,
      "name": "Programación"
    },
    "academic_areas": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Matemáticas"}
    ],
    "authors": [
      {"id": 1, "name": "Juan", "lastname": "Pérez"},
      {"id": 2, "name": "María", "lastname": "García"}
    ],
    "courses": [
      {"id": 1, "title": "Curso Básico", "description": "Introducción"}
    ],
    "modules": [
      {"id": 1, "title": "Módulo 1", "description": "Fundamentos"},
      {"id": 2, "title": "Módulo 2", "description": "Prácticas"}
    ],
    "materials": [
      {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"}
    ],
    "created_at": "2025-09-05T23:45:00.000000Z",
    "updated_at": "2025-09-05T23:45:00.000000Z"
  },
  "message": "Diploma creado exitosamente."
}
```

---

### 4. Obtener un diploma específico
- **URL**: `/api/diplomas/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los detalles de un diploma específico con todas sus relaciones.
- **Lo que el front debe enviar**: Nada.
- **Respuesta de ejemplo**: Igual al formato del endpoint de creación.

---

### 5. Obtener datos para editar diploma
- **URL**: `/api/diplomas/{id}/edit`
- **Método**: `GET`
- **Descripción**: Devuelve el diploma específico Y todos los datos disponibles para edición.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `diploma`: Datos actuales del diploma con relaciones.
  - `available_data`: Todas las opciones disponibles para seleccionar.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "diploma": {
      "id": 1,
      "version": "1.0",
      "title": "Diploma actual",
      // ... resto de datos del diploma
      "academic_areas": [{"id": 1, "name": "Informática"}],
      "authors": [{"id": 1, "name": "Juan", "lastname": "Pérez"}]
    },
    "available_data": {
      "academic_areas": [
        {"id": 1, "name": "Informática"},
        {"id": 2, "name": "Matemáticas"},
        {"id": 3, "name": "Física"}
      ],
      "topics": [
        {"id": 1, "name": "Programación"},
        {"id": 2, "name": "Algoritmos"}
      ],
      // ... resto de opciones disponibles
    }
  },
  "message": "Edit data retrieved successfully"
}
```

---

### 6. Actualizar un diploma
- **URL**: `/api/diplomas/{id}`
- **Método**: `PUT` o `PATCH`
- **Content-Type**: `multipart/form-data` (si incluye foto) o `application/json`
- **Descripción**: Actualiza un diploma existente y sus relaciones.
- **Lo que el front debe enviar**: Los mismos campos que en la creación.
- **Importante**: 
  - Si envías un array vacío `[]` para una relación, se eliminan todas las relaciones de ese tipo.
  - Si no envías el campo de relación, se mantienen las relaciones existentes.
  - Si envías IDs nuevos, se reemplazan completamente las relaciones existentes.

**Ejemplo para eliminar todas las áreas académicas pero mantener autores**:
```json
{
  "version": "1.1",
  "title": "Diploma Actualizado",
  "creation_date": "2025-01-15",
  "duration": "10 meses",
  "description": "Descripción actualizada",
  "enrollment_requirements": "Nuevos requisitos",
  "certification_requirements": "Nuevos requisitos de certificación",
  "academic_areas": [],
  "authors": [2, 3]
}
```

---

### 7. Eliminar un diploma
- **URL**: `/api/diplomas/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un diploma y su foto asociada (si existe).
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
```json
{
  "success": true,
  "message": "Diploma eliminado exitosamente."
}
```

---

## 📖 Endpoints - MODULES

> ⚡ **IMPORTANTE**: Los módulos también usan el **Sistema de Versionado Jerárquico**. 
> Ver documentación completa en: [`VERSIONS_API_DOCUMENTATION.md`](./VERSIONS_API_DOCUMENTATION.md)

### Características del Sistema de Versiones para Módulos:
- **Versiones Hoja**: Solo se muestran las últimas versiones (sin hijos) en listados
- **Numeración Automática**: Sistema automático de versionado (1.0 → 1.1 → 1.1.1)
- **Campo Topics**: Relación `belongsToMany` con `Topic` (plural, muchos a muchos)
- **Diferencia con Cursos**: NO incluyen `enrollment_requirements` ni `certification_requirements`

### 1. Obtener todos los módulos (últimas versiones)
- **URL**: `/api/modules`
- **Método**: `GET`
- **Descripción**: Devuelve solo las **versiones hoja** (últimas versiones) de cada módulo con sus relaciones cargadas.
- **Sistema de Versiones**: Utiliza `VersionService::getLatestVersion()` para mostrar únicamente módulos que no tienen versiones hijas.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (array): Lista de módulos (solo últimas versiones) con relaciones.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "version_number": "1.0",
      "version_status": "published",
      "title": "Módulo de React Hooks",
      "introduction": "Aprende hooks en React",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "description": "Domina los hooks de React desde cero",
      "contenido": "useState, useEffect, useContext, custom hooks...",
      "notes": "Incluye ejercicios paso a paso",
      "foto": "http://127.0.0.1:8000/storage/uploads/module.jpg",
      "academic_areas": [
        {
          "id": 1,
          "name": "Informática"
        }
      ],
      "topics": [
        {
          "id": 1,
          "name": "Programación Web"
        },
        {
          "id": 2,
          "name": "Frontend"
        }
      ],
      "authors": [
        {
          "id": 1,
          "name": "Juan",
          "last_name": "Pérez",
          "email": "juan@example.com"
        }
      ],
      "materials": [
        {
          "id": 1,
          "title": "Guía de Hooks React",
          "format": "PDF",
          "url": "https://example.com/hooks-guide.pdf"
        }
      ],
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "message": "Modules retrieved successfully"
}
```

---

### 2. Obtener datos para crear módulo
- **URL**: `/api/modules/create`
- **Método**: `GET`
- **Descripción**: Devuelve todos los datos necesarios para llenar formularios de creación.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Objeto con todas las opciones disponibles.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "academic_areas": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Matemáticas"}
    ],
    "topics": [
      {"id": 1, "name": "Programación"},
      {"id": 2, "name": "Algoritmos"}
    ],
    "authors": [
      {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"},
      {"id": 2, "name": "María", "last_name": "García", "email": "maria@example.com"}
    ],
    "materials": [
      {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
      {"id": 2, "title": "Material 2", "format": "Video", "url": "https://example.com/video.mp4"}
    ]
  },
  "message": "Create form data retrieved successfully"
}
```

---

### 3. Crear un nuevo módulo (con sistema de versiones)
- **URL**: `/api/modules`
- **Método**: `POST`
- **Content-Type**: `multipart/form-data` (si incluye foto) o `application/json`
- **Descripción**: Crea un nuevo módulo. Puede ser **versión base** (primera) o **versión derivada** (hijo).

#### **Campos para Versión Base (primera versión):**
- **Lo que el front debe enviar**:
  - `title` (string, requerido): Título del módulo.
  - `creation_date` (date, requerido): Fecha de creación.
  - `description` (string, requerido): Descripción del módulo.
  - `introduction` (string, opcional): Introducción breve.
  - `contenido` (string, opcional): Contenido detallado del módulo.
  - `notes` (string, opcional): Notas adicionales.
  - `foto` (file, opcional): Archivo de imagen (jpeg, png, jpg, máx 2MB).
  - `academic_areas` (array, opcional): Array de IDs de áreas académicas.
  - `topics` (array, opcional): Array de IDs de topics (relación M:M).
  - `authors` (array, opcional): Array de IDs de autores.
  - `materials` (array, opcional): Array de IDs de materiales.

#### **Campos Adicionales para Versión Derivada (hijo):**
  - `parent_module_id` (integer, requerido para hijos): ID del módulo padre del cual derivar.

- **Ejemplo de solicitud para versión base**:
```json
{
  "title": "Módulo de React Hooks",
  "creation_date": "2025-01-15",
  "introduction": "Aprende los hooks de React",
  "description": "Módulo completo sobre hooks en React",
  "contenido": "useState, useEffect, useContext, custom hooks...",
  "notes": "Incluye ejercicios paso a paso",
  "academic_areas": [1],
  "topics": [1, 2],
  "authors": [1, 2],
  "materials": [1]
}
```

- **Ejemplo de solicitud para versión derivada**:
```json
{
  "title": "Módulo de Hooks Avanzados",
  "creation_date": "2025-01-15",
  "introduction": "Hooks avanzados y custom hooks",
  "description": "Hooks avanzados: useReducer, useMemo, useCallback",
  "contenido": "useReducer, useMemo, useCallback, custom hooks...",
  "notes": "Incluye patrones avanzados",
  "parent_module_id": 1,
  "academic_areas": [1],
  "topics": [1],
  "authors": [1]
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 2,
    "version": "1.0",
    "title": "Módulo de React Avanzado",
    "creation_date": "2025-01-15T00:00:00.000000Z",
    "description": "Módulo completo de React con hooks y context",
    "enrollment_requirements": "Conocimientos de JavaScript ES6",
    "certification_requirements": "Proyecto final funcional",
    "notes": "Incluye ejercicios prácticos",
    "foto": null,
    "academic_areas": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Matemáticas"}
    ],
    "topics": [
      {"id": 1, "name": "Programación"}
    ],
    "authors": [
      {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"},
      {"id": 2, "name": "María", "last_name": "García", "email": "maria@example.com"}
    ],
    "materials": [
      {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
      {"id": 2, "title": "Material 2", "format": "Video", "url": "https://example.com/video.mp4"}
    ],
    "created_at": "2025-01-15T12:00:00.000000Z",
    "updated_at": "2025-01-15T12:00:00.000000Z"
  },
  "message": "Module creado exitosamente."
}
```

---

### 4. Obtener un módulo específico
- **URL**: `/api/modules/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los detalles de un módulo específico con todas sus relaciones.
- **Lo que el front debe enviar**: Nada.
- **Respuesta de ejemplo**: Igual al formato del endpoint de creación.

---

### 5. Obtener datos para editar módulo
- **URL**: `/api/modules/{id}/edit`
- **Método**: `GET`
- **Descripción**: Devuelve el módulo específico Y todos los datos disponibles para edición.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `module`: Datos actuales del módulo con relaciones.
  - `form_data`: Todas las opciones disponibles para seleccionar.
  - `validation_rules`: Reglas de validación para el formulario.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "module": {
      "id": 1,
      "version": "1.0",
      "title": "Módulo actual",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "description": "Descripción actual",
      "enrollment_requirements": "Requisitos actuales",
      "certification_requirements": "Certificación actual",
      "notes": "Notas actuales",
      "foto": "http://127.0.0.1:8000/storage/uploads/module.jpg",
      "academic_areas": [{"id": 1, "name": "Informática"}],
      "topics": [{"id": 1, "name": "Programación"}],
      "authors": [{"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"}],
      "materials": [{"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"}]
    },
    "form_data": {
      "academic_areas": [
        {"id": 1, "name": "Informática"},
        {"id": 2, "name": "Matemáticas"},
        {"id": 3, "name": "Física"}
      ],
      "topics": [
        {"id": 1, "name": "Programación"},
        {"id": 2, "name": "Algoritmos"}
      ],
      "authors": [
        {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"},
        {"id": 2, "name": "María", "last_name": "García", "email": "maria@example.com"}
      ],
      "materials": [
        {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
        {"id": 2, "title": "Material 2", "format": "Video", "url": "https://example.com/video.mp4"}
      ]
    },
    "validation_rules": {
      "version": "required|string|max:255",
      "title": "required|string|max:255",
      "creation_date": "required|date",
      "description": "required|string",
      "enrollment_requirements": "nullable|string",
      "certification_requirements": "nullable|string",
      "notes": "nullable|string",
      "foto": "nullable|image|mimes:jpeg,png,jpg,gif|max:2048",
      "academic_areas": "nullable|array",
      "academic_areas.*": "exists:academic_areas,id",
      "topics": "nullable|array",
      "topics.*": "exists:topics,id",
      "authors": "nullable|array",
      "authors.*": "exists:authors,id",
      "materials": "nullable|array",
      "materials.*": "exists:materials,id"
    }
  },
  "message": "Edit form data retrieved successfully"
}
```

---

### 6. Actualizar un módulo
- **URL**: `/api/modules/{id}`
- **Método**: `PUT` o `PATCH`
- **Content-Type**: `multipart/form-data` (si incluye foto) o `application/json`
- **Descripción**: Actualiza un módulo existente y sus relaciones.
- **Lo que el front debe enviar**: Los mismos campos que en la creación.
- **Importante**: 
  - Si envías un array vacío `[]` para una relación, se eliminan todas las relaciones de ese tipo.
  - Si no envías el campo de relación, se mantienen las relaciones existentes.
  - Si envías IDs nuevos, se reemplazan completamente las relaciones existentes.

**Ejemplo para eliminar todas las áreas académicas pero mantener autores**:
```json
{
  "version": "1.1",
  "title": "Módulo Actualizado",
  "creation_date": "2025-01-15",
  "description": "Descripción actualizada",
  "enrollment_requirements": "Nuevos requisitos",
  "certification_requirements": "Nuevos requisitos de certificación",
  "academic_areas": [],
  "authors": [2, 3]
}
```

---

### 7. Obtener historial de versiones de un módulo
- **URL**: `/api/modules/{id}/versions`
- **Método**: `GET`
- **Descripción**: Devuelve el **historial completo** de versiones desde el módulo especificado hasta la versión raíz.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - Array ordenado desde la versión actual hasta la raíz
  - Cada versión incluye información completa del módulo
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "version_number": "1.1",
      "version_status": "published",
      "title": "Módulo de Hooks Avanzados",
      "description": "Hooks avanzados: useReducer, useMemo, useCallback",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "academic_areas": [{"id": 1, "name": "Informática"}],
      "topics": [{"id": 1, "name": "Programación Web"}]
    },
    {
      "id": 1,
      "version_number": "1.0",
      "version_status": "published", 
      "title": "Módulo de React Hooks",
      "description": "Módulo completo sobre hooks en React",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "academic_areas": [{"id": 1, "name": "Informática"}],
      "topics": [{"id": 1, "name": "Programación Web"}]
    }
  ],
  "message": "Module versions retrieved successfully"
}
```

---

### 8. Obtener referencias donde se usa un módulo
- **URL**: `/api/modules/{id}/references`
- **Método**: `GET`
- **Descripción**: Devuelve **cursos y diplomas** que referencian este módulo.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - Información del módulo consultado
  - Lista de cursos y diplomas que lo referencian
  - Total de referencias por tipo
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "module_id": 1,
    "module_title": "Módulo de React Hooks",
    "references": {
      "courses": [
        {
          "id": 2,
          "title": "Curso de React Básico",
          "version": "1.0",
          "description": "Curso completo de React",
          "type": "course"
        }
      ],
      "diplomas": [
        {
          "id": 1,
          "title": "Diploma en Frontend",
          "version": "1.0",
          "description": "Diploma completo de frontend",
          "type": "diploma"
        }
      ]
    },
    "total_references": 2
  },
  "message": "Module references retrieved successfully"
}
```

---

### 9. Eliminar un módulo
- **URL**: `/api/modules/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un módulo y su foto asociada (si existe).
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
```json
{
  "success": true,
  "message": "Module eliminado exitosamente."
}
```

---

## ⚠️ Errores Comunes - MODULES

### Códigos de Estado HTTP:
- **200**: OK - Operación exitosa
- **201**: Created - Recurso creado exitosamente
- **404**: Not Found - Module no encontrado
- **422**: Unprocessable Entity - Error de validación
- **500**: Internal Server Error - Error del servidor

### Ejemplos de errores de validación (422):
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": ["El campo title es requerido"],
    "academic_areas.0": ["El área académica seleccionada no existe"],
    "foto": ["La foto debe ser un archivo de tipo: jpeg, png, jpg"]
  }
}
```

### Error 404:
```json
{
  "success": false,
  "message": "Module not found"
}
```

---

## 💡 Notas Importantes para Frontend - MODULES

### **Sistema de Versiones:**
1. **Versiones Hoja**: Los listados principales muestran solo las últimas versiones (sin hijos)
2. **Versionado Automático**: Sistema automático genera números de versión (1.0 → 1.1 → 1.1.1)
3. **Campos de Versión**: NO envíes `version` manualmente, se auto-asigna según el padre
4. **Historial Completo**: Usa `/versions` endpoint para ver todo el árbol de versiones

### **Diferencias con Cursos:**
1. **Topics**: Relación `belongsToMany` (múltiples topics por módulo) vs `belongsTo` en cursos
2. **Campos Únicos**: NO incluyen `enrollment_requirements` ni `certification_requirements` a diferencia de cursos
3. **Tamaño de Foto**: Máximo 2MB (vs 5MB para cursos)

### **Relaciones y Transacciones:**
1. **Relaciones M:M**: Maneja 4 tipos de relaciones many-to-many. Siempre envía arrays de IDs
2. **Transacciones**: Todas las operaciones están envueltas en transacciones para consistencia
3. **Arrays Vacíos**: `[]` elimina todas las relaciones de ese tipo
4. **Parent Module**: Para versiones derivadas, incluye `parent_module_id`

### **Manejo de Archivos:**
1. **Fotos**: Al actualizar con nueva foto, la anterior se elimina automáticamente
2. **Eliminación**: Al eliminar módulo, la foto también se elimina del storage
3. **Formatos**: jpeg, png, jpg permitidos

### **Campos y Validación:**
1. **Campos Requeridos**: `title`, `creation_date`, `description` son obligatorios
2. **Fechas**: Acepta ISO 8601 (`2025-01-15T00:00:00.000000Z`) o formato simple (`2025-01-15`)
3. **Formularios**: Usa `/api/modules/create` y `/api/modules/{id}/edit` para datos de formularios

---

## 🚀 Ejemplo de Uso Completo (JavaScript) - MODULES

### Crear módulo con foto:
```javascript
// Función para crear módulo con relaciones y foto
async function createModule() {
  const formData = new FormData();
  
  // Datos básicos
  formData.append('version', '1.0');
  formData.append('title', 'Módulo de Vue.js');
  formData.append('creation_date', '2025-01-15');
  formData.append('description', 'Curso completo de Vue.js 3');
  formData.append('enrollment_requirements', 'JavaScript básico');
  formData.append('certification_requirements', 'Proyecto final');
  formData.append('notes', 'Incluye composables');
  
  // Foto
  const fileInput = document.getElementById('photo');
  if (fileInput.files[0]) {
    formData.append('foto', fileInput.files[0]);
  }
  
  // Relaciones (arrays)
  formData.append('academic_areas[]', '1');
  formData.append('academic_areas[]', '2');
  formData.append('topics[]', '5');
  formData.append('authors[]', '1');
  formData.append('authors[]', '3');
  formData.append('materials[]', '1');
  
  try {
    const response = await fetch('http://127.0.0.1:8000/api/modules', {
      method: 'POST',
      body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Módulo creado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error de red:', error);
  }
}
```

### Actualizar módulo:
```javascript
async function updateModule(moduleId) {
  const data = {
    version: '1.1',
    title: 'Módulo Actualizado',
    creation_date: '2025-01-15',
    description: 'Descripción actualizada',
    enrollment_requirements: 'Nuevos requisitos',
    certification_requirements: 'Nuevos requisitos de certificación',
    notes: 'Notas actualizadas',
    academic_areas: [1, 3], // Reemplaza áreas existentes
    topics: [2],
    authors: [], // Elimina todos los autores
    materials: [1, 2] // Mantiene materiales 1 y 2
  };
  
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/modules/${moduleId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Módulo actualizado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

### Obtener datos de formulario:
```javascript
async function getModuleFormData() {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/modules/create');
    const result = await response.json();
    
    if (result.success) {
      const { academic_areas, topics, authors, materials } = result.data;
      
      // Llenar select de áreas académicas
      const areaSelect = document.getElementById('academic-areas');
      academic_areas.forEach(area => {
        const option = document.createElement('option');
        option.value = area.id;
        option.textContent = area.name;
        areaSelect.appendChild(option);
      });
      
      // Llenar select de topics
      const topicSelect = document.getElementById('topics');
      topics.forEach(topic => {
        const option = document.createElement('option');
        option.value = topic.id;
        option.textContent = topic.name;
        topicSelect.appendChild(option);
      });
      
      // Llenar select de autores
      const authorSelect = document.getElementById('authors');
      authors.forEach(author => {
        const option = document.createElement('option');
        option.value = author.id;
        option.textContent = `${author.name} ${author.last_name}`;
        authorSelect.appendChild(option);
      });
      
      // Llenar select de materiales
      const materialSelect = document.getElementById('materials');
      materials.forEach(material => {
        const option = document.createElement('option');
        option.value = material.id;
        option.textContent = `${material.title} (${material.format})`;
        materialSelect.appendChild(option);
      });
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

---

## 🏫 Endpoints - ACADEMIC AREAS

Las áreas académicas son utilizadas principalmente como filtros y categorías para organizar diplomas, cursos y módulos. Esta API está optimizada para su uso en sistemas de filtrado y búsqueda.

### 1. Obtener todas las áreas académicas
- **URL**: `/api/academic-areas`
- **Método**: `GET`
- **Descripción**: Devuelve una lista de todas las áreas académicas disponibles.
- **Parámetros opcionales**:
  - `?for_filters=1` - Devuelve solo id y name (optimizado para filtros)
  - `?include_counts=1` - Incluye conteos de relaciones
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (array): Lista de áreas académicas.
  - `message` (string): Mensaje descriptivo.

**Respuesta estándar**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Informática"
    },
    {
      "id": 2,
      "name": "Matemáticas"
    }
  ],
  "message": "Academic areas retrieved successfully"
}
```

**Respuesta con conteos** (`?include_counts=1`):
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Informática",
      "diplomas_count": 5,
      "courses_count": 12,
      "modules_count": 8
    }
  ],
  "message": "Academic areas retrieved successfully"
}
```

---

### 2. Buscar áreas académicas
- **URL**: `/api/academic-areas-search`
- **Método**: `GET`
- **Descripción**: Búsqueda optimizada para autocomplete y filtros.
- **Parámetros**:
  - `q` (string, opcional): Término de búsqueda. Si está vacío, devuelve todas.
- **Límite**: Máximo 10 resultados para optimizar rendimiento.
- **Ejemplo de solicitud**:
```
GET /api/academic-areas-search?q=inform
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Informática"
    }
  ],
  "message": "Search completed successfully"
}
```

---

### 3. Crear un área académica
- **URL**: `/api/academic-areas`
- **Método**: `POST`
- **Descripción**: Crea una nueva área académica.
- **Lo que el front debe enviar**:
  - `name` (string, requerido, único): Nombre del área académica (máx. 255 caracteres).
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del área académica creada.
  - `message` (string): Mensaje descriptivo.
- **Ejemplo de solicitud**:
```json
{
  "name": "Ingeniería de Software"
}
```
- **Respuesta exitosa**:
```json
{
  "success": true,
  "data": {
    "id": 3,
    "name": "Ingeniería de Software",
    "created_at": "2025-09-17T20:00:00.000000Z",
    "updated_at": "2025-09-17T20:00:00.000000Z"
  },
  "message": "Academic area created successfully"
}
```

---

### 4. Obtener área académica específica
- **URL**: `/api/academic-areas/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los detalles de un área académica específica con timestamps y relaciones.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del área académica con timestamps.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Informática",
    "created_at": "2025-09-17T20:00:00.000000Z",
    "updated_at": "2025-09-17T20:00:00.000000Z",
    "diplomas_count": 5,
    "courses_count": 12,
    "modules_count": 8
  },
  "message": "Academic area retrieved successfully"
}
```

---

### 5. Actualizar área académica
- **URL**: `/api/academic-areas/{id}`
- **Método**: `PUT` o `PATCH`
- **Descripción**: Actualiza un área académica existente.
- **Lo que el front debe enviar**:
  - `name` (string, requerido, único): Nuevo nombre del área académica.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del área académica actualizada.
  - `message` (string): Mensaje descriptivo.
- **Ejemplo de solicitud**:
```json
{
  "name": "Ciencias de la Computación"
}
```
- **Respuesta exitosa**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Ciencias de la Computación",
    "created_at": "2025-09-17T20:00:00.000000Z",
    "updated_at": "2025-09-17T21:00:00.000000Z"
  },
  "message": "Academic area updated successfully"
}
```

---

### 6. Eliminar área académica
- **URL**: `/api/academic-areas/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un área académica.
- **Restricción**: No se puede eliminar si tiene relaciones con diplomas, cursos o módulos.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `message` (string): Mensaje descriptivo.
- **Respuesta exitosa**:
```json
{
  "success": true,
  "message": "Academic area deleted successfully"
}
```
- **Error por relaciones existentes**:
```json
{
  "success": false,
  "message": "Cannot delete academic area because it has related records"
}
```

---

## 🎯 **Casos de Uso Específicos para Frontend**

### **Para filtros simples (dropdowns):**
```javascript
// Solo id y name, respuesta rápida
GET /api/academic-areas?for_filters=1
```

### **Para autocomplete en búsquedas:**
```javascript
// Búsqueda con límite de 10 resultados
GET /api/academic-areas-search?q=inform
```

### **Para dashboard con estadísticas:**
```javascript
// Incluye conteos de relaciones
GET /api/academic-areas?include_counts=1
```

### **Para vista detallada:**
```javascript
// Detalles completos con timestamps
GET /api/academic-areas/1
```

---

## ⚠️ **Errores Específicos de Academic Areas**

### **422 - Validación (Área duplicada)**:
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "name": ["Ya existe un área académica con este nombre."]
  }
}
```

### **409 - Conflicto (No se puede eliminar)**:
```json
{
  "success": false,
  "message": "Cannot delete academic area because it has related records",
  "error": "Cannot delete academic area because it has related records"
}
```

### **404 - No encontrada**:
```json
{
  "success": false,
  "message": "Academic area not found"
}
```

---

## 💡 **Notas de Optimización**

1. **Para filtros**: Usa `?for_filters=1` para obtener solo id y name
2. **Para búsquedas**: El endpoint `/academic-areas-search` limita a 10 resultados
3. **Unicidad**: Los nombres son únicos en toda la base de datos
4. **Relaciones**: Se previene eliminación si tiene diplomas, cursos o módulos relacionados
5. **Performance**: Las consultas están optimizadas para uso en filtros y autocomplete

---

## � Endpoints - COURSES

> ⚡ **IMPORTANTE**: Los cursos ahora usan un **Sistema de Versionado Jerárquico**. 
> Ver documentación completa en: [`VERSIONS_API_DOCUMENTATION.md`](./VERSIONS_API_DOCUMENTATION.md)

### Características del Sistema de Versiones:
- **Versiones Hoja**: Solo se muestran las últimas versiones (sin hijos) en listados
- **Numeración Automática**: Sistema automático de versionado (1.0 → 1.1 → 1.1.1)
- **Árbol de Versiones**: Estructura padre-hijo con historial completo
- **Campo Topic**: Relación `belongsTo` con `Topic` (singular, puede ser null)

### 1. Obtener todos los cursos (últimas versiones)
- **URL**: `/api/courses`
- **Método**: `GET`
- **Descripción**: Devuelve solo las **versiones hoja** (últimas versiones) de cada curso con sus relaciones cargadas.
- **Sistema de Versiones**: Utiliza `VersionService::getLatestVersion()` para mostrar únicamente cursos que no tienen versiones hijas.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (array): Lista de cursos (solo últimas versiones) con relaciones.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "version_number": "1.0",
      "version_status": "published",
      "title": "Curso de JavaScript Avanzado",
      "introduction": "Introducción al curso",
      "description": "Domina JavaScript con técnicas avanzadas",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "duration": "8 semanas",
      "contenido": "Variables, funciones, objetos, eventos...",
      "enrollment_requirements": "Conocimientos básicos de JavaScript",
      "certification_requirements": "Completar proyecto final",
      "notes": "Incluye ejercicios prácticos",
      "foto": "http://127.0.0.1:8000/storage/uploads/course.jpg",
      "topic": {
        "id": 1,
        "name": "Programación Web"
      },
      "academic_areas": [
        {
          "id": 1,
          "name": "Informática"
        }
      ],
      "authors": [
        {
          "id": 1,
          "name": "Juan",
          "last_name": "Pérez",
          "email": "juan@example.com"
        }
      ],
      "modules": [],
      "materials": [
        {
          "id": 1,
          "title": "Material de JavaScript",
          "format": "PDF",
          "url": "https://example.com/material.pdf"
        }
      ],
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "message": "Courses retrieved successfully"
}
```

---

### 2. Obtener datos para crear curso
- **URL**: `/api/courses/create`
- **Método**: `GET`
- **Descripción**: Devuelve todos los datos necesarios para llenar formularios de creación.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Objeto con todas las opciones disponibles.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "areas": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Matemáticas"}
    ],
    "topics": [
      {"id": 1, "name": "Programación"},
      {"id": 2, "name": "Base de Datos"}
    ],
    "authors": [
      {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"},
      {"id": 2, "name": "María", "last_name": "García", "email": "maria@example.com"}
    ],
    "materials": [
      {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
      {"id": 2, "title": "Video Tutorial", "format": "Video", "url": "https://example.com/video.mp4"}
    ]
  },
  "message": "Create form data retrieved successfully"
}
```

---

### 3. Crear un nuevo curso (con sistema de versiones)
- **URL**: `/api/courses`
- **Método**: `POST`
- **Content-Type**: `multipart/form-data` (si incluye foto) o `application/json`
- **Descripción**: Crea un nuevo curso. Puede ser **versión base** (primera) o **versión derivada** (hijo).

#### **Campos para Versión Base (primera versión):**
- **Lo que el front debe enviar**:
  - `title` (string, requerido): Título del curso (máx. 255 caracteres).
  - `creation_date` (date, requerido): Fecha de creación.
  - `duration` (string, requerido): Duración del curso.
  - `description` (string, requerido): Descripción del curso.
  - `enrollment_requirements` (string, requerido): Requisitos de inscripción.
  - `certification_requirements` (string, requerido): Requisitos de certificación.
  - `introduction` (string, opcional): Introducción breve.
  - `contenido` (string, opcional): Contenido detallado del curso.
  - `notes` (string, opcional): Notas adicionales.
  - `foto` (file, opcional): Archivo de imagen (jpeg, png, jpg, máx 5MB).
  - `topic_id` (integer, opcional): ID del topic relacionado (puede ser null).
  - `academic_areas` (array, opcional): Array de IDs de áreas académicas.
  - `authors` (array, opcional): Array de IDs de autores.
  - `modules` (array, opcional): Array de IDs de módulos relacionados.
  - `materials` (array, opcional): Array de IDs de materiales.

#### **Campos Adicionales para Versión Derivada (hijo):**
  - `parent_course_id` (integer, requerido para hijos): ID del curso padre del cual derivar.

- **Ejemplo de solicitud para versión base**:
```json
{
  "title": "Curso de React Básico",
  "creation_date": "2025-01-15",
  "introduction": "Aprende React desde cero",
  "duration": "10 semanas",
  "description": "Curso completo de React.js con hooks y componentes",
  "contenido": "JSX, Componentes, Props, State, Hooks...",
  "enrollment_requirements": "Conocimientos básicos de JavaScript",
  "certification_requirements": "Proyecto final funcional",
  "notes": "Incluye ejercicios prácticos",
  "topic_id": 1,
  "academic_areas": [1, 2],
  "authors": [1],
  "materials": [1, 2]
}
```

- **Ejemplo de solicitud para versión derivada**:
```json
{
  "title": "Curso de React Avanzado", 
  "creation_date": "2025-01-15",
  "introduction": "React avanzado con patrones modernos",
  "duration": "12 semanas",
  "description": "Curso avanzado de React con Context, Redux y testing",
  "contenido": "Context API, Redux Toolkit, Testing Library...",
  "enrollment_requirements": "Completar React Básico",
  "certification_requirements": "Proyecto complejo funcional",
  "notes": "Incluye prácticas de empresa",
  "parent_course_id": 2,
  "topic_id": 1,
  "academic_areas": [1],
  "authors": [1]
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 2,
    "version": "1.0",
    "title": "Curso de React Native",
    "description": "Desarrollo de aplicaciones móviles con React Native",
    "creation_date": "2025-01-15T00:00:00.000000Z",
    "duration": "12 semanas",
    "enrollment_requirements": "Conocimientos de JavaScript ES6",
    "certification_requirements": "Proyecto final funcional",
    "notes": "Incluye ejercicios prácticos",
    "foto": null,
    "topic": {
      "id": 1,
      "name": "Programación"
    },
    "academic_areas": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Matemáticas"}
    ],
    "authors": [
      {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"},
      {"id": 2, "name": "María", "last_name": "García", "email": "maria@example.com"}
    ],
    "materials": [
      {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
      {"id": 2, "title": "Video Tutorial", "format": "Video", "url": "https://example.com/video.mp4"}
    ],
    "created_at": "2025-01-15T12:00:00.000000Z",
    "updated_at": "2025-01-15T12:00:00.000000Z"
  },
  "message": "Course creado exitosamente."
}
```

---

### 4. Obtener un curso específico
- **URL**: `/api/courses/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los detalles de un curso específico con todas sus relaciones.
- **Lo que el front debe enviar**: Nada.
- **Respuesta de ejemplo**: Igual al formato del endpoint de creación.

---

### 5. Obtener datos para editar curso
- **URL**: `/api/courses/{id}/edit`
- **Método**: `GET`
- **Descripción**: Devuelve el curso específico Y todos los datos disponibles para edición.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `course`: Datos actuales del curso con relaciones.
  - `form_data`: Todas las opciones disponibles para seleccionar.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "course": {
      "id": 1,
      "version": "1.0",
      "title": "Curso Actual",
      "description": "Descripción actual",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "duration": "8 semanas",
      "enrollment_requirements": "Requisitos actuales",
      "certification_requirements": "Certificación actual",
      "notes": "Notas actuales",
      "foto": "http://127.0.0.1:8000/storage/uploads/course.jpg",
      "topic": {"id": 1, "name": "Programación"},
      "academic_areas": [{"id": 1, "name": "Informática"}],
      "authors": [{"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"}],
      "materials": [{"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"}]
    },
    "form_data": {
      "areas": [
        {"id": 1, "name": "Informática"},
        {"id": 2, "name": "Matemáticas"},
        {"id": 3, "name": "Física"}
      ],
      "topics": [
        {"id": 1, "name": "Programación"},
        {"id": 2, "name": "Base de Datos"}
      ],
      "authors": [
        {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"},
        {"id": 2, "name": "María", "last_name": "García", "email": "maria@example.com"}
      ],
      "materials": [
        {"id": 1, "title": "Material 1", "format": "PDF", "url": "https://example.com/material1.pdf"},
        {"id": 2, "title": "Video Tutorial", "format": "Video", "url": "https://example.com/video.mp4"}
      ]
    }
  },
  "message": "Edit form data retrieved successfully"
}
```

---

### 6. Actualizar un curso
- **URL**: `/api/courses/{id}`
- **Método**: `PUT` o `PATCH`
- **Content-Type**: `multipart/form-data` (si incluye foto) o `application/json`
- **Descripción**: Actualiza un curso existente y sus relaciones.
- **Lo que el front debe enviar**: Los mismos campos que en la creación.
- **Importante**: 
  - Si envías un array vacío `[]` para una relación, se eliminan todas las relaciones de ese tipo.
  - Si no envías el campo de relación, se mantienen las relaciones existentes.
  - Si envías IDs nuevos, se reemplazan completamente las relaciones existentes.
  - Si envías `topic_id: null`, se elimina la relación con el topic.

**Ejemplo para eliminar todas las áreas académicas pero mantener autores**:
```json
{
  "version": "1.1",
  "title": "Curso Actualizado",
  "description": "Descripción actualizada",
  "creation_date": "2025-01-15",
  "duration": "10 semanas",
  "enrollment_requirements": "Nuevos requisitos",
  "certification_requirements": "Nuevos requisitos certificación",
  "notes": "Notas actualizadas",
  "topic_id": null,
  "academic_areas": [],
  "authors": [2, 3]
}
```

---

### 7. Obtener historial de versiones de un curso
- **URL**: `/api/courses/{id}/versions`
- **Método**: `GET`
- **Descripción**: Devuelve el **historial completo** de versiones desde el curso especificado hasta la versión raíz.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - Array ordenado desde la versión actual hasta la raíz
  - Cada versión incluye información completa del curso
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 3,
      "version_number": "1.1",
      "version_status": "published",
      "title": "Curso de React Avanzado",
      "description": "Curso avanzado de React con Context, Redux y testing",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "duration": "12 semanas",
      "topic": {"id": 1, "name": "Programación Web"},
      "academic_areas": [{"id": 1, "name": "Informática"}]
    },
    {
      "id": 2,
      "version_number": "1.0", 
      "version_status": "published",
      "title": "Curso de React Básico",
      "description": "Curso completo de React.js con hooks y componentes",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "duration": "10 semanas",
      "topic": {"id": 1, "name": "Programación Web"},
      "academic_areas": [{"id": 1, "name": "Informática"}]
    }
  ],
  "message": "Course versions retrieved successfully"
}
```

---

### 8. Obtener referencias donde se usa un curso
- **URL**: `/api/courses/{id}/references`
- **Método**: `GET`
- **Descripción**: Devuelve todos los **diplomas** que referencian este curso.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - Información del curso consultado
  - Lista de diplomas que lo referencian
  - Total de referencias
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "course_id": 2,
    "course_title": "Curso de React Básico",
    "referenced_in": {
      "diplomas": [
        {
          "id": 1,
          "title": "Diploma en Desarrollo Frontend",
          "description": "Diploma completo de frontend",
          "duration": "6 meses",
          "academic_areas": [{"id": 1, "name": "Informática"}],
          "topic": {"id": 1, "name": "Programación Web"},
          "authors": [{"id": 1, "name": "Juan", "last_name": "Pérez"}]
        }
      ],
      "total_diplomas": 1
    }
  },
  "message": "Course references retrieved successfully"
}
```

---

### 9. Eliminar un curso
- **URL**: `/api/courses/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un curso y su foto asociada (si existe).
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
```json
{
  "success": true,
  "message": "Course eliminado exitosamente."
}
```

---

## ⚠️ Errores Comunes - COURSES

### Códigos de Estado HTTP:
- **200**: OK - Operación exitosa
- **201**: Created - Recurso creado exitosamente
- **404**: Not Found - Course no encontrado
- **422**: Unprocessable Entity - Error de validación
- **500**: Internal Server Error - Error del servidor

### Ejemplos de errores de validación (422):
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": ["El campo title es requerido"],
    "creation_date": ["El campo creation_date es requerido"],
    "enrollment_requirements": ["El campo enrollment_requirements es requerido"],
    "parent_course_id": ["El curso padre especificado no existe"],
    "academic_areas.0": ["El área académica seleccionada no existe"],
    "foto": ["La foto debe ser un archivo de tipo: jpeg, png, jpg"]
  }
}
```

### Error 404:
```json
{
  "success": false,
  "message": "Course not found"
}
```

---

## 💡 Notas Importantes para Frontend - COURSES

### **Sistema de Versiones:**
1. **Versiones Hoja**: Los listados principales muestran solo las últimas versiones (sin hijos)
2. **Versionado Automático**: Sistema automático genera números de versión (1.0 → 1.1 → 1.1.1)
3. **Campos de Versión**: NO envíes `version` manualmente, se auto-asigna según el padre
4. **Historial Completo**: Usa `/versions` endpoint para ver todo el árbol de versiones
5. **Referencias**: Usa `/references` para ver qué diplomas usan el curso

### **Diferencias con Módulos:**
1. **Topic**: Relación `belongsTo` (un solo topic, puede ser null) vs `belongsToMany` en módulos
2. **Campos Únicos**: Incluyen `enrollment_requirements` y `certification_requirements` (no están en módulos)
3. **Tamaño de Foto**: Máximo 5MB (vs 2MB para módulos)

### **Relaciones Específicas:**
1. **1:M con Topic** (belongsTo) - Un curso puede tener un topic (opcional)
2. **M:M con Academic Areas** - Un curso puede tener múltiples áreas académicas
3. **M:M con Authors** - Un curso puede tener múltiples autores  
4. **M:M con Modules** - Un curso puede incluir múltiples módulos
5. **M:M con Materials** - Un curso puede tener múltiples materiales

### **Campos y Validación:**
1. **Campos Requeridos**: `title`, `description`, `creation_date`, `duration`, `enrollment_requirements`, `certification_requirements`
2. **Transacciones**: Todas las operaciones están envueltas en transacciones para consistencia
3. **Arrays Vacíos**: `[]` elimina todas las relaciones de ese tipo
4. **Parent Course**: Para versiones derivadas, incluye `parent_course_id`

### **Manejo de Archivos y Formularios:**
1. **Fotos**: Al actualizar con nueva foto, la anterior se elimina automáticamente
2. **Fechas**: Acepta ISO 8601 (`2025-01-15T00:00:00.000000Z`) o formato simple (`2025-01-15`)
3. **Formularios**: Usa `/api/courses/create` y `/api/courses/{id}/edit` para datos de formularios

---

## 🚀 Ejemplo de Uso Completo (JavaScript) - COURSES

### Crear curso con foto:
```javascript
// Función para crear curso con relaciones y foto
async function createCourse() {
  const formData = new FormData();
  
  // Datos básicos
  formData.append('version', '1.0');
  formData.append('title', 'Curso de Angular');
  formData.append('description', 'Framework frontend completo');
  formData.append('creation_date', '2025-01-15');
  formData.append('duration', '10 semanas');
  formData.append('enrollment_requirements', 'Conocimientos de JavaScript');
  formData.append('certification_requirements', 'Proyecto final');
  formData.append('notes', 'Incluye ejercicios prácticos');
  
  // Foto
  const fileInput = document.getElementById('foto');
  if (fileInput.files[0]) {
    formData.append('foto', fileInput.files[0]);
  }
  
  // Relaciones
  formData.append('topic_id', '1');
  formData.append('academic_areas[]', '1');
  formData.append('academic_areas[]', '2');
  formData.append('authors[]', '1');
  formData.append('authors[]', '3');
  formData.append('materials[]', '1');
  
  try {
    const response = await fetch('http://127.0.0.1:8000/api/courses', {
      method: 'POST',
      body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Curso creado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error de red:', error);
  }
}
```

### Actualizar curso:
```javascript
async function updateCourse(courseId) {
  const data = {
    version: '1.1',
    title: 'Curso Actualizado',
    description: 'Descripción actualizada',
    creation_date: '2025-01-15',
    duration: '12 semanas',
    enrollment_requirements: 'Nuevos requisitos',
    certification_requirements: 'Nuevos requisitos certificación',
    notes: 'Notas actualizadas',
    topic_id: 2, // Cambiar topic
    academic_areas: [1, 3], // Reemplaza áreas existentes
    authors: [], // Elimina todos los autores
    materials: [1, 2] // Mantiene materiales 1 y 2
  };
  
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/courses/${courseId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Curso actualizado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

### Obtener datos de formulario:
```javascript
async function getCourseFormData() {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/courses/create');
    const result = await response.json();
    
    if (result.success) {
      const { areas, topics, authors, materials } = result.data;
      
      // Llenar select de temas
      const topicSelect = document.getElementById('topic');
      const defaultOption = document.createElement('option');
      defaultOption.value = '';
      defaultOption.textContent = 'Sin tema asignado';
      topicSelect.appendChild(defaultOption);
      
      topics.forEach(topic => {
        const option = document.createElement('option');
        option.value = topic.id;
        option.textContent = topic.name;
        topicSelect.appendChild(option);
      });
      
      // Llenar select de áreas académicas
      const areaSelect = document.getElementById('academic-areas');
      areas.forEach(area => {
        const option = document.createElement('option');
        option.value = area.id;
        option.textContent = area.name;
        areaSelect.appendChild(option);
      });
      
      // Llenar select de autores
      const authorSelect = document.getElementById('authors');
      authors.forEach(author => {
        const option = document.createElement('option');
        option.value = author.id;
        option.textContent = `${author.name} ${author.last_name}`;
        authorSelect.appendChild(option);
      });
      
      // Llenar select de materiales
      const materialSelect = document.getElementById('materials');
      materials.forEach(material => {
        const option = document.createElement('option');
        option.value = material.id;
        option.textContent = `${material.title} (${material.format})`;
        materialSelect.appendChild(option);
      });
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

### Buscar cursos por topic:
```javascript
async function getCoursesByTopic(topicId) {
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/courses?topic_id=${topicId}`);
    const result = await response.json();
    
    if (result.success) {
      const courses = result.data.filter(course => 
        course.topic && course.topic.id === parseInt(topicId)
      );
      console.log('Cursos del topic:', courses);
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

---

## �🔧 Manejo de Archivos (Fotos)

### Subir foto al crear/actualizar diploma:
- **Content-Type**: `multipart/form-data`
- **Campo**: `foto`
- **Formatos permitidos**: jpeg, png, jpg
- **Tamaño máximo**: 10MB
- **Almacenamiento**: Las fotos se guardan en `storage/app/public/uploads/`
- **URL de acceso**: `http://127.0.0.1:8000/storage/uploads/nombre-archivo.jpg`

### Ejemplo con foto usando FormData (JavaScript):
```javascript
const formData = new FormData();
formData.append('version', '1.0');
formData.append('title', 'Diploma con Foto');
formData.append('creation_date', '2025-01-15');
formData.append('duration', '6 meses');
formData.append('description', 'Descripción');
formData.append('enrollment_requirements', 'Requisitos');
formData.append('certification_requirements', 'Certificación');
formData.append('foto', fileInput.files[0]); // archivo de input file
formData.append('academic_areas[]', '1');
formData.append('academic_areas[]', '2');

fetch('/api/diplomas', {
  method: 'POST',
  body: formData
});
```

---

## ⚠️ Errores Comunes

### Códigos de Estado HTTP:
- **200**: OK - Operación exitosa
- **201**: Created - Recurso creado exitosamente
- **404**: Not Found - Diploma no encontrado
- **422**: Unprocessable Entity - Error de validación
- **500**: Internal Server Error - Error del servidor

### Ejemplos de errores de validación (422):
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": ["El campo title es requerido"],
    "academic_areas.0": ["El área académica seleccionada no existe"],
    "foto": ["La foto debe ser un archivo de tipo: jpeg, png, jpg"]
  }
}
```

### Error 404:
```json
{
  "success": false,
  "message": "Diploma not found"
}
```

---

## 💡 Notas Importantes para Frontend

1. **Relaciones**: Los diplomas manejan 6 tipos de relaciones many-to-many. Siempre envía arrays de IDs.

2. **Transacciones**: Todas las operaciones de crear/actualizar están envueltas en transacciones para garantizar consistencia.

3. **Fotos**: 
   - Al actualizar con nueva foto, la anterior se elimina automáticamente.
   - Al eliminar diploma, la foto también se elimina.
   - Usa `Storage::fake()` en tests.

4. **Campos de fecha**: Acepta formato ISO 8601 (`2025-01-15T00:00:00.000000Z`) o formato simple (`2025-01-15`).

5. **Arrays vacíos**: `[]` elimina todas las relaciones de ese tipo.

6. **Endpoint de formularios**: Usa `/api/diplomas/create` y `/api/diplomas/{id}/edit` para obtener datos para llenar selects/dropdowns.

---

---

## Notas adicionales
- **Autenticación**: Asegúrate de incluir el token de autenticación en el encabezado de las solicitudes si es necesario.
- **Base URL**: Todos los endpoints están bajo `http://127.0.0.1:8000/api/`
- **Content-Type**: 
  - Para requests JSON: `application/json`
  - Para requests con archivos: `multipart/form-data`
- **Errores comunes**:
  - `404 Not Found`: El recurso no existe.
  - `422 Unprocessable Entity`: Error de validación en los datos enviados.
  - `405 Method Not Allowed`: Método HTTP incorrecto o URL incorrecta.
  - `500 Internal Server Error`: Error inesperado en el servidor.

## 🚀 Ejemplo de Uso Completo (JavaScript)

### Crear diploma con foto:
```javascript
// Función para crear diploma con relaciones y foto
async function createDiploma() {
  const formData = new FormData();
  
  // Datos básicos
  formData.append('version', '1.0');
  formData.append('title', 'Diploma en React');
  formData.append('creation_date', '2025-01-15');
  formData.append('duration', '4 meses');
  formData.append('description', 'Curso completo de React.js');
  formData.append('enrollment_requirements', 'JavaScript básico');
  formData.append('certification_requirements', 'Proyecto final');
  formData.append('notes', 'Incluye mentoría');
  
  // Foto
  const fileInput = document.getElementById('foto');
  if (fileInput.files[0]) {
    formData.append('foto', fileInput.files[0]);
  }
  
  // Relaciones (arrays)
  formData.append('academic_areas[]', '1');
  formData.append('academic_areas[]', '2');
  formData.append('topics[]', '5');
  formData.append('authors[]', '1');
  formData.append('authors[]', '3');
  
  try {
    const response = await fetch('http://127.0.0.1:8000/api/diplomas', {
      method: 'POST',
      body: formData
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Diploma creado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error de red:', error);
  }
}

// Función para obtener datos de formulario
async function getFormData() {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/diplomas/create');
    const result = await response.json();
    
    if (result.success) {
      const { academic_areas, topics, authors } = result.data;
      
      // Llenar select de áreas académicas
      const areaSelect = document.getElementById('academic-areas');
      academic_areas.forEach(area => {
        const option = document.createElement('option');
        option.value = area.id;
        option.textContent = area.name;
        areaSelect.appendChild(option);
      });
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

### Actualizar diploma:
```javascript
async function updateDiploma(diplomaId) {
  const data = {
    version: '1.1',
    title: 'Diploma Actualizado',
    creation_date: '2025-01-15',
    duration: '6 meses',
    description: 'Descripción actualizada',
    enrollment_requirements: 'Nuevos requisitos',
    certification_requirements: 'Nuevos requisitos certificación',
    notes: 'Notas actualizadas',
    academic_areas: [1, 3], // Reemplaza áreas existentes
    topics: [2],
    authors: [] // Elimina todos los autores
  };
  
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/diplomas/${diplomaId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Diploma actualizado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

---

## �� Endpoints - TOPICS

### 1. Obtener todos los topics
- **URL**: `/api/topics`
- **Método**: `GET`
- **Descripción**: Devuelve una lista de todos los topics disponibles.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (array): Lista de topics.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Programación",
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    },
    {
      "id": 2,
      "name": "Matemáticas",
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "message": "Topics retrieved successfully"
}
```

---

### 2. Obtener datos para crear topic
- **URL**: `/api/topics/create`
- **Método**: `GET`
- **Descripción**: Devuelve las reglas de validación para crear un topic.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Reglas de validación.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "validation_rules": {
      "name": "required|string|max:255|unique:topics,name"
    }
  },
  "message": "Create form data retrieved successfully"
}
```

---

### 3. Crear un nuevo topic
- **URL**: `/api/topics`
- **Método**: `POST`
- **Content-Type**: `application/json`
- **Descripción**: Crea un nuevo topic.
- **Lo que el front debe enviar**:
  - `name` (string, requerido): Nombre del topic (único).
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del topic creado.
  - `message` (string): Mensaje descriptivo.
- **Ejemplo de solicitud**:
```json
{
  "name": "Inteligencia Artificial"
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 3,
    "name": "Inteligencia Artificial",
    "created_at": "2025-01-15T12:00:00.000000Z",
    "updated_at": "2025-01-15T12:00:00.000000Z"
  },
  "message": "Topic creado exitosamente."
}
```

---

### 4. Obtener un topic específico
- **URL**: `/api/topics/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los detalles de un topic específico.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del topic solicitado.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Programación",
    "created_at": "2025-01-15T00:00:00.000000Z",
    "updated_at": "2025-01-15T00:00:00.000000Z"
  },
  "message": "Topic retrieved successfully"
}
```

---

### 5. Obtener datos para editar topic
- **URL**: `/api/topics/{id}/edit`
- **Método**: `GET`
- **Descripción**: Devuelve el topic específico Y las reglas de validación para edición.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Objeto con topic y reglas de validación.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "topic": {
      "id": 1,
      "name": "Programación",
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    },
    "validation_rules": {
      "name": "required|string|max:255|unique:topics,name,1"
    }
  },
  "message": "Edit form data retrieved successfully"
}
```

---

### 6. Actualizar un topic
- **URL**: `/api/topics/{id}`
- **Método**: `PUT` o `PATCH`
- **Content-Type**: `application/json`
- **Descripción**: Actualiza un topic existente.
- **Lo que el front debe enviar**:
  - `name` (string, requerido): Nombre actualizado del topic (único).
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `data` (object): Detalles del topic actualizado.
  - `message` (string): Mensaje descriptivo.
- **Ejemplo de solicitud**:
```json
{
  "name": "Programación Avanzada"
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Programación Avanzada",
    "created_at": "2025-01-15T00:00:00.000000Z",
    "updated_at": "2025-01-15T12:30:00.000000Z"
  },
  "message": "Topic actualizado exitosamente."
}
```

---

### 7. Eliminar un topic
- **URL**: `/api/topics/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un topic existente.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean): Indica si la operación fue exitosa.
  - `message` (string): Mensaje descriptivo.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "message": "Topic eliminado exitosamente."
}
```

---

## ⚠️ Errores Comunes - TOPICS

### Códigos de Estado HTTP:
- **200**: OK - Operación exitosa
- **201**: Created - Recurso creado exitosamente
- **404**: Not Found - Topic no encontrado
- **422**: Unprocessable Entity - Error de validación
- **500**: Internal Server Error - Error del servidor

### Ejemplos de errores de validación (422):
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "name": [
      "El campo name es requerido",
      "El campo name no puede tener más de 255 caracteres",
      "El campo name ya está en uso"
    ]
  }
}
```

### Error 404:
```json
{
  "success": false,
  "message": "Topic not found"
}
```

---

## 💡 Notas Importantes para Frontend - TOPICS

1. **Simplicidad**: Topics es el modelo más simple, solo maneja un campo `name` único.

2. **Validación**: El nombre debe ser único en la tabla `topics`.

3. **Relaciones**: Los topics pueden estar relacionados con diplomas (1:M) y módulos (M:M).

4. **Transacciones**: Las operaciones de crear/actualizar están envueltas en transacciones.

5. **Endpoint de formularios**: Usa `/api/topics/create` y `/api/topics/{id}/edit` para obtener reglas de validación.

---

## 🚀 Ejemplo de Uso Completo (JavaScript) - TOPICS

### Crear topic:
```javascript
async function createTopic() {
  const data = {
    name: "Machine Learning"
  };
  
  try {
    const response = await fetch('http://127.0.0.1:8000/api/topics', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Topic creado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error de red:', error);
  }
}
```

### Actualizar topic:
```javascript
async function updateTopic(topicId) {
  const data = {
    name: "Machine Learning Avanzado"
  };
  
  try {
    const response = await fetch(`http://127.0.0.1:8000/api/topics/${topicId}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(data)
    });
    
    const result = await response.json();
    
    if (result.success) {
      console.log('Topic actualizado:', result.data);
    } else {
      console.error('Error:', result.message);
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```

### Obtener todos los topics:
```javascript
async function getTopics() {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/topics');
    const result = await response.json();
    
    if (result.success) {
      console.log('Topics:', result.data);
      // Llenar select con topics
      const select = document.getElementById('topics-select');
      result.data.forEach(topic => {
        const option = document.createElement('option');
        option.value = topic.id;
        option.textContent = topic.name;
        select.appendChild(option);
      });
    }
  } catch (error) {
    console.error('Error:', error);
  }
}
```


---

## ✍️ Endpoints - AUTHORS

### 1. Obtener todos los autores
- **URL**: `/api/authors`
- **Método**: `GET`
- **Descripción**: Devuelve una lista de todos los autores.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean)
  - `data` (array de autores)
  - `message` (string)
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "John",
      "last_name": "Doe",
      "email": "john@example.com",
      "specialty": "Backend",
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "message": "Authors retrieved successfully"
}
```

---

### 2. Obtener datos para crear autor
- **URL**: `/api/authors/create`
- **Método**: `GET`
- **Descripción**: Devuelve reglas de validación para crear un autor.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
  - `success` (boolean)
  - `data.validation_rules` (object)
  - `message` (string)
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "validation_rules": {
      "name": "required|string|max:255",
      "last_name": "nullable|string|max:255",
      "email": "required|email|max:255|unique:authors,email",
      "specialty": "nullable|string|max:255"
    }
  },
  "message": "Create form data retrieved successfully"
}
```

---

### 3. Crear un nuevo autor
- **URL**: `/api/authors`
- **Método**: `POST`
- **Content-Type**: `application/json`
- **Descripción**: Crea un autor.
- **Lo que el front debe enviar**:
  - `name` (string, requerido)
  - `last_name` (string, opcional)
  - `email` (string, requerido, único)
  - `specialty` (string, opcional)
- **Ejemplo de solicitud**:
```json
{
  "name": "Jane",
  "last_name": "Roe",
  "email": "jane@example.com",
  "specialty": "Fullstack"
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 2,
    "name": "Jane",
    "last_name": "Roe",
    "email": "jane@example.com",
    "specialty": "Fullstack",
    "created_at": "2025-01-15T12:00:00.000000Z",
    "updated_at": "2025-01-15T12:00:00.000000Z"
  },
  "message": "Author creado exitosamente."
}
```

---

### 4. Obtener un autor específico
- **URL**: `/api/authors/{id}`
- **Método**: `GET`
- **Descripción**: Devuelve los datos de un autor por ID.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John",
    "last_name": "Doe",
    "email": "john@example.com",
    "specialty": "Backend",
    "created_at": "2025-01-15T00:00:00.000000Z",
    "updated_at": "2025-01-15T00:00:00.000000Z"
  },
  "message": "Author retrieved successfully"
}
```

---

### 5. Obtener datos para editar autor
- **URL**: `/api/authors/{id}/edit`
- **Método**: `GET`
- **Descripción**: Devuelve el autor y reglas de validación para edición.
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "author": {
      "id": 1,
      "name": "John",
      "last_name": "Doe",
      "email": "john@example.com",
      "specialty": "Backend",
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    },
    "validation_rules": {
      "name": "required|string|max:255",
      "last_name": "nullable|string|max:255",
      "email": "required|email|max:255|unique:authors,email,1",
      "specialty": "nullable|string|max:255"
    }
  },
  "message": "Edit form data retrieved successfully"
}
```

---

### 6. Actualizar un autor
- **URL**: `/api/authors/{id}`
- **Método**: `PUT` o `PATCH`
- **Content-Type**: `application/json`
- **Descripción**: Actualiza los datos del autor.
- **Lo que el front debe enviar**:
  - `name` (string, requerido)
  - `last_name` (string, opcional)
  - `email` (string, requerido, único excepto el propio)
  - `specialty` (string, opcional)
- **Ejemplo de solicitud**:
```json
{
  "name": "John",
  "last_name": "Doe",
  "email": "john.updated@example.com",
  "specialty": "Backend"
}
```
- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John",
    "last_name": "Doe",
    "email": "john.updated@example.com",
    "specialty": "Backend",
    "created_at": "2025-01-15T00:00:00.000000Z",
    "updated_at": "2025-01-15T12:30:00.000000Z"
  },
  "message": "Author actualizado exitosamente."
}
```

---

### 7. Eliminar un autor
- **URL**: `/api/authors/{id}`
- **Método**: `DELETE`
- **Descripción**: Elimina un autor existente.
- **Lo que el front debe enviar**: Nada.
- **Lo que el back envía al front**:
```json
{
  "success": true,
  "message": "Author eliminado exitosamente."
}
```

---

## ⚠️ Errores Comunes - AUTHORS

### Códigos de Estado HTTP:
- **200**: OK - Operación exitosa
- **201**: Created - Recurso creado exitosamente
- **404**: Not Found - Author no encontrado
- **422**: Unprocessable Entity - Error de validación
- **500**: Internal Server Error - Error del servidor

### Ejemplo de errores de validación (422):
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": [
      "The email has already been taken."
    ],
    "name": [
      "The name field is required."
    ]
  }
}
```

### Error 404:
```json
{
  "success": false,
  "message": "Author not found"
}
```

---


---

## 📄 **ENDPOINTS DE PAGINACIÓN**

Los endpoints de paginación proporcionan funcionalidades avanzadas de listado con búsqueda, filtrado y ordenamiento para diplomas, cursos, módulos y materiales. Todos siguen un patrón consistente y devuelven respuestas estructuradas con metadatos de paginación y opciones de filtros.

---

## 🎓 **Endpoint de Paginación - DIPLOMAS**

### Obtener diplomas paginados
- **URL**: `/api/diplomas/paginated`
- **Método**: `GET`
- **Descripción**: Devuelve diplomas paginados con capacidades avanzadas de búsqueda, filtrado y ordenamiento.
- **Lo que el front puede enviar (todos opcionales)**:
  - `per_page` (integer, 5-100): Número de elementos por página. Default: 15.
  - `page` (integer): Página actual. Default: 1.
  - `search` (string): Búsqueda en título, descripción y notas (case-insensitive).
  - `sort_by` (string): Campo de ordenamiento. Opciones: `title`, `creation_date`, `duration`. Default: `created_at`.
  - `sort_direction` (string): Dirección de ordenamiento. Opciones: `asc`, `desc`. Default: `desc`.

### **🚀 FILTROS AVANZADOS IMPLEMENTADOS**:
  - `academic_areas` (string): IDs de áreas académicas separados por comas. Ejemplo: `"1,2,3"` para filtrar por múltiples áreas.
  - `topics` (string): IDs de temas separados por comas. Ejemplo: `"5,7,9"` para filtrar por múltiples temas.
  - `creation_date` (date): Fecha exacta de creación. Formato: YYYY-MM-DD.
  - `creation_date_from` (date): Fecha de inicio para filtrado por rango. Formato: YYYY-MM-DD.
  - `creation_date_to` (date): Fecha de fin para filtrado por rango. Formato: YYYY-MM-DD.
  - `duration` (string): Duración específica para filtrar. Ejemplo: `"6 meses"`.

- **Lo que el back envía al front**:
  - `data` (array): Lista de diplomas transformados.
  - `meta` (object): Metadatos de paginación.
  - `links` (object): Enlaces de navegación.
  - `applied_filters` (object): Filtros aplicados actualmente.
  - `available_filters` (object): Opciones disponibles para filtros.

- **Ejemplos de solicitud**:

**Solicitud básica:**
```
GET /api/diplomas/paginated?per_page=10&search=programacion&sort_by=title&sort_direction=asc
```

**🔥 NUEVO - Filtros múltiples con arrays:**
```
GET /api/diplomas/paginated?per_page=15&academic_areas=1,2,3&topics=5,7,9&creation_date_from=2024-01-01&creation_date_to=2024-12-31&duration=6 meses
```

**Filtro por múltiples áreas académicas:**
```
GET /api/diplomas/paginated?academic_areas=1,2,5&search=javascript
```

**Filtro por rango de fechas:**
```
GET /api/diplomas/paginated?creation_date_from=2024-06-01&creation_date_to=2024-12-31
```

- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "message": "Diplomas retrieved successfully",
  "data": {
    "data": [
      {
        "id": 10,
        "version": "3.4",
        "title": "Diploma en Programación Avanzada",
        "creation_date": "2025-01-12T17:37:37.000000Z",
        "duration": "6 meses",
        "description": "Curso completo de programación moderna",
        "enrollment_requirements": "Conocimientos básicos",
        "certification_requirements": "Proyecto final",
        "notes": "Incluye certificación",
        "foto": "http://127.0.0.1:8000/storage/uploads/diploma.jpg",
        "topic": {
          "id": 2,
          "name": "Programación"
        },
        "academic_areas": [
          {"id": 1, "name": "Informática"}
        ],
        "authors": [],
        "courses": [],
        "modules": [],
        "materials": [],
        "created_at": "2025-10-01T17:37:37.000000Z",
        "updated_at": "2025-10-01T17:37:37.000000Z"
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 3,
      "per_page": 15,
      "total": 25,
      "from": 1,
      "to": 15,
      "has_more_pages": true,
      "next_page_url": "http://127.0.0.1:8000/api/diplomas/paginated?page=2",
      "prev_page_url": null
    },
    "applied_filters": [
      {
        "type": "academic_area",
        "value": "1",
        "label": "Informática",
        "removable": true
      }
    ],
    "filters": {
      "search": "programacion",
      "academic_area_id": null,
      "topic_id": null,
      "creation_date": null,
      "creation_date_from": null,
      "creation_date_to": null,
      "duration": null,
      "sort_by": "created_at",
      "sort_direction": "desc",
      "per_page": 15
    }
  }
}
```

### **📊 Explicación de `applied_filters` y `filters`:**

#### **🏷️ `applied_filters` - Para mostrar filtros activos:**
```javascript
// Array de objetos que representa filtros activos
"applied_filters": [
  {
    "type": "academic_area",     // Tipo de filtro
    "value": "1",                // Valor del filtro
    "label": "Informática",      // Texto para mostrar al usuario
    "removable": true            // Si se puede quitar
  }
]

// Uso en el frontend:
function renderActiveTags(appliedFilters) {
  let html = '';
  appliedFilters.forEach(filter => {
    html += `<span class="filter-tag">
      ${filter.label} 
      <button onclick="removeFilter('${filter.type}', '${filter.value}')">×</button>
    </span>`;
  });
  return html;
}
```

#### **⚙️ `filters` - Para mantener estado del formulario:**
```javascript
// Objeto con todos los parámetros actuales
"filters": {
  "search": "programacion",      // Valor actual del campo de búsqueda
  "academic_area_id": null,      // ID del área académica seleccionada
  "topic_id": null,              // ID del tema seleccionado
  "creation_date": null,         // Fecha exacta
  "creation_date_from": null,    // Fecha desde
  "creation_date_to": null,      // Fecha hasta
  "duration": null,              // Duración seleccionada
  "sort_by": "created_at",       // Campo de ordenamiento
  "sort_direction": "desc",      // Dirección de ordenamiento
  "per_page": 15                 // Elementos por página
}

// Uso en el frontend:
function restoreFormState(filters) {
  document.getElementById('search').value = filters.search || '';
  document.getElementById('area-select').value = filters.academic_area_id || '';
  document.getElementById('topic-select').value = filters.topic_id || '';
  document.getElementById('sort-by').value = filters.sort_by;
  document.getElementById('sort-direction').value = filters.sort_direction;
}
```

#### **💡 Beneficios para el Frontend:**
1. **Estado Persistente**: Al navegar entre páginas, el formulario mantiene los filtros
2. **UX Mejorada**: El usuario ve claramente qué filtros están activos
3. **Filtros Removibles**: Puede quitar filtros específicos haciendo clic en "×"
4. **Sincronización**: Formulario y tags siempre están sincronizados

---

## 📚 **Endpoint de Paginación - CURSOS**

### Obtener cursos paginados
- **URL**: `/api/courses/paginated`
- **Método**: `GET`
- **Descripción**: Devuelve cursos paginados con capacidades avanzadas de búsqueda, filtrado y ordenamiento.
- **Lo que el front puede enviar (todos opcionales)**:
  - `per_page` (integer, 5-100): Número de elementos por página. Default: 15.
  - `page` (integer): Página actual. Default: 1.
  - `search` (string): Búsqueda en título y descripción (case-insensitive).
  - `sort_by` (string): Campo de ordenamiento. Opciones: `title`, `creation_date`, `duration`. Default: `created_at`.
  - `sort_direction` (string): Dirección de ordenamiento. Opciones: `asc`, `desc`. Default: `desc`.

### **🚀 FILTROS AVANZADOS IMPLEMENTADOS**:
  - `academic_areas` (string): IDs de áreas académicas separados por comas. Ejemplo: `"1,2,3"` para filtrar por múltiples áreas.
  - `topics` (string): IDs de temas separados por comas. Ejemplo: `"5,7,9"` para filtrar por múltiples temas.
  - `creation_date` (date): Fecha exacta de creación. Formato: YYYY-MM-DD.
  - `creation_date_from` (date): Fecha de inicio para filtrado por rango. Formato: YYYY-MM-DD.
  - `creation_date_to` (date): Fecha de fin para filtrado por rango. Formato: YYYY-MM-DD.
  - `duration` (string): Duración específica para filtrar. Ejemplo: `"8 semanas"`.

- **Lo que el back envía al front**:
  - Estructura idéntica a diplomas con data, meta, links, applied_filters y available_filters.

- **Ejemplos de solicitud**:

**Solicitud básica:**
```
GET /api/courses/paginated?per_page=15&search=javascript&sort_by=title
```

**🔥 NUEVO - Filtros múltiples con arrays:**
```
GET /api/courses/paginated?per_page=20&academic_areas=1,2&topics=1,3,5&creation_date_from=2024-01-01&creation_date_to=2024-12-31&duration=8 semanas
```

**Filtro por múltiples temas:**
```
GET /api/courses/paginated?topics=1,3,5,7&search=desarrollo
```

**Filtro combinado con ordenamiento:**
```
GET /api/courses/paginated?academic_areas=1,2&sort_by=created_at&sort_direction=desc
```

- **Respuesta de ejemplo**:
```json
{
  "success": true,
  "message": "Courses retrieved successfully",
  "data": {
    "data": [
      {
        "id": 1,
        "version": "1.0",
        "title": "Curso de JavaScript Avanzado",
        "creation_date": "2025-01-15T00:00:00.000000Z",
        "duration": "8 semanas",
        "description": "Domina JavaScript con técnicas modernas",
        "enrollment_requirements": "JavaScript básico",
        "certification_requirements": "Proyecto final",
        "notes": "Incluye ejercicios",
        "foto": "http://127.0.0.1:8000/storage/uploads/course.jpg",
        "topic": {
          "id": 1,
          "name": "Programación Web"
        },
        "academic_areas": [
          {"id": 1, "name": "Informática"}
        ],
        "authors": [],
        "modules": [],
        "materials": [],
        "created_at": "2025-01-15T00:00:00.000000Z",
        "updated_at": "2025-01-15T00:00:00.000000Z"
      }
    ],
    "pagination": {
      "current_page": 1,
      "last_page": 2,
      "per_page": 15,
      "total": 20,
      "from": 1,
      "to": 15,
      "has_more_pages": true,
      "next_page_url": "http://127.0.0.1:8000/api/courses/paginated?page=2",
      "prev_page_url": null
    },
    "applied_filters": [
      {
        "type": "academic_area",
        "value": "1",
        "label": "Informática",
        "removable": true
      }
    ],
    "filters": {
      "search": "javascript",
      "academic_areas": "1,2",
      "topics": "1,3",
      "creation_date": null,
      "creation_date_from": null,
      "creation_date_to": null,
      "duration": null,
      "sort_by": "created_at",
      "sort_direction": "desc",
      "per_page": 15
    }
  }
}
```

---

## 📖 **Endpoint de Paginación - MÓDULOS**

### Obtener módulos paginados
- **URL**: `/api/modules/paginated`
- **Método**: `GET`
- **Descripción**: Devuelve módulos paginados con capacidades avanzadas de búsqueda, filtrado y ordenamiento específicos para módulos.
- **Lo que el front puede enviar (todos opcionales)**:
  - `per_page` (integer, 5-100): Número de elementos por página. Default: 15.
  - `page` (integer): Página actual. Default: 1.
  - `search` (string): Búsqueda en título y descripción (case-insensitive).
  - `sort_by` (string): Campo de ordenamiento. Opciones: `title`, `creation_date`. Default: `created_at`.
  - `sort_direction` (string): Dirección de ordenamiento. Opciones: `asc`, `desc`. Default: `desc`.
  - `tipo` (string): Tipo de módulo para filtrar.
  - `area_academica` (integer): ID del área académica para filtrar.
  - `tema` (integer): ID del tema para filtrar.
  - `autor` (integer): ID del autor para filtrar.
  - `fecha` (date): Fecha de creación para filtrar (formato: YYYY-MM-DD).

- **Lo que el back envía al front**:
  - Estructura similar con filtros específicos para módulos.

- **Ejemplo de solicitud**:
```
GET /api/modules/paginated?per_page=12&search=react&sort_by=title&tipo=Avanzado&area_academica=1
```

- **Respuesta de ejemplo**:
```json
{
  "data": [
    {
      "id": 1,
      "version": "1.0", 
      "title": "Módulo de React Avanzado",
      "description": "Conceptos avanzados de React",
      "creation_date": "2025-01-15T00:00:00.000000Z",
      "enrollment_requirements": "React básico",
      "certification_requirements": "Proyecto complejo",
      "notes": "Incluye hooks y context",
      "foto": "http://127.0.0.1:8000/storage/uploads/module.jpg",
      "academic_areas": [
        {"id": 1, "name": "Informática"}
      ],
      "topics": [
        {"id": 1, "name": "Programación Web"}
      ],
      "authors": [
        {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"}
      ],
      "materials": [
        {"id": 1, "title": "Guía React", "format": "PDF", "url": "https://example.com/react.pdf"}
      ],
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 3,
    "per_page": 12,
    "to": 12,
    "total": 30
  },
  "links": {
    "first": "http://127.0.0.1:8000/api/modules/paginated?page=1",
    "last": "http://127.0.0.1:8000/api/modules/paginated?page=3",
    "prev": null,
    "next": "http://127.0.0.1:8000/api/modules/paginated?page=2"
  },
  "applied_filters": {
    "search": "react",
    "tipo": "Avanzado",
    "area_academica": 1,
    "tema": null,
    "autor": null,
    "fecha": null
  },
  "available_filters": {
    "tipo": ["Básico", "Intermedio", "Avanzado", "Especialización"],
    "area_academica": [
      {"id": 1, "name": "Informática"},
      {"id": 2, "name": "Diseño"}
    ],
    "tema": [
      {"id": 1, "name": "Programación Web"},
      {"id": 2, "name": "Frontend"}
    ],
    "autor": [
      {"id": 1, "name": "Juan", "last_name": "Pérez", "email": "juan@example.com"}
    ],
    "fecha": "date_range"
  }
}
```

---

## 📄 **Endpoint de Paginación - MATERIALES**

### Obtener materiales paginados
- **URL**: `/api/materials/paginated`
- **Método**: `GET`
- **Descripción**: Devuelve materiales paginados con capacidades avanzadas de búsqueda, filtrado y ordenamiento específicos para materiales.
- **Lo que el front puede enviar (todos opcionales)**:
  - `per_page` (integer, 5-100): Número de elementos por página. Default: 15.
  - `page` (integer): Página actual. Default: 1.
  - `search` (string): Búsqueda en título y descripción (case-insensitive).
  - `sort_by` (string): Campo de ordenamiento. Opciones: `title`, `created_at`, `format`. Default: `created_at`.
  - `sort_direction` (string): Dirección de ordenamiento. Opciones: `asc`, `desc`. Default: `desc`.
  - `tipo` (string): Tipo de material. Opciones: `Diplomatura`, `Curso`, `Módulo`, `Material`.
  - `referencias` (string): Referencias del material. Opciones: `Ref_Diplomaturas`, `Ref_Cursos`, `Ref_Módulos`.
  - `formato` (string): Formato del material. Opciones: `PDF`, `Video`, `Link externo`, `Img`.
  - `fecha_dictado` (date): Fecha de dictado para filtrar (formato: YYYY-MM-DD).

- **Lo que el back envía al front**:
  - Estructura similar con filtros específicos para materiales.

- **Ejemplo de solicitud**:
```
GET /api/materials/paginated?per_page=20&search=tutorial&sort_by=format&formato=PDF&tipo=Curso
```

- **Respuesta de ejemplo**:
```json
{
  "data": [
    {
      "id": 1,
      "title": "Tutorial de JavaScript",
      "slug": "tutorial-de-javascript",
      "description": "Guía completa de JavaScript",
      "format": "PDF",
      "url": "https://example.com/tutorial-js.pdf",
      "modules": [
        {"id": 1, "title": "Módulo JS Básico", "description": "Fundamentos"}
      ],
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 2,
    "per_page": 20,
    "to": 20,
    "total": 35
  },
  "links": {
    "first": "http://127.0.0.1:8000/api/materials/paginated?page=1",
    "last": "http://127.0.0.1:8000/api/materials/paginated?page=2",
    "prev": null,
    "next": "http://127.0.0.1:8000/api/materials/paginated?page=2"
  },
  "applied_filters": {
    "search": "tutorial",
    "tipo": "Curso",
    "referencias": null,
    "formato": "PDF",
    "fecha_dictado": null
  },
  "available_filters": {
    "tipo": ["Diplomatura", "Curso", "Módulo", "Material"],
    "referencias": ["Ref_Diplomaturas", "Ref_Cursos", "Ref_Módulos"],
    "formato": ["PDF", "Video", "Link externo", "Img"],
    "fecha_dictado": "date_range"
  }
}
```

---

## � **NUEVOS FILTROS AVANZADOS CON ARRAYS - DIPLOMAS Y CURSOS**

### **📋 Resumen de Nuevas Funcionalidades:**

Los endpoints de paginación de **diplomas** y **cursos** ahora soportan filtros avanzados con **selecciones múltiples** usando parámetros de array.

#### **🎯 Cambios Importantes:**
1. **Filtros con Arrays**: Ahora puedes seleccionar múltiples valores para áreas académicas y temas
2. **Formato de Parámetros**: Los IDs se envían como strings separados por comas: `"1,2,3"`
3. **Respuesta Mejorada**: `applied_filters` devuelve array de objetos con información detallada de cada filtro
4. **Rangos de Fechas**: Soporte para filtrar por fecha exacta o rango de fechas de creación

---

### **📝 Parámetros Actualizados:**

#### **Para Diplomas (`/api/diplomas/paginated`):**
```javascript
// ✅ IMPLEMENTADO - Múltiples selecciones
academic_areas: "1,2,3"        // Múltiples áreas académicas
topics: "5,7,9"                // Múltiples temas
creation_date: "2024-06-15"    // Fecha exacta
creation_date_from: "2024-01-01"  // Fecha inicio
creation_date_to: "2024-12-31"    // Fecha fin
duration: "6 meses"            // Duración específica

// 📖 Parámetros de paginación (sin cambios)
per_page: 15                   // Elementos por página
page: 1                        // Página actual
search: "programacion"         // Búsqueda de texto
sort_by: "title"              // Campo de ordenamiento
sort_direction: "asc"         // Dirección de ordenamiento
```

#### **Para Cursos (`/api/courses/paginated`):**
```javascript
// ✅ IMPLEMENTADO - Misma funcionalidad que diplomas
academic_areas: "1,2,4"        // Múltiples áreas académicas  
topics: "2,5,8"                // Múltiples temas
creation_date: "2024-06-15"    // Fecha exacta
creation_date_from: "2024-06-01"  // Fecha inicio
creation_date_to: "2024-12-31"    // Fecha fin
duration: "8 semanas"          // Duración específica
```

---

### **🔥 Ejemplos Prácticos de Uso:**

#### **Ejemplo 1: Filtro por múltiples áreas académicas**
```javascript
const url = '/api/diplomas/paginated?academic_areas=1,2,3&per_page=20';

// Esto filtrará diplomas que pertenezcan a cualquiera de las áreas 1, 2, o 3
fetch(url)
  .then(response => response.json())
  .then(data => {
    console.log('Diplomas encontrados:', data.data);
    console.log('Filtros aplicados:', data.applied_filters);
    // applied_filters.academic_areas será: [1, 2, 3]
  });
```

#### **Ejemplo 2: Combinación de filtros múltiples**
```javascript
const params = new URLSearchParams({
  academic_areas: '1,3,5',           // Informática, Diseño, Administración
  topics: '2,7,9',                   // Programación, Python, Machine Learning
  creation_date_from: '2024-01-01',
  creation_date_to: '2024-12-31',
  duration: '6 meses',
  search: 'avanzado',
  per_page: 25,
  sort_by: 'created_at',
  sort_direction: 'desc'
});

const url = `/api/diplomas/paginated?${params.toString()}`;
```

#### **Ejemplo 3: Filtro por rango de fechas solamente**
```javascript
const dateRangeFilter = {
  creation_date_from: '2024-06-01',
  creation_date_to: '2024-12-31',
  per_page: 15
};

const url = `/api/courses/paginated?${new URLSearchParams(dateRangeFilter)}`;
```

---

### **📊 Respuesta Actualizada - `applied_filters`:**

#### **Estructura Real Implementada:**
```json
"applied_filters": [
  {
    "type": "academic_area",
    "value": "1",
    "label": "Informática",
    "removable": true
  },
  {
    "type": "topic",
    "value": "5", 
    "label": "JavaScript",
    "removable": true
  },
  {
    "type": "date_range",
    "value": "2024-01-01|2024-12-31",
    "label": "Rango: Desde 2024-01-01 hasta 2024-12-31",
    "removable": true
  },
  {
    "type": "duration",
    "value": "6 meses",
    "label": "Duración: 6 meses", 
    "removable": true
  }
]
```

#### **Estructura `filters` (parámetros actuales):**
```json
"filters": {
  "search": "programacion",
  "academic_areas": "1,2,3",      // String con IDs separados por comas
  "topics": "5,7",                // String con IDs separados por comas
  "creation_date": null,          // Fecha exacta
  "creation_date_from": "2024-01-01",  // Fecha inicio
  "creation_date_to": "2024-12-31",    // Fecha fin
  "duration": "6 meses",
  "sort_by": "created_at",
  "sort_direction": "desc",
  "per_page": 15
}
```

---

### **🎨 Implementación Frontend - Selectores Múltiples:**

#### **HTML para Filtros Múltiples:**
```html
<!-- Áreas Académicas (Selección Múltiple) -->
<div class="filter-group">
  <label>Áreas Académicas:</label>
  <select id="academic-areas-filter" multiple>
    <option value="1">Informática</option>
    <option value="2">Matemáticas</option>
    <option value="3">Diseño</option>
    <option value="4">Ingeniería</option>
    <option value="5">Administración</option>
  </select>
</div>

<!-- Temas (Selección Múltiple) -->
<div class="filter-group">
  <label>Temas:</label>
  <select id="topics-filter" multiple>
    <option value="1">Algoritmos</option>
    <option value="2">Programación</option>
    <option value="5">JavaScript</option>
    <option value="7">Python</option>
    <option value="9">Machine Learning</option>
  </select>
</div>

<!-- Rango de Fechas -->
<div class="filter-group">
  <label>Fecha de Creación:</label>
  <input type="date" id="date-start" placeholder="Desde">
  <input type="date" id="date-end" placeholder="Hasta">
</div>
```

#### **JavaScript para Manejar Filtros Múltiples:**
```javascript
class AdvancedFilterManager {
  constructor(endpoint) {
    this.endpoint = endpoint;
    this.appliedFilters = {};
  }

  // Recopilar valores de filtros múltiples
  gatherFilters() {
    const filters = {};

    // Áreas académicas múltiples
    const academicAreasSelect = document.getElementById('academic-areas-filter');
    const selectedAreas = Array.from(academicAreasSelect.selectedOptions)
                              .map(option => option.value);
    if (selectedAreas.length > 0) {
      filters.academic_areas = selectedAreas.join(',');
    }

    // Temas múltiples
    const topicsSelect = document.getElementById('topics-filter');
    const selectedTopics = Array.from(topicsSelect.selectedOptions)
                                .map(option => option.value);
    if (selectedTopics.length > 0) {
      filters.topics = selectedTopics.join(',');
    }

    // Rango de fechas
    const dateStart = document.getElementById('date-start').value;
    const dateEnd = document.getElementById('date-end').value;
    if (dateStart) filters.creation_date_from = dateStart;
    if (dateEnd) filters.creation_date_to = dateEnd;

    // Búsqueda de texto
    const searchInput = document.getElementById('search-input');
    if (searchInput.value) filters.search = searchInput.value;

    return filters;
  }

  // Aplicar filtros y cargar datos
  async applyFilters(page = 1) {
    const filters = this.gatherFilters();
    filters.page = page;
    filters.per_page = 15;

    const params = new URLSearchParams(filters);
    const url = `${this.endpoint}?${params.toString()}`;

    try {
      const response = await fetch(url);
      const result = await response.json();
      
      if (response.ok) {
        this.displayResults(result.data);
        this.updatePagination(result.meta, result.links);
        this.updateAppliedFiltersDisplay(result.applied_filters);
      } else {
        console.error('Error:', result.message);
      }
    } catch (error) {
      console.error('Network error:', error);
    }
  }

  // Mostrar filtros aplicados actualmente
  updateAppliedFiltersDisplay(appliedFilters) {
    const container = document.getElementById('applied-filters-display');
    let html = '<div class="applied-filters"><h4>Filtros Activos:</h4>';

    if (Array.isArray(appliedFilters) && appliedFilters.length > 0) {
      appliedFilters.forEach(filter => {
        html += `<span class="filter-tag" data-type="${filter.type}" data-value="${filter.value}">
          ${filter.label}
          <button onclick="removeFilter('${filter.type}', '${filter.value}')">×</button>
        </span>`;
      });
    } else {
      html += '<em>Sin filtros aplicados</em>';
    }

    html += '</div>';
    container.innerHTML = html;
  }

  // Limpiar todos los filtros
  clearAllFilters() {
    document.getElementById('academic-areas-filter').selectedIndex = -1;
    document.getElementById('topics-filter').selectedIndex = -1;
    document.getElementById('date-start').value = '';
    document.getElementById('date-end').value = '';
    document.getElementById('search-input').value = '';
    
    this.applyFilters(1);
  }
}

// Inicializar managers para diplomas y cursos
const diplomasFilterManager = new AdvancedFilterManager('/api/diplomas/paginated');
const coursesFilterManager = new AdvancedFilterManager('/api/courses/paginated');
```

#### **CSS para Selectores Múltiples:**
```css
.filter-group {
  margin-bottom: 15px;
}

.filter-group label {
  display: block;
  font-weight: bold;
  margin-bottom: 5px;
}

select[multiple] {
  height: 100px;
  width: 100%;
  padding: 8px;
  border: 1px solid #ddd;
  border-radius: 4px;
}

.filter-tag {
  display: inline-block;
  background: #007cba;
  color: white;
  padding: 4px 8px;
  border-radius: 12px;
  font-size: 12px;
  margin: 2px;
}

.applied-filters {
  margin: 15px 0;
  padding: 10px;
  background: #f8f9fa;
  border-radius: 5px;
}
```

---

### **⚠️ Notas Importantes para el Frontend:**

1. **Formato de Parámetros**: Los arrays se envían como strings separados por comas (`"1,2,3"`)
2. **Respuesta**: Los `applied_filters` contienen array de objetos con `type`, `value`, `label` y `removable`
3. **Filtros Disponibles**: Solo áreas académicas, temas, fechas y duración (no autores)
4. **Fechas**: Usar `creation_date_from` y `creation_date_to` para rangos, `creation_date` para fecha exacta
5. **UX**: Cada filtro tiene información para mostrarlo como tag removible individualmente

---

## �🔧 **Características Comunes de Todos los Endpoints de Paginación**

### **Validaciones de Parámetros:**
- `per_page`: Mínimo 5, máximo 100
- `sort_by`: Solo campos permitidos específicos para cada endpoint
- `sort_direction`: Solo `asc` o `desc`
- `page`: Número entero positivo

### **Respuestas de Error:**

#### **422 - Error de Validación:**
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "per_page": ["El campo per page debe ser al menos 5."],
    "sort_by": ["El sort by seleccionado no es válido."],
    "sort_direction": ["El sort direction seleccionado no es válido."]
  }
}
```

#### **500 - Error del Servidor:**
```json
{
  "message": "Error interno del servidor"
}
```

---

## 💡 **Notas Importantes para Frontend - Paginación**

### **1. Filtros Persistentes:**
- Los filtros aplicados se mantienen en `applied_filters`
- Use estos valores para mantener el estado del formulario de filtros
- Los filtros disponibles en `available_filters` se actualizan dinámicamente

### **2. Navegación:**
- Use los enlaces en `links` para navegación de páginas
- `meta` contiene toda la información de paginación necesaria
- Los parámetros de URL se mantienen entre páginas

### **3. Búsqueda:**
- La búsqueda es case-insensitive
- Busca en múltiples campos (título, descripción, etc.)
- Se puede combinar con filtros

### **4. Ordenamiento:**
- Campos de ordenamiento varían por endpoint
- Dirección predeterminada es descendente (`desc`)
- Se mantiene entre páginas

### **5. Performance:**
- Use `per_page` apropiado según la UI (5-100)
- Los resultados incluyen solo relaciones necesarias
- Respuestas optimizadas para carga rápida

---

## 🚀 **Ejemplos de Uso Completo (JavaScript) - Paginación**

### **Implementación de Paginación con Filtros:**
```javascript
class PaginationManager {
  constructor(endpoint, containerId) {
    this.endpoint = endpoint;
    this.container = document.getElementById(containerId);
    this.currentFilters = {};
    this.currentPage = 1;
  }
  
  async loadData(page = 1, filters = {}) {
    try {
      // Construir URL con parámetros
      const params = new URLSearchParams({
        page: page,
        per_page: 15,
        ...this.currentFilters,
        ...filters
      });
      
      const response = await fetch(`${this.endpoint}?${params}`);
      const result = await response.json();
      
      if (response.ok) {
        this.renderData(result.data);
        this.renderPagination(result.meta, result.links);
        this.renderFilters(result.available_filters, result.applied_filters);
        this.currentPage = result.meta.current_page;
      } else {
        this.showError(result.message || 'Error al cargar datos');
      }
    } catch (error) {
      this.showError('Error de conexión');
      console.error('Error:', error);
    }
  }
  
  renderData(data) {
    let html = '<div class="items-grid">';
    data.forEach(item => {
      html += `
        <div class="item-card" data-id="${item.id}">
          <h3>${item.title}</h3>
          <p>${item.description}</p>
          ${item.foto ? `<img src="${item.foto}" alt="${item.title}" />` : ''}
          <div class="item-meta">
            <span class="date">${new Date(item.created_at).toLocaleDateString()}</span>
            ${item.duration ? `<span class="duration">${item.duration}</span>` : ''}
          </div>
        </div>
      `;
    });
    html += '</div>';
    this.container.innerHTML = html;
  }
  
  renderPagination(meta, links) {
    let paginationHtml = '<div class="pagination">';
    
    // Botón anterior
    if (links.prev) {
      paginationHtml += `<button onclick="paginationManager.loadData(${meta.current_page - 1})">&laquo; Anterior</button>`;
    }
    
    // Números de página
    for (let i = 1; i <= meta.last_page; i++) {
      const activeClass = i === meta.current_page ? 'active' : '';
      paginationHtml += `<button class="${activeClass}" onclick="paginationManager.loadData(${i})">${i}</button>`;
    }
    
    // Botón siguiente
    if (links.next) {
      paginationHtml += `<button onclick="paginationManager.loadData(${meta.current_page + 1})">Siguiente &raquo;</button>`;
    }
    
    paginationHtml += '</div>';
    paginationHtml += `<div class="pagination-info">Mostrando ${meta.from} a ${meta.to} de ${meta.total} resultados</div>`;
    
    document.getElementById('pagination-container').innerHTML = paginationHtml;
  }
  
  renderFilters(availableFilters, appliedFilters) {
    const filtersContainer = document.getElementById('filters-container');
    let filtersHtml = '<div class="filters-form">';
    
    // Campo de búsqueda
    filtersHtml += `
      <div class="filter-group">
        <label>Buscar:</label>
        <input type="text" id="search-input" value="${appliedFilters.search || ''}" 
               placeholder="Buscar por título, descripción..." />
      </div>
    `;
    
    // Generar filtros dinámicamente
    Object.keys(availableFilters).forEach(filterKey => {
      const options = availableFilters[filterKey];
      if (Array.isArray(options)) {
        filtersHtml += `
          <div class="filter-group">
            <label>${filterKey.replace('_', ' ').toUpperCase()}:</label>
            <select id="filter-${filterKey}">
              <option value="">Todos</option>
              ${options.map(option => `
                <option value="${option.id || option}" 
                        ${appliedFilters[filterKey] == (option.id || option) ? 'selected' : ''}>
                  ${option.name || option}
                </option>
              `).join('')}
            </select>
          </div>
        `;
      }
    });
    
    filtersHtml += `
      <div class="filter-actions">
        <button onclick="paginationManager.applyFilters()">Filtrar</button>
        <button onclick="paginationManager.clearFilters()">Limpiar</button>
      </div>
    </div>`;
    
    filtersContainer.innerHTML = filtersHtml;
  }
  
  applyFilters() {
    const filters = {};
    
    // Obtener valor de búsqueda
    const searchValue = document.getElementById('search-input').value;
    if (searchValue) filters.search = searchValue;
    
    // Obtener valores de filtros
    const filterSelects = document.querySelectorAll('[id^="filter-"]');
    filterSelects.forEach(select => {
      const filterName = select.id.replace('filter-', '');
      if (select.value) filters[filterName] = select.value;
    });
    
    this.currentFilters = filters;
    this.loadData(1, filters);
  }
  
  clearFilters() {
    this.currentFilters = {};
    document.getElementById('search-input').value = '';
    const filterSelects = document.querySelectorAll('[id^="filter-"]');
    filterSelects.forEach(select => select.value = '');
    this.loadData(1);
  }
  
  showError(message) {
    this.container.innerHTML = `<div class="error-message">${message}</div>`;
  }
}

// Inicializar para diferentes endpoints
const diplomasPagination = new PaginationManager('/api/diplomas/paginated', 'diplomas-container');
const coursesPagination = new PaginationManager('/api/courses/paginated', 'courses-container');
const modulesPagination = new PaginationManager('/api/modules/paginated', 'modules-container');
const materialsPagination = new PaginationManager('/api/materials/paginated', 'materials-container');

// Cargar datos iniciales
diplomasPagination.loadData();
```

### **Ejemplo de Búsqueda con Debounce:**
```javascript
// Implementar búsqueda con debounce para mejor performance
function setupSearchDebounce() {
  let searchTimeout;
  const searchInput = document.getElementById('search-input');
  
  searchInput.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
      paginationManager.applyFilters();
    }, 300); // 300ms de delay
  });
}
```

### **Ejemplo de URL State Management:**
```javascript
// Mantener estado en la URL para permitir compartir enlaces
class URLStateManager {
  static updateURL(filters, page) {
    const params = new URLSearchParams();
    if (page > 1) params.set('page', page);
    
    Object.keys(filters).forEach(key => {
      if (filters[key]) params.set(key, filters[key]);
    });
    
    const newURL = `${window.location.pathname}${params.toString() ? '?' + params.toString() : ''}`;
    window.history.pushState({}, '', newURL);
  }
  
  static getInitialState() {
    const params = new URLSearchParams(window.location.search);
    const filters = {};
    const page = parseInt(params.get('page')) || 1;
    
    params.forEach((value, key) => {
      if (key !== 'page') filters[key] = value;
    });
    
    return { filters, page };
  }
}
```

---

## 🔍 **ENDPOINTS DE BÚSQUEDA GLOBAL**

### 🌐 **Búsqueda Global Paginada**

#### **Endpoint**: `/api/search`
- **Método**: `GET`
- **Descripción**: Realiza una búsqueda global a través de todas las entidades (diplomas, cursos, módulos, materiales) con paginación completa.

#### **Parámetros de Query:**
- `query` (string, **obligatorio**, min: 2, max: 255): Término de búsqueda
- `page` (integer, opcional, min: 1): Página actual (por defecto: 1)
- `per_page` (integer, opcional, min: 5, max: 50): Elementos por página (por defecto: 15)
- `entity_type` (string, opcional): Filtrar por tipo de entidad (`diplomas`, `courses`, `modules`, `materials`)

#### **Ejemplo de Solicitud:**
```javascript
// Búsqueda general
fetch('/api/search?query=programacion&page=1&per_page=10')

// Búsqueda solo en diplomas
fetch('/api/search?query=javascript&entity_type=diplomas&page=2&per_page=5')
```

#### **Respuesta de Ejemplo:**
```json
{
  "success": true,
  "query": "programacion",
  "entity_type": null,
  "results": [
    {
      "id": 15,
      "title": "Diploma en Programación Avanzada",
      "description": "Curso completo de programación con múltiples lenguajes...",
      "duration": "8 meses",
      "foto": "/storage/diplomas/diploma15.jpg",
      "type": "diploma",
      "type_label": "Diploma",
      "url": "/diplomas/15",
      "academic_areas": ["Informática", "Tecnología"],
      "topic": "Programación",
      "created_at": "2025-01-15T10:30:00.000000Z"
    },
    {
      "id": 8,
      "title": "Curso de Programación Web",
      "description": "Aprende desarrollo web moderno con HTML, CSS y JavaScript...",
      "duration": "12 semanas",
      "foto": "/storage/courses/course8.jpg",
      "type": "course",
      "type_label": "Curso",
      "url": "/courses/8",
      "academic_areas": ["Informática"],
      "topic": "Desarrollo Web",
      "created_at": "2025-01-10T14:20:00.000000Z"
    }
  ],
  "pagination": {
    "current_page": 1,
    "per_page": 15,
    "total": 47,
    "last_page": 4,
    "from": 1,
    "to": 15,
    "has_next_page": true,
    "has_prev_page": false,
    "next_page_url": "http://localhost:8000/api/search?query=programacion&page=2",
    "prev_page_url": null
  },
  "summary": {
    "diplomas_count": 12,
    "courses_count": 18,
    "modules_count": 9,
    "materials_count": 8
  },
  "message": "Search completed successfully"
}
```

---

## 🎯 **GUÍA RÁPIDA PARA EL FRONTEND - FILTROS AVANZADOS**

### **🚀 Casos de Uso Más Comunes:**

#### **Caso 1: Filtro por múltiples áreas académicas**
```javascript
// Seleccionar Informática, Matemáticas y Diseño
const url = '/api/diplomas/paginated?academic_areas=1,2,3&per_page=20';
```

#### **Caso 2: Buscar por temas específicos**
```javascript
// Solo diplomas de JavaScript, Python y Machine Learning
const url = '/api/diplomas/paginated?topics=5,7,9&search=avanzado';
```

#### **Caso 3: Filtro por rango de fechas**
```javascript
// Diplomas creados en 2024
const url = '/api/diplomas/paginated?creation_date_start=2024-01-01&creation_date_end=2024-12-31';
```

#### **Caso 4: Combinación completa de filtros**
```javascript
const params = new URLSearchParams({
  academic_areas: '1,3',         // Informática y Diseño
  topics: '2,7',                 // Programación y Python
  authors: '1',                  // Autor específico
  duration: '6 meses',           // Duración exacta
  search: 'web',                 // Búsqueda de texto
  sort_by: 'title',             // Ordenar por título
  sort_direction: 'asc',         // Ascendente
  per_page: 25                   // 25 por página
});

fetch(`/api/diplomas/paginated?${params}`);
```

---

### **📝 Template Completo para Implementación:**

```html
<!DOCTYPE html>
<html>
<head>
    <title>Filtros Avanzados - Diplomas</title>
    <style>
        .filters-container { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin: 20px 0; }
        .filter-group { display: flex; flex-direction: column; }
        .filter-group label { font-weight: bold; margin-bottom: 5px; }
        select[multiple] { height: 80px; padding: 5px; }
        .filter-buttons { grid-column: 1 / -1; display: flex; gap: 10px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-primary { background: #007cba; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .results-container { margin: 20px 0; }
        .result-item { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .pagination { display: flex; gap: 10px; justify-content: center; margin: 20px 0; }
        .pagination button { padding: 8px 12px; border: 1px solid #ddd; background: white; cursor: pointer; }
        .pagination button.active { background: #007cba; color: white; }
        .applied-filters { background: #f8f9fa; padding: 10px; border-radius: 5px; margin: 10px 0; }
        .filter-tag { background: #007cba; color: white; padding: 3px 8px; border-radius: 12px; font-size: 12px; margin: 2px; }
    </style>
</head>
<body>
    <h1>Filtros Avanzados de Diplomas</h1>
    
    <!-- Formulario de Filtros -->
    <div class="filters-container">
        <div class="filter-group">
            <label>Búsqueda:</label>
            <input type="text" id="search" placeholder="Buscar por título o descripción">
        </div>
        
        <div class="filter-group">
            <label>Áreas Académicas:</label>
            <select id="academic-areas" multiple>
                <!-- Se llenarán dinámicamente -->
            </select>
        </div>
        
        <div class="filter-group">
            <label>Temas:</label>
            <select id="topics" multiple>
                <!-- Se llenarán dinámicamente -->
            </select>
        </div>
        
        <div class="filter-group">
            <label>Autores:</label>
            <select id="authors" multiple>
                <!-- Se llenarán dinámicamente -->
            </select>
        </div>
        
        <div class="filter-group">
            <label>Duración:</label>
            <select id="duration">
                <option value="">Todas</option>
                <!-- Se llenarán dinámicamente -->
            </select>
        </div>
        
        <div class="filter-group">
            <label>Fecha Desde:</label>
            <input type="date" id="date-start">
        </div>
        
        <div class="filter-group">
            <label>Fecha Hasta:</label>
            <input type="date" id="date-end">
        </div>
        
        <div class="filter-group">
            <label>Ordenar por:</label>
            <select id="sort-by">
                <option value="created_at">Fecha de Creación</option>
                <option value="title">Título</option>
                <option value="creation_date">Fecha del Diploma</option>
                <option value="duration">Duración</option>
            </select>
        </div>
        
        <div class="filter-group">
            <label>Dirección:</label>
            <select id="sort-direction">
                <option value="desc">Descendente</option>
                <option value="asc">Ascendente</option>
            </select>
        </div>
        
        <div class="filter-buttons">
            <button class="btn btn-primary" onclick="applyFilters()">Filtrar</button>
            <button class="btn btn-secondary" onclick="clearFilters()">Limpiar Filtros</button>
        </div>
    </div>
    
    <!-- Filtros Aplicados -->
    <div id="applied-filters" class="applied-filters"></div>
    
    <!-- Resultados -->
    <div id="results-container" class="results-container"></div>
    
    <!-- Paginación -->
    <div id="pagination" class="pagination"></div>

    <script>
        // Configuración global
        const ENDPOINT = '/api/diplomas/paginated';
        let currentPage = 1;
        let availableFilters = {};

        // Inicializar la página
        document.addEventListener('DOMContentLoaded', function() {
            loadInitialData();
            setupEventListeners();
        });

        // Configurar eventos
        function setupEventListeners() {
            // Búsqueda en tiempo real con debounce
            let searchTimeout;
            document.getElementById('search').addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    currentPage = 1;
                    applyFilters();
                }, 300);
            });
        }

        // Cargar datos iniciales
        async function loadInitialData() {
            try {
                const response = await fetch(`${ENDPOINT}?per_page=15`);
                const data = await response.json();
                
                if (response.ok) {
                    displayResults(data.data);
                    displayPagination(data.meta, data.links);
                    populateFilters(data.available_filters);
                    displayAppliedFilters(data.applied_filters);
                } else {
                    showError('Error al cargar datos iniciales');
                }
            } catch (error) {
                showError('Error de conexión: ' + error.message);
            }
        }

        // Llenar selectores con opciones disponibles
        function populateFilters(filters) {
            availableFilters = filters;

            // Áreas académicas
            const academicAreasSelect = document.getElementById('academic-areas');
            academicAreasSelect.innerHTML = '';
            filters.academic_areas.forEach(area => {
                const option = document.createElement('option');
                option.value = area.id;
                option.textContent = area.name;
                academicAreasSelect.appendChild(option);
            });

            // Temas
            const topicsSelect = document.getElementById('topics');
            topicsSelect.innerHTML = '';
            filters.topics.forEach(topic => {
                const option = document.createElement('option');
                option.value = topic.id;
                option.textContent = topic.name;
                topicsSelect.appendChild(option);
            });

            // Autores
            const authorsSelect = document.getElementById('authors');
            authorsSelect.innerHTML = '';
            filters.authors.forEach(author => {
                const option = document.createElement('option');
                option.value = author.id;
                option.textContent = `${author.name} ${author.lastname || ''}`.trim();
                authorsSelect.appendChild(option);
            });

            // Duración
            const durationSelect = document.getElementById('duration');
            durationSelect.innerHTML = '<option value="">Todas</option>';
            filters.duration.forEach(duration => {
                const option = document.createElement('option');
                option.value = duration;
                option.textContent = duration;
                durationSelect.appendChild(option);
            });
        }

        // Recopilar filtros del formulario
        function gatherFilters() {
            const filters = {};

            // Búsqueda de texto
            const search = document.getElementById('search').value.trim();
            if (search) filters.search = search;

            // Áreas académicas múltiples
            const academicAreas = Array.from(document.getElementById('academic-areas').selectedOptions)
                                      .map(option => option.value);
            if (academicAreas.length > 0) {
                filters.academic_areas = academicAreas.join(',');
            }

            // Temas múltiples
            const topics = Array.from(document.getElementById('topics').selectedOptions)
                              .map(option => option.value);
            if (topics.length > 0) {
                filters.topics = topics.join(',');
            }

            // Autores múltiples
            const authors = Array.from(document.getElementById('authors').selectedOptions)
                               .map(option => option.value);
            if (authors.length > 0) {
                filters.authors = authors.join(',');
            }

            // Duración
            const duration = document.getElementById('duration').value;
            if (duration) filters.duration = duration;

            // Rango de fechas
            const dateStart = document.getElementById('date-start').value;
            const dateEnd = document.getElementById('date-end').value;
            if (dateStart) filters.creation_date_start = dateStart;
            if (dateEnd) filters.creation_date_end = dateEnd;

            // Ordenamiento
            filters.sort_by = document.getElementById('sort-by').value;
            filters.sort_direction = document.getElementById('sort-direction').value;

            // Paginación
            filters.page = currentPage;
            filters.per_page = 15;

            return filters;
        }

        // Aplicar filtros
        async function applyFilters() {
            const filters = gatherFilters();
            const params = new URLSearchParams(filters);

            try {
                const response = await fetch(`${ENDPOINT}?${params}`);
                const data = await response.json();

                if (response.ok) {
                    displayResults(data.data);
                    displayPagination(data.meta, data.links);
                    displayAppliedFilters(data.applied_filters);
                } else {
                    showError('Error al aplicar filtros: ' + data.message);
                }
            } catch (error) {
                showError('Error de conexión: ' + error.message);
            }
        }

        // Limpiar todos los filtros
        function clearFilters() {
            document.getElementById('search').value = '';
            document.getElementById('academic-areas').selectedIndex = -1;
            document.getElementById('topics').selectedIndex = -1;
            document.getElementById('authors').selectedIndex = -1;
            document.getElementById('duration').value = '';
            document.getElementById('date-start').value = '';
            document.getElementById('date-end').value = '';
            document.getElementById('sort-by').value = 'created_at';
            document.getElementById('sort-direction').value = 'desc';
            
            currentPage = 1;
            applyFilters();
        }

        // Mostrar resultados
        function displayResults(results) {
            const container = document.getElementById('results-container');
            
            if (results.length === 0) {
                container.innerHTML = '<div class="no-results">No se encontraron diplomas con los filtros aplicados.</div>';
                return;
            }

            let html = `<h3>Resultados (${results.length} diplomas)</h3>`;
            
            results.forEach(diploma => {
                html += `
                    <div class="result-item">
                        <h4>${diploma.title}</h4>
                        <p><strong>Descripción:</strong> ${diploma.description || 'Sin descripción'}</p>
                        <p><strong>Duración:</strong> ${diploma.duration || 'No especificada'}</p>
                        <p><strong>Tema:</strong> ${diploma.topic ? diploma.topic.name : 'Sin tema'}</p>
                        <p><strong>Áreas Académicas:</strong> ${diploma.academic_areas.map(area => area.name).join(', ')}</p>
                        <p><strong>Autores:</strong> ${diploma.authors.map(author => `${author.name} ${author.lastname || ''}`).join(', ')}</p>
                        <p><strong>Creado:</strong> ${new Date(diploma.created_at).toLocaleDateString()}</p>
                        ${diploma.foto ? `<img src="${diploma.foto}" alt="${diploma.title}" style="max-width: 200px;">` : ''}
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }

        // Mostrar paginación
        function displayPagination(meta, links) {
            const container = document.getElementById('pagination');
            let html = '';

            // Botón anterior
            if (links.prev) {
                html += '<button onclick="goToPage(' + (meta.current_page - 1) + ')">← Anterior</button>';
            }

            // Páginas
            for (let i = 1; i <= meta.last_page; i++) {
                const active = i === meta.current_page ? ' active' : '';
                html += `<button class="${active}" onclick="goToPage(${i})">${i}</button>`;
            }

            // Botón siguiente
            if (links.next) {
                html += '<button onclick="goToPage(' + (meta.current_page + 1) + ')">Siguiente →</button>';
            }

            html += `<div style="margin: 10px 0;">Mostrando ${meta.from} a ${meta.to} de ${meta.total} resultados</div>`;
            
            container.innerHTML = html;
        }

        // Mostrar filtros aplicados
        function displayAppliedFilters(appliedFilters) {
            const container = document.getElementById('applied-filters');
            let html = '<h4>Filtros Aplicados:</h4>';
            let hasFilters = false;

            if (appliedFilters.search) {
                html += `<span class="filter-tag">Búsqueda: ${appliedFilters.search}</span>`;
                hasFilters = true;
            }

            if (appliedFilters.academic_areas && appliedFilters.academic_areas.length > 0) {
                html += `<span class="filter-tag">Áreas: ${appliedFilters.academic_areas.length} seleccionadas</span>`;
                hasFilters = true;
            }

            if (appliedFilters.topics && appliedFilters.topics.length > 0) {
                html += `<span class="filter-tag">Temas: ${appliedFilters.topics.length} seleccionados</span>`;
                hasFilters = true;
            }

            if (appliedFilters.authors && appliedFilters.authors.length > 0) {
                html += `<span class="filter-tag">Autores: ${appliedFilters.authors.length} seleccionados</span>`;
                hasFilters = true;
            }

            if (appliedFilters.duration) {
                html += `<span class="filter-tag">Duración: ${appliedFilters.duration}</span>`;
                hasFilters = true;
            }

            if (appliedFilters.creation_date_from || appliedFilters.creation_date_to) {
                const start = appliedFilters.creation_date_from || 'inicio';
                const end = appliedFilters.creation_date_to || 'presente';
                html += `<span class="filter-tag">Fechas: ${start} - ${end}</span>`;
                hasFilters = true;
            }

            if (!hasFilters) {
                html += '<em>Sin filtros aplicados</em>';
            }

            container.innerHTML = html;
        }

        // Navegar a página específica
        function goToPage(page) {
            currentPage = page;
            applyFilters();
        }

        // Mostrar errores
        function showError(message) {
            document.getElementById('results-container').innerHTML = 
                `<div style="color: red; padding: 20px; border: 1px solid red; border-radius: 5px;">
                    <strong>Error:</strong> ${message}
                </div>`;
        }
    </script>
</body>
</html>
```

---

### **🎯 Puntos Clave para el Frontend:**

1. **Parámetros de Array**: Enviar como strings separados por comas: `"1,2,3"`
2. **Respuesta**: Los `applied_filters` devuelven array de objetos con información de cada filtro
3. **Selectores Múltiples**: Usar `select[multiple]` para múltiples selecciones de áreas y temas
4. **Fechas**: Implementar campos separados para `creation_date_from` y `creation_date_to`
5. **Estado Visual**: Cada filtro en `applied_filters` incluye el `label` para mostrar
6. **Filtros Removibles**: Usar `type` y `value` para identificar y remover filtros específicos
7. **Paginación**: Mantener filtros al navegar entre páginas

---

## Contacto
Si tienes preguntas o problemas, contacta al equipo de backend.
Agustin va a estar atento a tu solicitud, besos cordiales 😘

**Happy coding! 🚀**