# 📚 Documentación API - Sistema de Versiones

## 🔍 Introducción

Este sistema implementa un **sistema de versionado jerárquico** para gestionar diferentes versiones de **Diplomas**, **Cursos** y **Módulos**. Permite crear versiones padre e hija, mantener un historial completo y obtener las versiones más recientes (hojas del árbol).

### 🏗️ **Arquitectura del Sistema:**
- **Campo `version` eliminado** de las tablas principales (`diplomas`, `courses`, `modules`)
- **Información de versión centralizada** en la tabla `versions` (polimórfica)
- **Versionado automático** mediante `VersionService`
- **Relaciones polimórficas** para vincular cualquier entidad con sus versiones

### Conceptos Clave:
- **Versión Base**: Primera versión de una entidad (`parent_version_id = null`)
- **Versión Hija**: Versión derivada de otra (`parent_version_id` apunta al padre)
- **Hoja**: Última versión de una rama (sin hijos)
- **Árbol de Versiones**: Estructura jerárquica de versiones almacenada en tabla `versions`

---

## 🎓 Endpoints de Diplomas con Versiones

### 1. Obtener todos los diplomas (últimas versiones)
- **URL**: `/api/diplomas`
- **Método**: `GET`
- **Descripción**: Devuelve solo las **versiones hoja** (últimas versiones) de cada diploma con sus relaciones.
- **Funcionalidad**: Utiliza `VersionService::getLatestVersion()` para obtener solo diplomas que no tienen versiones hijas.

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "version_number": "1.0",
      "version_status": "published",
      "title": "Diploma en Desarrollo Web",
      "introduction": "Formación completa en desarrollo web",
      "duration": "6 meses",
      "description": "Diploma integral que cubre frontend y backend",
      "contenido": "HTML, CSS, JavaScript, PHP, Laravel...",
      "enrollment_requirements": "Conocimientos básicos de computación",
      "certification_requirements": "Completar todos los proyectos",
      "notes": "Incluye certificación internacional",
      "foto": "http://127.0.0.1:8000/storage/uploads/diploma.jpg",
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
          "last_name": "Pérez"
        }
      ],
      "courses": [],
      "modules": [],
      "materials": [],
      "created_at": "2025-01-15T00:00:00.000000Z",
      "updated_at": "2025-01-15T00:00:00.000000Z"
    }
  ],
  "message": "Diplomas retrieved successfully"
}
```

---

### 2. Crear diploma base (primera versión)
- **URL**: `/api/diplomas`
- **Método**: `POST`
- **Descripción**: Crea un nuevo diploma como **versión base** (sin padre).
- **Campos requeridos**:
  - `title` (string): Título del diploma
  - `creation_date` (date): Fecha de creación (opcional, se auto-asigna si no se envía)
  - `duration` (string): Duración del diploma
  - `description` (string): Descripción del diploma
  - `enrollment_requirements` (string): Requisitos de inscripción
  - `certification_requirements` (string): Requisitos de certificación

- **Campos opcionales**:
  - `introduction` (string): Introducción breve
  - `contenido` (string): Contenido detallado del diploma
  - `notes` (string): Notas adicionales
  - `foto` (file): Imagen del diploma (max 10MB)
  - `academic_areas` (array): IDs de áreas académicas
  - `topics` (array): IDs de topics (solo el primero se usa como topic_id)
  - `authors` (array): IDs de autores
  - `courses` (array): IDs de cursos
  - `modules` (array): IDs de módulos
  - `materials` (array): IDs de materiales

**Ejemplo de solicitud**:
```json
{
  "title": "Diploma en Data Science",
  "introduction": "Especialización en ciencia de datos",
  "duration": "8 meses", 
  "description": "Diploma completo en análisis y visualización de datos",
  "contenido": "Python, R, Machine Learning, Big Data...",
  "enrollment_requirements": "Conocimientos básicos de matemáticas y estadística",
  "certification_requirements": "Proyecto final de análisis de datos reales",
  "notes": "Incluye prácticas en empresas",
  "academic_areas": [1, 2],
  "topics": [3],
  "authors": [1, 2],
  "courses": [1],
  "modules": [1, 2]
}
```

---

### 3. Crear diploma hijo (nueva versión derivada)
- **URL**: `/api/diplomas`
- **Método**: `POST`
- **Descripción**: Crea una nueva versión derivada de un diploma existente.
- **Campo adicional**: `parent_diploma_id` (integer): ID del diploma padre

**Ejemplo de solicitud**:
```json
{
  "title": "Diploma en Data Science Avanzado",
  "introduction": "Especialización avanzada con IA",
  "duration": "10 meses",
  "description": "Diploma avanzado con Deep Learning e IA",
  "contenido": "TensorFlow, PyTorch, NLP, Computer Vision...",
  "enrollment_requirements": "Completar Data Science básico",
  "certification_requirements": "Proyecto de IA funcional",
  "notes": "Certificación con reconocimiento internacional",
  "parent_diploma_id": 1,
  "academic_areas": [1],
  "topics": [3],
  "authors": [1]
}
```

---

### 4. Obtener historial de versiones de un diploma
- **URL**: `/api/diplomas/{id}/versions`
- **Método**: `GET`
- **Descripción**: Devuelve el **historial completo** de versiones desde el diploma especificado hasta la versión raíz.

**Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": [
    {
      "id": 2,
      "version_number": "1.1",
      "version_status": "published",
      "title": "Diploma en Data Science Avanzado",
      "description": "Diploma avanzado con Deep Learning e IA",
      // ... resto de campos del diploma actual
    },
    {
      "id": 1,
      "version_number": "1.0", 
      "version_status": "published",
      "title": "Diploma en Data Science",
      "description": "Diploma completo en análisis y visualización de datos",
      // ... resto de campos de la versión padre
    }
  ],
  "message": "Diploma versions retrieved successfully"
}
```

