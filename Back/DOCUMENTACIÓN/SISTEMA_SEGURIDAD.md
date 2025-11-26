# 🔐 Sistema de Seguridad - Gestión Académica UAP

## 📋 Tabla de Contenidos
1. [Arquitectura de Seguridad](#arquitectura-de-seguridad)
2. [Capas de Seguridad](#capas-de-seguridad)
3. [JWT Authentication](#jwt-authentication)
4. [Role Middleware](#role-middleware)
5. [Laravel Policies](#laravel-policies)
6. [Flujo de Autenticación](#flujo-de-autenticación)
7. [Implementación en Controladores](#implementación-en-controladores)
8. [Códigos de Respuesta](#códigos-de-respuesta)
9. [Ejemplos de Uso](#ejemplos-de-uso)

---

## 🏗️ Arquitectura de Seguridad

El sistema implementa una arquitectura de seguridad multicapa que valida cada petición en múltiples niveles:

```
┌─────────────────────────────────────────┐
│         Cliente (Frontend/API)          │
└─────────────────┬───────────────────────┘
                  │ HTTP Request + JWT Token
                  ↓
┌─────────────────────────────────────────┐
│    CAPA 1: JWT Authentication           │
│    Package: tymon/jwt-auth              │
│    Middleware: jwt.auth                 │
│    ✓ Valida token JWT                   │
│    ✓ Verifica expiración                │
│    ✓ Carga usuario autenticado          │
└─────────────────┬───────────────────────┘
                  │ Usuario autenticado
                  ↓
┌─────────────────────────────────────────┐
│    CAPA 2: Role Middleware              │
│    Middleware: role                     │
│    ✓ Verifica rol del usuario           │
│    ✓ Permite: admin, user               │
└─────────────────┬───────────────────────┘
                  │ Usuario con rol válido
                  ↓
┌─────────────────────────────────────────┐
│    CAPA 3: Laravel Policies             │
│    Authorization Layer                  │
│    ✓ Valida permisos específicos CRUD   │
│    ✓ viewAny, view, create, update,     │
│      delete, restore, forceDelete       │
└─────────────────┬───────────────────────┘
                  │ Usuario autorizado
                  ↓
┌─────────────────────────────────────────┐
│    CAPA 4: Controller Actions           │
│    Business Logic                       │
│    ✓ Ejecuta lógica de negocio          │
│    ✓ Retorna respuesta JSON             │
└─────────────────────────────────────────┘
```

---

## 🔒 Capas de Seguridad

### Resumen de Capas

| Capa | Componente | Responsabilidad | Ubicación |
|------|-----------|----------------|-----------|
| **1** | JWT Authentication | Autenticar usuario | `app/Http/Middleware/JwtAuth.php` |
| **2** | Role Middleware | Validar rol de usuario | `app/Http/Middleware/CheckRole.php` |
| **3** | Laravel Policies | Autorizar acciones específicas | `app/Policies/*Policy.php` |
| **4** | Controllers | Ejecutar lógica de negocio | `app/Http/Controllers/*Controller.php` |

---

## 🎫 JWT Authentication

### ¿Qué es JWT?

**JWT (JSON Web Token)** es un estándar abierto para transmitir información de forma segura entre partes como un objeto JSON. En este sistema se usa para:

- ✅ **Autenticación sin estado (stateless)**
- ✅ **No requiere sesiones en el servidor**
- ✅ **Token auto-contenido con información del usuario**

### Configuración

**Package:** `tymon/jwt-auth`

**Archivo de configuración:** `config/jwt.php`

```php
'ttl' => env('JWT_TTL', 60), // Tiempo de vida del token (minutos)
'refresh_ttl' => env('JWT_REFRESH_TTL', 20160), // Tiempo de refresh
```

### Middleware: `JwtAuth`

**Ubicación:** `app/Http/Middleware/JwtAuth.php`

```php
public function handle(Request $request, Closure $next): Response
{
    try {
        // Intenta autenticar el token JWT
        $user = JWTAuth::parseToken()->authenticate();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado'
            ], 404);
        }
        
    } catch (TokenExpiredException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Token expirado'
        ], 401);
        
    } catch (TokenInvalidException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Token inválido'
        ], 401);
        
    } catch (JWTException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Token no proporcionado'
        ], 401);
    }
    
    return $next($request);
}
```

### Flujo de Autenticación JWT

```
1. Usuario envía credenciales (email/password)
   ↓
2. Sistema valida credenciales
   ↓
3. Sistema genera token JWT
   ↓
4. Cliente recibe token
   ↓
5. Cliente envía token en header de cada petición:
   Authorization: Bearer {token}
   ↓
6. Middleware JwtAuth valida el token
   ↓
7. Si es válido, continúa al siguiente middleware
```

### Ejemplo de Login

**Endpoint:** `POST /api/auth/login`

**Request:**
```json
{
  "email": "admin@uap.edu.bo",
  "password": "password123"
}
```

**Response exitosa:**
```json
{
  "success": true,
  "message": "Login exitoso",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
    "token_type": "bearer",
    "expires_in": 3600,
    "user": {
      "id": 1,
      "name": "Admin",
      "email": "admin@uap.edu.bo",
      "role": "admin"
    }
  }
}
```

---

## 👥 Role Middleware

### Propósito

El **Role Middleware** valida que el usuario autenticado tenga uno de los roles permitidos para acceder a la ruta.

### Roles Disponibles

| Rol | Descripción | Permisos |
|-----|-------------|----------|
| **admin** | Administrador | Acceso total: CRUD completo |
| **user** | Usuario estándar | Solo lectura: viewAny, view |

### Middleware: `CheckRole`

**Ubicación:** `app/Http/Middleware/CheckRole.php`

```php
public function handle(Request $request, Closure $next, ...$roles): Response
{
    $user = auth()->user();
    
    if (!$user) {
        return response()->json([
            'success' => false,
            'message' => 'Usuario no autenticado'
        ], 401);
    }
    
    // Verifica si el usuario tiene uno de los roles permitidos
    if (!in_array($user->role, $roles)) {
        return response()->json([
            'success' => false,
            'message' => 'No tienes permisos para acceder a este recurso'
        ], 403);
    }
    
    return $next($request);
}
```

### Aplicación en Rutas

**Ubicación:** `routes/api.php`

```php
// Rutas protegidas por JWT + Role
Route::middleware(['jwt.auth', 'role:admin,user'])->group(function () {
    
    // Todos los usuarios autenticados (admin y user)
    Route::get('/materials', [MaterialController::class, 'index']);
    Route::get('/materials/{id}', [MaterialController::class, 'show']);
    
    // Solo administradores
    Route::post('/materials', [MaterialController::class, 'store']);
    Route::put('/materials/{id}', [MaterialController::class, 'update']);
    Route::delete('/materials/{id}', [MaterialController::class, 'destroy']);
});
```

---

## 🛡️ Laravel Policies

### ¿Qué son las Policies?

Las **Policies** son clases que organizan la lógica de autorización alrededor de un modelo particular. Cada Policy define qué acciones puede realizar un usuario sobre un recurso específico.

### Policies Implementadas

| Policy | Modelo | Ubicación |
|--------|--------|-----------|
| MaterialPolicy | Material | `app/Policies/MaterialPolicy.php` |
| CoursePolicy | Course | `app/Policies/CoursePolicy.php` |
| DiplomaPolicy | Diploma | `app/Policies/DiplomaPolicy.php` |
| ModulePolicy | Module | `app/Policies/ModulePolicy.php` |
| TopicPolicy | Topic | `app/Policies/TopicPolicy.php` |
| AuthorPolicy | Author | `app/Policies/AuthorPolicy.php` |
| AcademicAreaPolicy | AcademicArea | `app/Policies/AcademicAreaPolicy.php` |

### Estructura de una Policy

**Ejemplo:** `app/Policies/MaterialPolicy.php`

```php
<?php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    /**
     * Ver listado de materiales (cualquier usuario autenticado)
     */
    public function viewAny(User $user): bool
    {
        return true; // Todos los usuarios pueden ver el listado
    }

    /**
     * Ver un material específico (cualquier usuario autenticado)
     */
    public function view(User $user, Material $material): bool
    {
        return true; // Todos los usuarios pueden ver detalles
    }

    /**
     * Crear un nuevo material (solo administradores)
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Actualizar un material existente (solo administradores)
     */
    public function update(User $user, Material $material): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Eliminar un material (solo administradores)
     */
    public function delete(User $user, Material $material): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Restaurar un material eliminado (solo administradores)
     */
    public function restore(User $user, Material $material): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Eliminar permanentemente un material (solo administradores)
     */
    public function forceDelete(User $user, Material $material): bool
    {
        return $user->role === 'admin';
    }
}
```

### Registro de Policies

**Ubicación:** `app/Providers/AuthServiceProvider.php`

```php
protected $policies = [
    Material::class => MaterialPolicy::class,
    Course::class => CoursePolicy::class,
    Diploma::class => DiplomaPolicy::class,
    Module::class => ModulePolicy::class,
    Topic::class => TopicPolicy::class,
    Author::class => AuthorPolicy::class,
    AcademicArea::class => AcademicAreaPolicy::class,
];

public function boot(): void
{
    // Define gate para verificar si el usuario es admin
    Gate::define('admin', function (User $user) {
        return $user->role === 'admin';
    });
}
```

### Matriz de Permisos

| Acción | Admin | User |
|--------|-------|------|
| **viewAny** (listar) | ✅ | ✅ |
| **view** (ver detalle) | ✅ | ✅ |
| **create** (crear) | ✅ | ❌ |
| **update** (actualizar) | ✅ | ❌ |
| **delete** (eliminar) | ✅ | ❌ |
| **restore** (restaurar) | ✅ | ❌ |
| **forceDelete** (eliminar permanente) | ✅ | ❌ |

---

## 🔄 Flujo de Autenticación Completo

### Diagrama de Flujo

```
┌─────────────────────────────────────────────────────────────┐
│ 1. Cliente envía petición con JWT Token                    │
│    GET /api/materials                                        │
│    Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...         │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────┐
│ 2. Middleware: jwt.auth                                     │
│    ✓ Extrae token del header                                │
│    ✓ Valida firma del token                                 │
│    ✓ Verifica expiración                                    │
│    ✓ Carga usuario: auth()->user()                          │
│                                                              │
│    ❌ Token inválido/expirado → 401 Unauthorized            │
│    ✅ Token válido → Continúa                               │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────┐
│ 3. Middleware: role:admin,user                              │
│    ✓ Obtiene rol del usuario autenticado                    │
│    ✓ Verifica si rol está en lista permitida                │
│                                                              │
│    ❌ Rol no permitido → 403 Forbidden                      │
│    ✅ Rol válido → Continúa                                 │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────┐
│ 4. Controller: MaterialController@index                     │
│    Ejecuta: $this->authorize('viewAny', Material::class)   │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────┐
│ 5. Policy: MaterialPolicy@viewAny                           │
│    public function viewAny(User $user): bool {              │
│        return true;                                          │
│    }                                                         │
│                                                              │
│    ❌ return false → 403 Forbidden                          │
│    ✅ return true → Continúa                                │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────┐
│ 6. Lógica de Negocio                                        │
│    $materials = $this->materialService->all();              │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ↓
┌─────────────────────────────────────────────────────────────┐
│ 7. Respuesta JSON                                           │
│    return response()->json([                                 │
│        'success' => true,                                    │
│        'data' => $materials,                                 │
│        'message' => 'Materials retrieved successfully'       │
│    ], 200);                                                  │
└─────────────────────────────────────────────────────────────┘
```

---

## 💻 Implementación en Controladores

### Patrón de Implementación

Todos los controladores siguen el mismo patrón de autorización:

```php
public function accion($parametros): JsonResponse
{
    try {
        // 1. AUTORIZACIÓN: Verifica permisos antes de ejecutar lógica
        $this->authorize('accion', Modelo::class);
        
        // 2. LÓGICA DE NEGOCIO: Ejecuta operación
        $resultado = $this->service->metodo($parametros);
        
        // 3. RESPUESTA EXITOSA
        return response()->json([
            'success' => true,
            'data' => $resultado,
            'message' => 'Operación exitosa'
        ], 200);
        
    } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
        // 4. ERROR DE AUTORIZACIÓN
        return response()->json([
            'success' => false,
            'message' => 'No tienes permisos para realizar esta acción'
        ], 403);
        
    } catch (\Exception $e) {
        // 5. ERROR GENERAL
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}
```

### Ejemplo Completo: MaterialController

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use App\Services\MaterialService;
use App\Models\Material;

class MaterialController extends Controller
{
    protected MaterialService $materialService;

    public function __construct(MaterialService $materialService)
    {
        $this->materialService = $materialService;
    }

    /**
     * Listar todos los materiales
     * Requiere: viewAny permission
     */
    public function index(): JsonResponse
    {
        try {
            $this->authorize('viewAny', Material::class);
            
            $materials = $this->materialService->all();

            return response()->json([
                'success' => true,
                'data' => $materials,
                'message' => 'Materials retrieved successfully',
            ], 200);

        } catch(\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para ver los materiales',
            ], 403);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving materials: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Crear un nuevo material
     * Requiere: create permission (solo admin)
     */
    public function store(StoreMaterialRequest $request): JsonResponse
    {
        try {
            $this->authorize('create', Material::class);
            
            $material = $this->materialService->create($request->validated());

            return response()->json([
                'success' => true,
                'data' => $material,
                'message' => 'Material creado exitosamente.',
            ], 201);

        } catch(\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para crear materiales',
            ], 403);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating material: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ver un material específico
     * Requiere: view permission
     */
    public function show($id): JsonResponse
    {
        try {
            $material = $this->materialService->find((int)$id);
            $this->authorize('view', $material);

            return response()->json([
                'success' => true,
                'data' => $material,
                'message' => 'Material retrieved successfully',
            ], 200);

        } catch(\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para ver este material',
            ], 403);

        } catch(\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Material not found',
            ], 404);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving material: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Actualizar un material
     * Requiere: update permission (solo admin)
     */
    public function update(UpdateMaterialRequest $request, $id): JsonResponse
    {
        try {
            $material = $this->materialService->find((int)$id);
            $this->authorize('update', $material);
            
            $material = $this->materialService->update((int)$id, $request->validated());

            return response()->json([
                'success' => true,
                'data' => $material->fresh(),
                'message' => 'Material actualizado exitosamente.',
            ], 200);

        } catch(\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para actualizar este material',
            ], 403);

        } catch(\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Material not found',
            ], 404);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating material: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Eliminar un material
     * Requiere: delete permission (solo admin)
     */
    public function destroy($id): JsonResponse
    {
        try {
            $material = $this->materialService->find((int)$id);
            $this->authorize('delete', $material);
            
            $isDeleted = $this->materialService->delete((int)$id);

            if ($isDeleted) {
                return response()->json([
                    'success' => true,
                    'message' => 'Material eliminado exitosamente.',
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'No se pudo eliminar el material.',
            ], 500);

        } catch(\Illuminate\Auth\Access\AuthorizationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'No tienes permisos para eliminar este material',
            ], 403);

        } catch(\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Material not found',
            ], 404);

        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Error deleting material: {$e->getMessage()}",
            ], 500);
        }
    }
}
```

### Controladores con Policies Implementadas

✅ **MaterialController** - 5 métodos protegidos  
✅ **CourseController** - 5 métodos protegidos  
✅ **DiplomaController** - 5 métodos protegidos  
✅ **ModuleController** - 5 métodos protegidos  
✅ **TopicController** - 5 métodos protegidos  
✅ **AuthorController** - 5 métodos protegidos  
✅ **AcademicAreaController** - 5 métodos protegidos  

**Total: 7 controladores, 35 endpoints protegidos**

---

## 📊 Códigos de Respuesta HTTP

### Respuestas de Éxito

| Código | Nombre | Uso |
|--------|--------|-----|
| **200** | OK | Operación exitosa (GET, PUT, DELETE) |
| **201** | Created | Recurso creado exitosamente (POST) |

### Respuestas de Error

| Código | Nombre | Cuándo se usa |
|--------|--------|---------------|
| **400** | Bad Request | Datos inválidos en la petición |
| **401** | Unauthorized | Token JWT ausente, inválido o expirado |
| **403** | Forbidden | Usuario autenticado pero sin permisos |
| **404** | Not Found | Recurso no encontrado |
| **409** | Conflict | Conflicto (ej: eliminar recurso con dependencias) |
| **422** | Unprocessable Entity | Error de validación de datos |
| **500** | Internal Server Error | Error interno del servidor |

### Ejemplos de Respuestas

#### ✅ Éxito (200)
```json
{
  "success": true,
  "data": [...],
  "message": "Materials retrieved successfully"
}
```

#### ❌ Error de Autenticación (401)
```json
{
  "success": false,
  "message": "Token expirado"
}
```

#### ❌ Error de Autorización (403)
```json
{
  "success": false,
  "message": "No tienes permisos para crear materiales"
}
```

#### ❌ Recurso no encontrado (404)
```json
{
  "success": false,
  "message": "Material not found"
}
```

#### ❌ Error de validación (422)
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "title": ["El campo título es requerido"],
    "email": ["El email ya existe en el sistema"]
  }
}
```

