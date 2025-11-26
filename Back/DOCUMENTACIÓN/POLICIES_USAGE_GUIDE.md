# 📋 Guía de Uso de Policies

## ✅ Cambios Realizados

### 1. **Eliminada la Protección CSRF**
- ❌ Eliminado `csrf.protection` de todas las rutas API
- ✅ JWT ya proporciona protección suficiente contra CSRF
- 🎯 API más simple y sin conflictos de sesión

### 2. **Policies Implementadas y Registradas**
Todas las policies ahora están correctamente configuradas:

- ✅ `MaterialPolicy` - Para materiales
- ✅ `CoursePolicy` - Para cursos
- ✅ `DiplomaPolicy` - Para diplomas
- ✅ `ModulePolicy` - Para módulos
- ✅ `TopicPolicy` - Para tópicos
- ✅ `AuthorPolicy` - Para autores
- ✅ `AcademicAreaPolicy` - Para áreas académicas

**Reglas implementadas:**
- 👀 **Ver lista y detalle**: Cualquier usuario autenticado
- ✏️ **Crear, actualizar, eliminar**: Solo administradores

---

## 🔧 Cómo Usar las Policies en Controladores

### **Opción 1: Usar `authorize()` en el Controlador**

```php
// MaterialController.php
public function store(Request $request)
{
    // Verificar autorización antes de crear
    $this->authorize('create', Material::class);
    
    $material = Material::create($request->validated());
    
    return response()->json([
        'success' => true,
        'data' => $material
    ], 201);
}

public function update(Request $request, $id)
{
    $material = Material::findOrFail($id);
    
    // Verificar autorización antes de actualizar
    $this->authorize('update', $material);
    
    $material->update($request->validated());
    
    return response()->json([
        'success' => true,
        'data' => $material
    ]);
}

public function destroy($id)
{
    $material = Material::findOrFail($id);
    
    // Verificar autorización antes de eliminar
    $this->authorize('delete', $material);
    
    $material->delete();
    
    return response()->json([
        'success' => true,
        'message' => 'Material eliminado exitosamente'
    ]);
}
```

### **Opción 2: Usar el Helper `Gate::authorize()`**

```php
use Illuminate\Support\Facades\Gate;

public function store(Request $request)
{
    Gate::authorize('create', Material::class);
    
    // Continuar con la lógica...
}
```

### **Opción 3: Verificar sin Lanzar Excepción**

```php
public function update(Request $request, $id)
{
    $material = Material::findOrFail($id);
    
    // Verificar sin lanzar excepción
    if (auth()->user()->cannot('update', $material)) {
        return response()->json([
            'success' => false,
            'message' => 'No tienes permisos para actualizar este material'
        ], 403);
    }
    
    // Continuar con la lógica...
}
```

---

## 🎯 Métodos Disponibles en las Policies

Cada policy tiene los siguientes métodos:

| Método | Descripción | Quién puede |
|--------|-------------|-------------|
| `viewAny` | Ver lista completa | Todos los usuarios |
| `view` | Ver un elemento específico | Todos los usuarios |
| `create` | Crear nuevo elemento | Solo administradores |
| `update` | Actualizar elemento | Solo administradores |
| `delete` | Eliminar elemento | Solo administradores |
| `restore` | Restaurar elemento eliminado | Solo administradores |
| `forceDelete` | Eliminar permanentemente | Solo administradores |

---

## 🔄 Diferencia entre Middleware `role` y Policies

### **Middleware `role`** (En las rutas)
```php
Route::post('/', [MaterialController::class, 'store'])
    ->middleware('role:admin');
```
- ✅ **Ventaja**: Protección a nivel de ruta, rápido
- ❌ **Desventaja**: No tiene acceso al modelo específico
- 🎯 **Usar cuando**: Necesitas proteger toda una ruta basándote solo en el rol

### **Policies** (En los controladores)
```php
$this->authorize('update', $material);
```
- ✅ **Ventaja**: Tiene acceso al modelo, lógica más compleja
- ✅ **Ventaja**: Más flexible, puede verificar propiedades del modelo
- 🎯 **Usar cuando**: La autorización depende de datos del modelo

---

## 💡 Recomendación: Combinar Ambos

```php
// En routes/api.php
Route::prefix('materials')
    ->middleware(['jwt.auth', 'rate.limit:30,1'])
    ->group(function () {
        // Rutas públicas (solo lectura)
        Route::get('/', [MaterialController::class, 'index']);
        Route::get('/{id}', [MaterialController::class, 'show']);
        
        // Rutas protegidas con middleware + policy en controlador
        Route::post('/', [MaterialController::class, 'store'])
            ->middleware('role:admin'); // Middleware como primera barrera
        
        Route::put('/{id}', [MaterialController::class, 'update'])
            ->middleware('role:admin');
        
        Route::delete('/{id}', [MaterialController::class, 'destroy'])
            ->middleware('role:admin');
    });

// En MaterialController.php
public function store(Request $request)
{
    // Policy como segunda verificación (opcional pero recomendado)
    $this->authorize('create', Material::class);
    
    // Lógica...
}
```

---

## 🚀 Ejemplo Completo en un Controlador

```php
<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    /**
     * Ver lista de materiales
     * Policy: viewAny (todos los usuarios autenticados)
     */
    public function index()
    {
        $this->authorize('viewAny', Material::class);
        
        $materials = Material::all();
        
        return response()->json([
            'success' => true,
            'data' => $materials
        ]);
    }
    
    /**
     * Ver un material específico
     * Policy: view (todos los usuarios autenticados)
     */
    public function show($id)
    {
        $material = Material::findOrFail($id);
        
        $this->authorize('view', $material);
        
        return response()->json([
            'success' => true,
            'data' => $material
        ]);
    }
    
    /**
     * Crear un material
     * Policy: create (solo administradores)
     */
    public function store(Request $request)
    {
        $this->authorize('create', Material::class);
        
        $material = Material::create($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $material
        ], 201);
    }
    
    /**
     * Actualizar un material
     * Policy: update (solo administradores)
     */
    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);
        
        $this->authorize('update', $material);
        
        $material->update($request->validated());
        
        return response()->json([
            'success' => true,
            'data' => $material
        ]);
    }
    
    /**
     * Eliminar un material
     * Policy: delete (solo administradores)
     */
    public function destroy($id)
    {
        $material = Material::findOrFail($id);
        
        $this->authorize('delete', $material);
        
        $material->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Material eliminado exitosamente'
        ]);
    }
}
```

---

## ⚠️ Manejo de Errores

Cuando `authorize()` falla, Laravel automáticamente devuelve:
- **HTTP 403 Forbidden**
- Mensaje: "This action is unauthorized."

Si quieres personalizar el mensaje, usa el método `cannot()`:

```php
if (auth()->user()->cannot('update', $material)) {
    return response()->json([
        'success' => false,
        'message' => 'No tienes permisos para actualizar este material'
    ], 403);
}
```

---

## 🎓 Próximos Pasos Recomendados

1. **Agregar policies a los controladores existentes**
2. **Agregar tests para las policies**
3. **Considerar agregar campo `created_by` a los modelos** para permisos más granulares
4. **Documentar las respuestas de error en tu API**

---

## 📚 Recursos Adicionales

- [Laravel Policies Documentation](https://laravel.com/docs/authorization#creating-policies)
- [Laravel Gates Documentation](https://laravel.com/docs/authorization#gates)