---

## � **2. CURSOS** (Sin Campo `version`)

### 📋 **2.1. Obtener Todos los Cursos (Últimas Versiones)**
- **URL**: `/api/courses`
- **Método**: `GET`
- **Descripción**: Devuelve **únicamente las versiones más recientes** (hojas del árbol) de cada curso. El campo `version` fue **ELIMINADO** de la tabla `courses`.
- **Funcionalidad**: Utiliza `VersionService::getLatestVersion()` para obtener solo cursos que no tienen versiones hijas.
- **Arquitectura**: La información de versión proviene exclusivamente de la tabla `versions` (polimórfica).

**Respuesta Exitosa (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Curso de JavaScript Básico",
      "description": "Aprende JavaScript desde cero con ejemplos prácticos",
      "image": "courses/javascript-basic.jpg",
      "creation_date": "2024-01-15T00:00:00.000000Z",
      "topic": {
        "id": 2,
        "name": "Programación Web",
        "description": "Tecnologías para desarrollo web frontend y backend"
      },
      "version_info": {
        "version_id": 25,
        "version_number": "1.2",
        "status": "published",
        "is_latest": true,
        "parent_version_id": 15,
        "base_version_id": 8
      },
      "academic_areas": [
        {
          "id": 1,
          "name": "Informática",
          "description": "Ciencias de la Computación y Sistemas"
        }
      ],
      "authors": [
        {
          "id": 1,
          "name": "Juan Carlos",
          "last_name": "Pérez González"
        }
      ],
      "modules": [],
      "materials": []
    },
    {
      "id": 5,
      "name": "Python para Data Science",
      "description": "Análisis de datos y machine learning con Python",
      "image": null,
      "creation_date": "2024-03-10T00:00:00.000000Z", 
      "topic": {
        "id": 3,
        "name": "Data Science",
        "description": "Ciencia de datos y análisis estadístico"
      },
      "version_info": {
        "version_id": 42,
        "version_number": "1.0",
        "status": "published",
        "is_latest": true,
        "parent_version_id": null,
        "base_version_id": null
      },
      "academic_areas": [
        {
          "id": 2,
          "name": "Matemáticas",
          "description": "Estadística y Análisis Numérico"
        }
      ],
      "authors": [],
      "modules": [],
      "materials": []
    }
  ],
  "message": "Cursos obtenidos exitosamente."
}
```

---

### ➕ **2.2. Crear Curso Base (Primera Versión)**
- **URL**: `/api/courses`
- **Método**: `POST`
- **Descripción**: Crea un nuevo curso como **versión raíz** (sin padre). El sistema automáticamente asigna versión "1.0".
- **Arquitectura**: NO incluir campo `version` en el JSON - se gestiona automáticamente por `VersionService`.

**Campos Requeridos**:
  - `name` (string): Nombre del curso
  - `description` (string): Descripción del curso

**Campos Opcionales**:
  - `image` (file): Imagen del curso (máximo 5MB)
  - `topic_id` (integer): ID del topic relacionado
  - `academic_areas` (array): IDs de áreas académicas
  - `authors` (array): IDs de autores
  - `modules` (array): IDs de módulos
  - `materials` (array): IDs de materiales

⚠️ **IMPORTANTE**: El campo `version` fue **ELIMINADO** de las validaciones y modelos.

**Ejemplo de Solicitud (JSON):**
```json
{
  "name": "Curso de React Básico",
  "description": "Curso completo de React.js con hooks y componentes funcionales",
  "topic_id": 2,
  "academic_areas": [1],
  "authors": [1]
}
```

**Respuesta Exitosa (201):**
```json
{
  "success": true,
  "data": {
    "id": 8,
    "name": "Curso de React Básico",
    "description": "Curso completo de React.js con hooks y componentes funcionales",
    "image": null,
    "creation_date": "2024-01-16T00:00:00.000000Z",
    "topic": {
      "id": 2,
      "name": "Desarrollo Web",
      "description": "Tecnologías para desarrollo web"
    },
    "version_info": {
      "version_id": 55,
      "version_number": "1.0",
      "status": "published",
      "is_latest": true,
      "parent_version_id": null,
      "base_version_id": null
    },
    "academic_areas": [
      {
        "id": 1,
        "name": "Informática",
        "description": "Ciencias de la Computación"
      }
    ],
    "authors": [
      {
        "id": 1,
        "name": "María Elena",
        "last_name": "García Rodríguez"
      }
    ],
    "modules": [],
    "materials": []
  },
  "message": "Curso base creado exitosamente con versión 1.0."
}
```

---

### 🔄 **2.3. Crear Curso Hijo (Versión Derivada)**
- **URL**: `/api/courses`
- **Método**: `POST`
- **Descripción**: Crea una nueva versión derivada de un curso existente. El sistema automáticamente incrementa la versión (ej: 1.0 → 1.1).
- **Campo Adicional**: `parent_course_id` (integer): ID del curso padre
- **Arquitectura**: La versión se calcula automáticamente basada en el curso padre.

**Ejemplo de Solicitud**:
```json
{
  "name": "Curso de React Avanzado",
  "description": "Conceptos avanzados: Redux, Context API, Performance",
  "parent_course_id": 8,
  "topic_id": 2,
  "academic_areas": [1],
  "authors": [1, 3]
}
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