---

## 📝 Ejemplos de Uso

### Ejemplo 1: Usuario Admin creando un Material

**1. Login como Admin**
```bash
POST /api/auth/login
Content-Type: application/json

{
  "email": "admin@uap.edu.bo",
  "password": "admin123"
}
```

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "user": {
      "id": 1,
      "name": "Admin",
      "role": "admin"
    }
  }
}
```

**2. Crear Material con el token**
```bash
POST /api/materials
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...
Content-Type: application/json

{
  "title": "Introducción a Laravel",
  "description": "Material sobre Laravel 10",
  "content": "Contenido del material...",
  "type": "pdf"
}
```

**Respuesta exitosa (201):**
```json
{
  "success": true,
  "data": {
    "id": 15,
    "title": "Introducción a Laravel",
    "description": "Material sobre Laravel 10",
    "type": "pdf",
    "created_at": "2025-10-30T10:30:00.000000Z"
  },
  "message": "Material creado exitosamente."
}
```

### Ejemplo 2: Usuario Normal intentando crear Material

**1. Login como Usuario Normal**
```bash
POST /api/auth/login

{
  "email": "user@uap.edu.bo",
  "password": "user123"
}
```

**2. Intentar crear Material**
```bash
POST /api/materials
Authorization: Bearer {user_token}