**Respuesta exitosa (201)**:
```json
{
  "success": true,
  "data": {
    "id": 3,
    "version_number": "1.1", // Generado automáticamente
    "version_status": "published",
    "title": "Curso de React Avanzado",
    // ... resto de campos
  },
  "message": "Curso creado exitosamente."
}
```

---

### 📜 **2.4. Obtener Historial de Versiones de un Curso**
- **URL**: `/api/courses/{id}/versions`
- **Método**: `GET`
- **Descripción**: Devuelve el **historial completo** de versiones desde el curso especificado hasta la versión raíz.
- **Parámetro**: `{id}` - ID del curso del cual queremos el historial
- **Arquitectura**: Utiliza la tabla `versions` para construir el árbol genealógico completo.

**Respuesta Exitosa (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 12,
      "name": "Curso de React Expert",
      "description": "Nivel experto con micro-frontends y SSR",
      "image": "courses/react-expert.jpg",
      "creation_date": "2024-03-01T00:00:00.000000Z",
      "topic": {
        "id": 2,
        "name": "Desarrollo Web"
      },
      "version_info": {
        "version_id": 78,
        "version_number": "1.1.1",
        "status": "published",
        "is_latest": true,
        "parent_version_id": 56,
        "base_version_id": 55
      },
      "academic_areas": [...],
      "authors": [...]
    },
    {
      "id": 9,
      "name": "Curso de React Avanzado",
      "description": "Conceptos avanzados: Redux, Context API",
      "image": null,
      "creation_date": "2024-01-17T00:00:00.000000Z",
      "version_info": {
        "version_id": 56,
        "version_number": "1.1",
        "status": "published",
        "is_latest": false,
        "parent_version_id": 55,
        "base_version_id": 55
      }
    },
    {
      "id": 8,
      "name": "Curso de React Básico",
      "description": "Curso completo de React.js con hooks",
      "image": null,
      "creation_date": "2024-01-16T00:00:00.000000Z",
      "version_info": {
        "version_id": 55,
        "version_number": "1.0",
        "status": "published",
        "is_latest": false,
        "parent_version_id": null,
        "base_version_id": null
      }
    }
  ],
  "message": "Historial de versiones obtenido exitosamente."
}
```

---

### 5. Obtener referencias donde se usa un curso
- **URL**: `/api/courses/{id}/references`
- **Método**: `GET`
- **Descripción**: Devuelve todos los **diplomas** que referencian este curso.

**Respuesta de ejemplo**:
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
          "academic_areas": [
            {"id": 1, "name": "Informática"}
          ],
          "topic": {
            "id": 1,
            "name": "Programación Web"
          },
          "authors": [
            {"id": 1, "name": "Juan", "last_name": "Pérez"}
          ]
        }
      ],
      "total_diplomas": 1
    }
  },
  "message": "Course references retrieved successfully"
}
```