{
  "title": "Nuevo Material",
  "type": "pdf"
}
```

**Respuesta de error (403):**
```json
{
  "success": false,
  "message": "No tienes permisos para crear materiales"
}
```

### Ejemplo 3: Usuario Normal listando Materials (permitido)

**Request:**
```bash
GET /api/materials
Authorization: Bearer {user_token}
```

**Respuesta exitosa (200):**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Material 1",
      "type": "pdf"
    },
    {
      "id": 2,
      "title": "Material 2",
      "type": "video"
    }
  ],
  "message": "Materials retrieved successfully"
}
```

### Ejemplo 4: Token Expirado

**Request:**
```bash
GET /api/materials
Authorization: Bearer {expired_token}
```

**Respuesta de error (401):**
```json
{
  "success": false,
  "message": "Token expirado"
}
```

---

## 🔧 Configuración Adicional

### Middleware Adicionales

Además de JWT y Roles, el sistema cuenta con:

#### 1. **Rate Limiting**
**Middleware:** `rate.limit`  
**Ubicación:** `app/Http/Middleware/RateLimit.php`

Limita el número de peticiones por minuto para prevenir abuso.

```php
// En routes/api.php
Route::middleware(['jwt.auth', 'rate.limit'])->group(function () {
    // Rutas con límite de peticiones
});
```

#### 2. **Input Validation**
**Middleware:** `input.validation`  
**Ubicación:** `app/Http/Middleware/InputValidation.php`

Sanitiza y valida entradas para prevenir XSS y otras vulnerabilidades.

### Variables de Entorno

**Archivo:** `.env`

```env
# JWT Configuration
JWT_SECRET=tu_secreto_super_seguro
JWT_TTL=60
JWT_REFRESH_TTL=20160

# Database
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=dbGestionCursosUAP
DB_USERNAME=postgres
DB_PASSWORD=tu_password
```

---

## 🎯 Mejores Prácticas

### ✅ DO (Hacer)

1. **Siempre usar HTTPS en producción**
2. **Mantener el JWT_SECRET seguro y complejo**
3. **Implementar refresh tokens para mejor UX**
4. **Validar datos en FormRequests antes de Policies**
5. **Loguear intentos de acceso no autorizado**
6. **Usar rate limiting en endpoints sensibles**
7. **Implementar auditoría de acciones críticas**

### ❌ DON'T (No hacer)

1. **No exponer JWT_SECRET en el repositorio**
2. **No enviar tokens en URLs (solo en headers)**
3. **No guardar tokens en localStorage sin encriptar**
4. **No usar TTL muy largo para tokens**
5. **No confiar en validación solo del frontend**
6. **No ignorar logs de seguridad**