---

## � **3. MÓDULOS** (Sin Campo `version`)

### 📋 **3.1. Obtener Todos los Módulos (Últimas Versiones)**
- **URL**: `/api/modules`
- **Método**: `GET`
- **Descripción**: Devuelve **únicamente las versiones más recientes** (hojas del árbol) de cada módulo. El campo `version` fue **ELIMINADO** de la tabla `modules`.
- **Arquitectura**: La información de versión proviene exclusivamente de la tabla `versions` (polimórfica).

**Respuesta Exitosa (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 3,
      "name": "Módulo de Componentes React",
      "description": "Módulo completo sobre componentes funcionales y hooks",
      "image": "modules/react-components.jpg",
      "creation_date": "2024-02-01T00:00:00.000000Z",
      "topics": [
        {
          "id": 2,
          "name": "Desarrollo Web",
          "description": "Tecnologías para desarrollo web"
        },
        {
          "id": 4,
          "name": "Frontend",
          "description": "Desarrollo de interfaces de usuario"
        }
      ],
      "version_info": {
        "version_id": 67,
        "version_number": "2.0",
        "status": "published",
        "is_latest": true,
        "parent_version_id": 45,
        "base_version_id": 23
      },
      "academic_areas": [
        {
          "id": 1,
          "name": "Informática",
          "description": "Ciencias de la Computación"
        }
      ],
      "authors": [
        {
          "id": 2,
          "name": "Ana María",
          "last_name": "López Fernández"
        }
      ],
      "materials": [
        {
          "id": 5,
          "title": "Guía de Componentes React",
          "format": "PDF",
          "url": "http://127.0.0.1:8000/storage/materials/react-guide.pdf"
        }
      ],
    },
    {
      "id": 7,
      "name": "Módulo de Testing en JavaScript",
      "description": "Pruebas unitarias y de integración con Jest",
      "image": null,
      "creation_date": "2024-02-15T00:00:00.000000Z",
      "topics": [
        {
          "id": 5,
          "name": "Testing",
          "description": "Pruebas de software y calidad"
        }
      ],
      "version_info": {
        "version_id": 88,
        "version_number": "1.0",
        "status": "published",
        "is_latest": true,
        "parent_version_id": null,
        "base_version_id": null
      },
      "academic_areas": [
        {
          "id": 1,
          "name": "Informática"
        }
      ],
      "authors": [],
      "materials": []
    }
  ],
  "message": "Módulos obtenidos exitosamente."
}
```

---

### ➕ **3.2. Crear Módulo Base (Primera Versión)**
- **URL**: `/api/modules`
- **Método**: `POST`
- **Descripción**: Crea un nuevo módulo como **versión raíz** (sin padre). El sistema automáticamente asigna versión "1.0".
- **Arquitectura**: NO incluir campo `version` en el JSON - se gestiona automáticamente por `VersionService`.

**Campos Requeridos**:
  - `name` (string): Nombre del módulo
  - `description` (string): Descripción del módulo

**Campos Opcionales**:
  - `image` (file): Imagen del módulo (máximo 2MB)
  - `topics` (array): IDs de topics relacionados (relación M:M)
  - `academic_areas` (array): IDs de áreas académicas
  - `authors` (array): IDs de autores
  - `materials` (array): IDs de materiales

⚠️ **IMPORTANTE**: El campo `version` fue **ELIMINADO** de las validaciones y modelos.

**Ejemplo de Solicitud (JSON):**
```json
{
  "name": "Módulo de Hooks React",
  "description": "Módulo completo sobre hooks en React: useState, useEffect, custom hooks",
  "topics": [2, 4],
  "academic_areas": [1],
  "authors": [2],
  "materials": [5]
}
```

**Respuesta Exitosa (201):**
```json
{
  "success": true,
  "data": {
    "id": 15,
    "name": "Módulo de Hooks React",
    "description": "Módulo completo sobre hooks en React: useState, useEffect, custom hooks",
    "image": null,
    "creation_date": "2024-01-18T00:00:00.000000Z",
    "topics": [
      {
        "id": 2,
        "name": "Desarrollo Web",
        "description": "Tecnologías para desarrollo web"
      },
      {
        "id": 4,
        "name": "Frontend",
        "description": "Desarrollo de interfaces de usuario"
      }
    ],
    "version_info": {
      "version_id": 89,
      "version_number": "1.0",
      "status": "published",
      "is_latest": true,
      "parent_version_id": null,
      "base_version_id": null
    },
    "academic_areas": [
      {
        "id": 1,
        "name": "Informática"
      }
    ],
    "authors": [
      {
        "id": 2,
        "name": "Ana María",
        "last_name": "López Fernández"
      }
    ],
    "materials": [
      {
        "id": 5,
        "title": "Guía de Hooks React",
        "format": "PDF"
      }
    ]
  },
  "message": "Módulo base creado exitosamente con versión 1.0."
}
```

---

### 🔄 **3.3. Crear Módulo Hijo (Versión Derivada)**
- **URL**: `/api/modules`
- **Método**: `POST`
- **Descripción**: Crea una nueva versión derivada de un módulo existente. El sistema automáticamente incrementa la versión (ej: 1.0 → 1.1).
- **Campo Adicional**: `parent_module_id` (integer): ID del módulo padre
- **Arquitectura**: La versión se calcula automáticamente basada en el módulo padre.

**Ejemplo de Solicitud:**
```json
{
  "name": "Módulo de Hooks Avanzados",
  "description": "Hooks avanzados: useReducer, useMemo, useCallback y custom hooks complejos",
  "parent_module_id": 15,
  "topics": [2, 4],
  "academic_areas": [1],
  "authors": [2, 3]
}
```

**Respuesta Exitosa (201):**
```json
{
  "success": true,
  "data": {
    "id": 16,
    "name": "Módulo de Hooks Avanzados",
    "description": "Hooks avanzados: useReducer, useMemo, useCallback y custom hooks complejos",
    "image": null,
    "creation_date": "2024-01-19T00:00:00.000000Z",
    "topics": [
      {
        "id": 2,
        "name": "Desarrollo Web"
      },
      {
        "id": 4,
        "name": "Frontend"
      }
    ],
    "version_info": {
      "version_id": 90,
      "version_number": "1.1",
      "status": "published",
      "is_latest": true,
      "parent_version_id": 89,
      "base_version_id": 89
    },
    "academic_areas": [
      {
        "id": 1,
        "name": "Informática"
      }
    ],
    "authors": [
      {
        "id": 2,
        "name": "Ana María",
        "last_name": "López Fernández"
      },
      {
        "id": 3,
        "name": "Carlos",
        "last_name": "Mendoza Silva"
      }
    ],
    "materials": []
  },
  "message": "Módulo derivado creado exitosamente con versión 1.1."
}
```

---

### 📜 **3.4. Obtener Historial de Versiones de un Módulo**
- **URL**: `/api/modules/{id}/versions`
- **Método**: `GET`
- **Descripción**: Devuelve el **historial completo** de versiones desde el módulo especificado hasta la versión raíz.
- **Parámetro**: `{id}` - ID del módulo del cual queremos el historial
- **Arquitectura**: Utiliza la tabla `versions` para construir el árbol genealógico completo.

**Respuesta Exitosa (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 18,
      "name": "Módulo de Hooks Expert",
      "description": "Hooks experimento con patrones complejos y optimización",
      "image": null,
      "creation_date": "2024-02-05T00:00:00.000000Z",
      "topics": [
        {
          "id": 2,
          "name": "Desarrollo Web"
        }
      ],
      "version_info": {
        "version_id": 95,
        "version_number": "1.1.1",
        "status": "published",
        "is_latest": true,
        "parent_version_id": 90,
        "base_version_id": 89
      }
    },
    {
      "id": 16,
      "name": "Módulo de Hooks Avanzados",
      "description": "Hooks avanzados: useReducer, useMemo, useCallback",
      "image": null,
      "creation_date": "2024-01-19T00:00:00.000000Z",
      "version_info": {
        "version_id": 90,
        "version_number": "1.1",
        "status": "published",
        "is_latest": false,
        "parent_version_id": 89,
        "base_version_id": 89
      }
    },
    {
      "id": 15,
      "name": "Módulo de Hooks React",
      "description": "Módulo completo sobre hooks en React",
      "image": null,
      "creation_date": "2024-01-18T00:00:00.000000Z",
      "version_info": {
        "version_id": 89,
        "version_number": "1.0",
        "status": "published",
        "is_latest": false,
        "parent_version_id": null,
        "base_version_id": null
      }
    }
  ],
  "message": "Historial de versiones obtenido exitosamente."
}

---

### 🔗 **3.5. Obtener Referencias Donde se Usa un Módulo**
- **URL**: `/api/modules/{id}/references`
- **Método**: `GET`
- **Descripción**: Devuelve **cursos y diplomas** que referencian este módulo.
- **Arquitectura**: La versión proviene de la tabla `versions`, NO de campos locales.

**Respuesta Exitosa (200):**
```json
{
  "success": true,
  "data": {
    "module_id": 15,
    "module_name": "Módulo de Hooks React",
    "referenced_in": {
      "courses": [
        {
          "id": 8,
          "name": "Curso de React Básico",
          "description": "Curso completo de React.js",
          "version_info": {
            "version_number": "1.0",
            "status": "published"
          }
        }
      ],
      "diplomas": [
        {
          "id": 2,
          "name": "Diploma en Desarrollo Frontend",
          "description": "Diploma completo de frontend moderno",
          "version_info": {
            "version_number": "2.0",
            "status": "published"
          }
        }
      ]
    },
    "total_references": 2
  },
  "message": "Referencias del módulo obtenidas exitosamente."
}
```

---

---

## ⚙️ **4. SISTEMA DE VERSIONADO AUTOMÁTICO** (Arquitectura Centralizada)

### 🏗️ **Arquitectura Sin Campos `version` Locales**

A partir de los cambios implementados, el sistema utiliza **EXCLUSIVAMENTE** la tabla `versions` para gestionar toda la información de versiones:

#### ❌ **Campos Eliminados de Tablas Principales**:
```sql
-- ELIMINADO: diplomas.version
-- ELIMINADO: courses.version  
-- ELIMINADO: modules.version
```

#### ✅ **Fuente Única de Versión**:
```sql
-- CENTRALIZADO: versions.version_number
-- CENTRALIZADO: versions.status
-- CENTRALIZADO: versions.parent_version_id
-- CENTRALIZADO: versions.base_version_id
```

### 🔢 **Generación Automática de Números de Versión**

El sistema genera automáticamente números de versión siguiendo estas reglas:

#### **Para Versiones Base (Raíz)**:
- **Primera versión**: `1.0`
- **parent_version_id**: `NULL`
- **base_version_id**: `NULL`

#### Para Versiones Hijas:
- **Padre `1.0`** → Hijo `1.1`, `1.2`, `1.3`...
- **Padre `1.1`** → Hijo `1.1.1`, `1.1.2`, `1.1.3`...  
- **Padre `2.5.1`** → Hijo `2.5.1.1`, `2.5.1.2`...

#### Lógica del Sistema:
1. **Versión base** (`X.0`): Los hijos incrementan el nivel minor
2. **Versión derivada**: Los hijos agregan un nuevo nivel patch
3. **Evita duplicados**: Busca hermanos existentes para evitar conflictos

### 🗄️ Estructura de la Tabla `versions`:
```sql
CREATE TABLE versions (
    id BIGINT PRIMARY KEY,
    entity_type VARCHAR(255) NOT NULL, -- 'diploma', 'course', 'module'
    entity_id BIGINT NOT NULL,         -- ID de la entidad (diploma.id, course.id, module.id)
    parent_version_id BIGINT NULL,     -- ID de la versión padre (NULL = versión base)
    base_version_id BIGINT NULL,       -- ID de la versión raíz del árbol
    version_number VARCHAR(255) NOT NULL, -- '1.0', '1.1', '1.1.1', etc.
    status VARCHAR(255) DEFAULT 'published', -- 'draft', 'published', 'archived'
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### 🔄 **Eliminación de Campos `version` de Tablas Principales**:
```sql
-- Los siguientes campos fueron ELIMINADOS de las tablas principales:
-- diplomas.version   ❌ ELIMINADO
-- courses.version    ❌ ELIMINADO  
-- modules.version    ❌ ELIMINADO

-- Toda la información de versión ahora se obtiene de:
-- versions.version_number ✅ FUENTE ÚNICA
-- versions.status         ✅ FUENTE ÚNICA
```

### 📊 **Relaciones Polimórficas**:
```php
// En los modelos Diploma, Course, Module:
public function versions(){
    return $this->morphMany(Version::class, 'versionable', 'entity_type', 'entity_id');
}

// En VersionService se maneja automáticamente:
// - entity_type: 'diploma' | 'course' | 'module'
// - entity_id: ID de la entidad específica
// - version_number: Generado automáticamente
```

---

## 📄 Paginación de Cursos y Módulos

### Cursos Paginados
- **URL**: `/api/courses/paginated`
- **Método**: `GET`
- **Parámetros de consulta**:
  - `per_page` (integer, opcional): Elementos por página (5-100, default: 15)
  - `search` (string, opcional): Término de búsqueda
  - `sort_by` (string, opcional): Campo de ordenamiento (title, created_at, updated_at, duration)
  - `sort_direction` (string, opcional): Dirección (asc, desc, default: desc)
  - `academic_areas` (string, opcional): IDs separados por coma "1,2,3"
  - `topics` (string, opcional): IDs separados por coma
  - `creation_date` (date, opcional): Fecha específica
  - `creation_date_from` (date, opcional): Desde fecha
  - `creation_date_to` (date, opcional): Hasta fecha
  - `duration` (string, opcional): Filtro por duración

**Ejemplo de solicitud**:
```
GET /api/courses/paginated?per_page=10&search=react&sort_by=title&sort_direction=asc&academic_areas=1,2&creation_date_from=2025-01-01
```

**Respuesta de ejemplo**:
```json
{
  "success": true,
  "data": {
    "data": [
      // Array de cursos (solo últimas versiones)
    ],
    "current_page": 1,
    "per_page": 10,
    "total": 25,
    "last_page": 3,
    "from": 1,
    "to": 10,
    "links": {
      "first": "http://127.0.0.1:8000/api/courses/paginated?page=1",
      "last": "http://127.0.0.1:8000/api/courses/paginated?page=3",
      "prev": null,
      "next": "http://127.0.0.1:8000/api/courses/paginated?page=2"
    }
  },
  "message": "Courses retrieved successfully"
}
```

### Módulos Paginados
- **URL**: `/api/modules/paginated`
- **Método**: `GET`
- **Parámetros similares a cursos**

---

## ⚠️ Manejo de Errores

### Errores Comunes:

#### 422 - Validación
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": ["El campo title es requerido"],
    "parent_course_id": ["El curso padre especificado no existe"]
  }
}
```

#### 500 - Error de Versión Padre
```json
{
  "success": false,
  "message": "Error creating course: No se encontró una versión para el curso padre con ID {parentId}"
}
```

#### 500 - Sin Versiones Publicadas
```json
{
  "success": false, 
  "message": "Error retrieving courses: No se encontraron versiones publicadas de cursos."
}
```

---

## 💡 Notas Importantes

### Diferencias Clave entre Cursos y Módulos:
1. **Topic**: 
   - **Cursos**: `topic` (belongsTo) - relación 1:M, puede ser null
   - **Módulos**: `topics` (belongsToMany) - relación M:M

2. **Campos**:
   - **Cursos**: incluyen `enrollment_requirements`, `certification_requirements`
   - **Módulos**: NO incluyen esos campos

3. **Tamaño de foto**:
   - **Cursos**: máximo 5MB
   - **Módulos**: máximo 2MB

### Sistema de Versiones:
- Solo se muestran **versiones hoja** en listados principales
- Historial completo disponible via `/versions` 
- Numeración automática evita conflictos
- Estado por defecto: `published`

### Performance:
- Listados optimizados (solo últimas versiones)
- Paginación con límites de seguridad
- Eager loading de relaciones necesarias
- Búsquedas indexadas

---

## 🚀 **5. EJEMPLOS DE USO COMPLETO** (Nueva Arquitectura)

### 📚 **Crear Árbol de Versiones de Cursos**:
```javascript
// 1. ✅ Crear curso base (NO incluir campo 'version')
const baseResponse = await fetch('/api/courses', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'JavaScript Básico',
    description: 'Fundamentos de JavaScript moderno',
    topic_id: 2,
    academic_areas: [1],
    authors: [1]
    // ❌ NO incluir 'version' - se gestiona automáticamente
  })
});
const baseCourse = await baseResponse.json();
// Resultado: version_info.version_number = "1.0"

// 2. ✅ Crear primera versión hija
const child1Response = await fetch('/api/courses', {
  method: 'POST', 
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'JavaScript Intermedio',
    description: 'JavaScript intermedio con ES6+ y módulos',
    parent_course_id: baseCourse.data.id,
    topic_id: 2,
    academic_areas: [1],
    authors: [1, 2]
  })
});
const child1Course = await child1Response.json();
// Resultado: version_info.version_number = "1.1"

// 3. ✅ Crear segunda versión hija del mismo padre
const child2Response = await fetch('/api/courses', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'JavaScript Avanzado',
    description: 'JavaScript avanzado con frameworks y patrones',
    parent_course_id: baseCourse.data.id,
    topic_id: 2,
    academic_areas: [1],
    authors: [1]
  })
});
const child2Course = await child2Response.json();
// Resultado: version_info.version_number = "1.2"

// 4. ✅ Crear nieto (hijo de la versión intermedia)
const grandchildResponse = await fetch('/api/courses', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'JavaScript Expert',
    description: 'Especialización en patrones avanzados y performance',
    parent_course_id: child1Course.data.id,
    topic_id: 2,
    academic_areas: [1]
  })
});
const grandchildCourse = await grandchildResponse.json();
// Resultado: version_info.version_number = "1.1.1"
```

### 📜 **Obtener Historial de Versiones**:
```javascript
// Obtener historial del curso "JavaScript Expert" (ID 20)
const historyResponse = await fetch('/api/courses/20/versions');
const history = await historyResponse.json();