---

## 🔍 Testing de Seguridad

### Test de Autenticación

```php
// tests/Feature/AuthTest.php

public function test_usuario_no_autenticado_no_puede_acceder()
{
    $response = $this->getJson('/api/materials');
    
    $response->assertStatus(401);
    $response->assertJson([
        'success' => false,
        'message' => 'Token no proporcionado'
    ]);
}

public function test_usuario_autenticado_puede_listar_materials()
{
    $user = User::factory()->create(['role' => 'user']);
    $token = JWTAuth::fromUser($user);
    
    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                     ->getJson('/api/materials');
    
    $response->assertStatus(200);
    $response->assertJson(['success' => true]);
}
```

### Test de Autorización

```php
public function test_usuario_normal_no_puede_crear_material()
{
    $user = User::factory()->create(['role' => 'user']);
    $token = JWTAuth::fromUser($user);
    
    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                     ->postJson('/api/materials', [
                         'title' => 'Nuevo Material',
                         'type' => 'pdf'
                     ]);
    
    $response->assertStatus(403);
    $response->assertJson([
        'success' => false,
        'message' => 'No tienes permisos para crear materiales'
    ]);
}

public function test_admin_puede_crear_material()
{
    $admin = User::factory()->create(['role' => 'admin']);
    $token = JWTAuth::fromUser($admin);
    
    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                     ->postJson('/api/materials', [
                         'title' => 'Nuevo Material',
                         'type' => 'pdf',
                         'description' => 'Descripción'
                     ]);
    
    $response->assertStatus(201);
    $response->assertJson(['success' => true]);
}
```

---

## 📚 Referencias

### Documentación Oficial

- **Laravel Policies:** https://laravel.com/docs/10.x/authorization
- **JWT Auth:** https://jwt-auth.readthedocs.io/
- **Laravel Middleware:** https://laravel.com/docs/10.x/middleware
- **HTTP Status Codes:** https://developer.mozilla.org/es/docs/Web/HTTP/Status

### Archivos del Proyecto

- `app/Http/Middleware/JwtAuth.php` - Middleware JWT
- `app/Http/Middleware/CheckRole.php` - Middleware de roles
- `app/Policies/*Policy.php` - Policies de autorización
- `app/Providers/AuthServiceProvider.php` - Registro de policies
- `routes/api.php` - Definición de rutas protegidas

---

## 📞 Soporte

Para dudas o problemas con el sistema de seguridad:

1. Revisar logs en `storage/logs/laravel.log`
2. Verificar configuración en `.env`
3. Consultar documentación oficial de Laravel
4. Revisar tests en `tests/Feature/`

---

**Documento creado:** 30 de Octubre, 2025  
**Versión del sistema:** Laravel 10.x  
**Estado:** ✅ Sistema de seguridad completamente implementado