// Resultado esperado (arquitectura centralizada):
// [
//   { 
//     id: 20, 
//     name: "JavaScript Expert", 
//     version_info: { 
//       version_number: "1.1.1", 
//       parent_version_id: 90, 
//       base_version_id: 89 
//     } 
//   },  // Actual
//   { 
//     id: 18, 
//     name: "JavaScript Intermedio", 
//     version_info: { 
//       version_number: "1.1", 
//       parent_version_id: 89, 
//       base_version_id: 89 
//     } 
//   },      // Padre
//   { 
//     id: 17, 
//     name: "JavaScript Básico", 
//     version_info: { 
//       version_number: "1.0", 
//       parent_version_id: null, 
//       base_version_id: null 
//     } 
//   }           // Abuelo
// ]
```

### 📦 **Trabajar con Módulos (Nueva Arquitectura)**:
```javascript
// ✅ Crear módulo base - NO incluir 'version'
const moduleResponse = await fetch('/api/modules', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Módulo de Hooks React',
    description: 'Hooks en React: useState, useEffect, custom hooks',
    topics: [2, 4], // Array de topics (relación M:M)
    academic_areas: [1],
    authors: [2]
    // ❌ NO incluir 'version' - se gestiona automáticamente
  })
});
const module = await moduleResponse.json();
// Resultado: version_info.version_number = "1.0"

// ✅ Crear módulo hijo
const childModuleResponse = await fetch('/api/modules', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Módulo de Hooks Avanzados',
    description: 'Hooks avanzados: useReducer, useMemo, useCallback',
    parent_module_id: module.data.id,
    topics: [2, 4],
    academic_areas: [1],
    authors: [2]
  })
});
// Resultado: version_info.version_number = "1.1"
```

### 🎓 **Trabajar con Diplomas (Nueva Arquitectura)**:
```javascript
// ✅ Crear diploma base
const diplomaResponse = await fetch('/api/diplomas', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Diploma en Desarrollo Full Stack',
    description: 'Programa completo de desarrollo web',
    topic_id: 2,
    courses: [17, 18], // IDs de cursos
    modules: [15, 16], // IDs de módulos
    academic_areas: [1],
    authors: [1, 2]
    // ❌ NO incluir 'version' - se gestiona automáticamente
  })
});
const diploma = await diplomaResponse.json();
// Resultado: version_info.version_number = "1.0"
```

---

## 🎯 **CONCLUSIÓN**

Este sistema de versiones **centralizado y mejorado** proporciona:

### ✅ **Ventajas de la Nueva Arquitectura**:
1. **Eliminación de Redundancia**: No más campos `version` duplicados en las tablas principales
2. **Fuente Única de Verdad**: Toda la información de versiones está centralizada en la tabla `versions`
3. **Consistencia de Datos**: Evita inconsistencias entre versiones locales y centralizadas
4. **Flexibilidad**: Fácil extensión del sistema de versionado a nuevas entidades
5. **Mantenibilidad**: Código más limpio sin campos de versión en modelos principales
6. **Integridad Referencial**: Control completo sobre las relaciones parent-child

### 🔧 **Características Técnicas**:
- **Versionado Automático**: Generación inteligente de números de versión
- **Árbol Genealógico**: Seguimiento completo de versiones padre-hijo
- **Solo Últimas Versiones**: API optimizada mostrando únicamente versiones activas
- **Historial Completo**: Acceso total al árbol de versiones cuando sea necesario
- **Relaciones Polimórficas**: Un sistema de versiones para diplomas, cursos y módulos

### 📊 **Impacto en el Sistema**:
- **Performance Mejorado**: Consultas más eficientes sin joins innecesarios
- **Escalabilidad**: Fácil adición de nuevas entidades versionadas
- **Claridad Arquitectónica**: Separación clara entre datos de entidad y versionado
- **Compatibilidad API**: Las respuestas incluyen toda la información necesaria de versión

Este sistema de versiones **centralizado** proporciona un control completo sobre la evolución de **diplomas, cursos y módulos**, manteniendo la integridad referencial y facilitando el seguimiento de cambios a lo largo del tiempo de manera **eficiente y escalable**.