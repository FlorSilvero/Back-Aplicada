# Sistema de Verificación de URLs en Materiales

## Propósito del sistema

El sistema de verificación de URLs tiene como objetivo mantener actualizada la información sobre el estado de los enlaces externos asociados a los materiales. Con el tiempo, algunos enlaces pueden expirar, moverse o dejar de estar disponibles. Este sistema detecta automáticamente URLs inválidas, inalcanzables o caídas, y refleja su estado en la base de datos mediante el campo `status_url`.

## Estructura del modelo y campos utilizados

El modelo `Material` contiene los siguientes campos relevantes para la verificación de enlaces:

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | `bigint` | Identificador del material |
| `url` | `string` | Enlace externo asociado al material |
| `status_url` | `boolean` | Estado actual de la URL (`true` = válida, `false` = inválida) |
| `last_checked_at` | `datetime` | Fecha y hora de la última verificación (nullable) |

Estos campos son los mínimos necesarios para gestionar el sistema de control de URLs, reduciendo el consumo de recursos durante la verificación masiva.

## Arquitectura del sistema

### Componente principal: ChecksUrlStatusTrait

La lógica principal se implementa dentro de un Trait llamado `ChecksUrlStatusTrait`, ubicado en `app/Traits/ChecksUrlStatusTrait.php`. Este Trait puede ser utilizado por el Servicio de Materiales o cualquier otra clase que necesite ejecutar una verificación de URLs.

### Componentes del sistema

#### 1. Trait (ChecksUrlStatusTrait)

**Ubicación**: `app/Traits/ChecksUrlStatusTrait.php`

Contiene la lógica de verificación de enlaces utilizando el cliente HTTP nativo de Laravel (`Http` facade). El sistema utiliza las siguientes estrategias:

- **Peticiones HEAD primero**: Cada URL se consulta mediante una petición `HEAD`, que obtiene solo los encabezados HTTP sin descargar contenido. Esto reduce el tiempo de espera y el consumo de ancho de banda.

- **Fallback a GET**: Si la petición HEAD falla o no es exitosa, el sistema intenta automáticamente con una petición GET. Esta estrategia es necesaria porque algunos servidores bloquean peticiones HEAD pero permiten GET.

- **User-Agent personalizado**: Todas las peticiones incluyen un User-Agent válido para evitar bloqueos de servidores que requieren este header.

- **Procesamiento por chunks**: Utiliza procesamiento por chunks de 50 registros y peticiones concurrentes mediante HTTP pools para mejorar el rendimiento.

- **Timeout configurado**: El timeout está fijado en 10 segundos por defecto para evitar bloqueos prolongados.

#### 2. Comando Artisan

```bash
php artisan materials:check-urls [--all]
```

El comando `CheckMaterialUrlsCommand` ejecuta el proceso de verificación. Tiene dos modos de operación:

- **Modo por defecto**: Solo verifica URLs que nunca se verificaron o que tienen más de 1 mes sin verificar.
- **Modo `--all`**: Verifica todas las URLs sin importar la fecha de última verificación.

El comando muestra una tabla con los resultados de la verificación, incluyendo:
- ID del material
- URL verificada
- Estado actual (Activa/Inactiva)
- Estado previo
- Si el estado cambió
- Código HTTP de la respuesta

Al finalizar, muestra un resumen con totales y estadísticas de URLs activas e inactivas.

#### 3. Validación de URLs al crear/actualizar

**Ubicación**: `app/Rules/ValidUrlRule.php`

Antes de guardar una URL en la base de datos, el sistema valida que:

- La URL tenga un formato válido
- El dominio tenga un DNS válido (resuelva correctamente)
- No sea un dominio de ejemplo (example.com, test.com, localhost, etc.)

**Normalización automática**: El sistema normaliza automáticamente las URLs antes de guardarlas, convirtiendo el dominio a minúsculas. Esto evita problemas de duplicados y mejora la consistencia de los datos. Por ejemplo, `https://es.wikipediA.org/wiki/Portada` se normaliza a `https://es.wikipedia.org/wiki/Portada`.

La normalización se realiza en los Request classes (`StorematerialRequest` y `UpdatematerialRequest`) mediante el método `prepareForValidation()`, que se ejecuta antes de la validación.

#### 4. Scheduler (Tarea automática)

**Ubicación**: `app/Http/Kernel.php`

El comando se programa para ejecutarse automáticamente una vez al mes mediante el scheduler de Laravel:

```php
protected function schedule(Schedule $schedule) {
    $schedule->command('materials:check-urls')->monthly();
}
```

#### 5. Endpoint API

**Ruta**: `POST /api/materials/verify-urls`

Endpoint REST que permite al administrador ejecutar la verificación manualmente desde la interfaz web.

## Funcionamiento interno

### Método principal: checkMaterialUrls()

El Trait define un método principal `checkMaterialUrls()` que acepta los siguientes parámetros:

- `$onlyOld` (bool): Si es `true`, solo verifica URLs que nunca se verificaron o que tienen más de 1 mes sin verificar. Si es `false`, verifica todas las URLs.
- `$chunkSize` (int): Tamaño del chunk para procesamiento en lotes (por defecto 50).
- `$callback` (callable|null): Función opcional que se ejecuta por cada URL verificada. Recibe: `(id, url, status, prevStatus, changed, httpStatus)`.

El método retorna un array con:
- `total_checked`: Número total de materiales verificados
- `checked_changed`: Número de materiales cuyo estado cambió
- `checked_at`: Fecha y hora de la verificación
- `results`: Array con resultados detallados de cada URL verificada

### Proceso de verificación

| Paso | Acción | Detalles |
|------|--------|----------|
| **1** | Filtrado | Filtra solo materiales con URL definida y no vacía |
| **2** | Selección | Por defecto, solo verifica URLs que nunca se verificaron o que tienen más de 1 mes sin verificar |
| **3** | Procesamiento | Procesa las URLs en chunks de 50 para optimizar memoria |
| **4** | Peticiones concurrentes | Utiliza HTTP pools para realizar peticiones concurrentes y mejorar el rendimiento |
| **5** | Estrategia HEAD/GET | Intenta primero con HEAD, si falla intenta con GET |
| **6** | Validación | Si una URL responde con código 2xx o 3xx, se marca como válida (`status_url = true`) |
| **7** | Error handling | Si ocurre un error (timeout, 404, etc.), se marca como inválida (`status_url = false`) |
| **8** | Actualización | Actualiza `last_checked_at` con la fecha y hora de la verificación |
| **9** | Optimización | Solo actualiza `status_url` si el estado cambió, reduciendo escrituras innecesarias |

### Decisiones de diseño

**Uso de HEAD primero**: Las peticiones HEAD son más eficientes porque no descargan el contenido completo de la página, solo los encabezados HTTP. Esto reduce significativamente el tiempo de verificación y el consumo de ancho de banda.

**Fallback a GET**: Algunos servidores bloquean peticiones HEAD por razones de seguridad o configuración. El fallback a GET asegura que el sistema pueda verificar URLs incluso cuando HEAD no está disponible.

**User-Agent personalizado**: Muchos servidores bloquean peticiones que no incluyen un User-Agent válido. El sistema incluye un User-Agent estándar para evitar estos bloqueos.

**Procesamiento por chunks**: Procesar las URLs en lotes de 50 evita cargar todos los registros en memoria simultáneamente, mejorando el rendimiento en bases de datos grandes.

**Peticiones concurrentes**: El uso de HTTP pools permite verificar múltiples URLs simultáneamente, reduciendo significativamente el tiempo total de verificación.

**Actualización selectiva**: El sistema solo actualiza el campo `status_url` cuando el estado cambia, reduciendo las escrituras a la base de datos y mejorando el rendimiento.

**Normalización de URLs**: La normalización automática del dominio a minúsculas evita problemas de duplicados y mejora la consistencia. Los dominios DNS no son case-sensitive, por lo que `Wikipedia.org` y `wikipedia.org` son técnicamente equivalentes.

## Ejecución manual

### Desde consola

**Verificar solo URLs no verificadas o con más de 1 mes sin verificar:**
```bash
php artisan materials:check-urls
```

**Verificar todas las URLs (ignorar fecha de última verificación):**
```bash
php artisan materials:check-urls --all
```

### Salida del comando

El comando muestra una tabla con los resultados de la verificación:

```
Resultados de la verificación:
+----+-------------------------------------------------+------------+---------------+--------+------+
| ID | URL                                             | Estado     | Estado Previo | Cambió | HTTP |
+----+-------------------------------------------------+------------+---------------+--------+------+
| 1  | https://example.com/intro_programming.pdf       | ✗ Inactiva | ✗ Inactiva    | No     | N/A  |
| 7  | https://es.wikipedia.org/wiki/Wikipedia:Portada  | ✓ Activa   | ✗ Inactiva    | Sí     | 200  |
+----+-------------------------------------------------+------------+---------------+--------+------+

Resumen:
  • Total de materiales verificados: 7
  • Materiales con estado actualizado: 2
  • Fecha de verificación: 2025-11-13 14:16:53

Estadísticas:
  • URLs activas: 2
  • URLs inactivas: 5
```

### Desde la API (Interfaz Web)

El administrador puede ejecutar la verificación desde la interfaz web mediante el endpoint API.

## Validación de URLs al crear/actualizar

### Regla de validación: ValidUrlRule

**Ubicación**: `app/Rules/ValidUrlRule.php`

La regla de validación personalizada verifica:

1. **Formato de URL**: Valida que la URL tenga un formato válido usando `filter_var()` con `FILTER_VALIDATE_URL`.

2. **DNS válido**: Verifica que el dominio tenga un DNS válido usando `gethostbyname()` (compatible con Windows) y `checkdnsrr()` como fallback (si está disponible).

3. **Dominios de ejemplo**: Rechaza dominios de ejemplo como `example.com`, `test.com`, `localhost`, etc., y sus subdominios.

### Normalización automática

**Ubicación**: `app/Http/Requests/StorematerialRequest.php` y `app/Http/Requests/UpdatematerialRequest.php`

Antes de validar, el método `prepareForValidation()` normaliza automáticamente la URL:

1. Parsea la URL para extraer el dominio
2. Convierte el dominio a minúsculas
3. Reconstruye la URL con el dominio normalizado
4. Reemplaza el valor original con la versión normalizada

Esta normalización ocurre antes de la validación, por lo que la URL se guarda siempre en formato normalizado en la base de datos.

## Ejemplo de salida esperada

Al finalizar el proceso, los materiales en la base de datos tendrán sus campos actualizados:

| ID | URL | Status URL | Última verificación |
|----|-----|-----------|---------------------|
| 1 | https://example.com | `true` | 2025-11-01 09:30:00 |
| 2 | https://old-site.com/page | `false` | 2025-11-01 09:30:02 |
| 3 | https://another.com | `true` | 2025-11-01 09:30:04 |

## Beneficios del diseño

**Rendimiento optimizado**
- No descarga contenido completo, solo encabezados HTTP → verificación rápida
- Procesamiento por chunks y peticiones concurrentes → mejor rendimiento
- Mantiene bajo consumo de memoria y CPU
- Actualización selectiva reduce escrituras innecesarias

**Arquitectura limpia**
- Sin logs ni archivos temporales innecesarios
- Código desacoplado mediante Trait reutilizable
- Compatible con ejecución automática y manual
- Callback opcional permite extensibilidad

**Flexibilidad**
- Permite verificación selectiva (solo URLs viejas) o completa (todas las URLs)
- Configuración de timeouts personalizable
- Integración fácil con interfaces web
- Soporte para callbacks personalizados

**Robustez**
- Fallback automático HEAD → GET
- User-Agent personalizado evita bloqueos
- Manejo de errores robusto
- Compatible con diferentes sistemas operativos (Windows/Linux)

**Consistencia de datos**
- Normalización automática de URLs
- Evita duplicados por diferencias de mayúsculas
- Validación estricta antes de guardar

## Guía de Implementación para Frontend

### Endpoint de Verificación Manual

#### Información del endpoint

| Atributo | Valor |
|----------|-------|
| **URL** | `POST /api/materials/verify-urls` |
| **Autenticación** | Requiere token JWT (solo administradores) |
| **Content-Type** | `application/json` |

**Request Body (opcional):**

```json
{
  "all": false
}
```

Si `all` es `true`, verifica todas las URLs. Si es `false`, solo las que necesitan verificación.

**Response Exitosa (200):**

```json
{
  "success": true,
  "message": "URL verification completed successfully",
  "data": {
    "total_checked": 150,
    "checked_changed": 12,
    "checked_at": "2025-11-15 14:30:00"
  }
}
```

**Campos de la respuesta:**
- `total_checked`: Número total de materiales verificados
- `checked_changed`: Número de materiales cuyo estado cambió (de válido a inválido o viceversa)
- `checked_at`: Fecha y hora en que se completó la verificación

**Response de Error (403):**

```json
{
  "success": false,
  "message": "Forbidden"
}
```

**Response de Error (500):**

```json
{
  "success": false,
  "message": "Internal server error"
}
```

### Campos de Material para Indicadores

Al obtener materiales (endpoints `GET /api/materials` o `GET /api/materials/{id}`), cada material incluye:

```json
{
  "id": 1,
  "title": "Material de ejemplo",
  "url": "https://example.com",
  "status_url": true,
  "last_checked_at": "2025-11-15 14:30:00",
  // ... otros campos
}
```

**Campos relevantes:**
- `status_url` (boolean): `true` = URL válida, `false` = URL inválida, `null` = nunca verificada
- `last_checked_at` (string|null): Fecha de última verificación en formato `YYYY-MM-DD HH:mm:ss` o `null` si nunca se verificó

### Ejemplo de Implementación en React

```javascript
// Función para ejecutar verificación manual
const verifyUrls = async (verifyAll = false) => {
  try {
    const response = await fetch('/api/materials/verify-urls', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify({ all: verifyAll })
    });
    
    const data = await response.json();
    
    if (data.success) {
      console.log(`Verificadas: ${data.data.total_checked}, Cambiadas: ${data.data.checked_changed}`);
      return data.data;
    } else {
      throw new Error(data.message);
    }
  } catch (error) {
    console.error('Error verificando URLs:', error);
    throw error;
  }
};

// Componente para mostrar estado de URL
const MaterialUrlStatus = ({ material }) => {
  const isStatusOk = material.status_url === true;
  const lastChecked = material.last_checked_at 
    ? new Date(material.last_checked_at) 
    : null;
  
  const daysSinceChecked = lastChecked 
    ? Math.floor((new Date() - lastChecked) / (1000 * 60 * 60 * 24))
    : null;
  
  const needsCheck = daysSinceChecked === null || daysSinceChecked > 30;
  
  return (
    <div className="url-status">
      {isStatusOk ? (
        <span className="status-ok">URL válida</span>
      ) : material.status_url === false ? (
        <span className="status-error">URL inválida</span>
      ) : (
        <span className="status-unknown">No verificada</span>
      )}
      
      {lastChecked && (
        <span className="last-checked">
          Verificada hace {daysSinceChecked} días
        </span>
      )}
      
      {needsCheck && (
        <span className="warning">Necesita verificación</span>
      )}
    </div>
  );
};

// Botón para ejecutar verificación manual
const VerifyUrlsButton = () => {
  const [loading, setLoading] = useState(false);
  
  const handleVerify = async (verifyAll) => {
    setLoading(true);
    try {
      const result = await verifyUrls(verifyAll);
      alert(`Verificación completada: ${result.total_checked} URLs verificadas, ${result.checked_changed} cambiaron de estado`);
    } catch (error) {
      alert('Error al verificar URLs: ' + error.message);
    } finally {
      setLoading(false);
    }
  };
  
  return (
    <div>
      <button 
        onClick={() => handleVerify(false)} 
        disabled={loading}
      >
        {loading ? 'Verificando...' : 'Verificar URLs pendientes'}
      </button>
      <button 
        onClick={() => handleVerify(true)} 
        disabled={loading}
      >
        {loading ? 'Verificando...' : 'Verificar todas las URLs'}
      </button>
    </div>
  );
};
```

### Lógica de Indicadores Recomendada

1. **Estado de URL:**
   - `status_url === true` → Mostrar indicador verde (URL válida)
   - `status_url === false` → Mostrar indicador rojo (URL inválida)
   - `status_url === null` → Mostrar indicador gris (No verificada)

2. **Necesita verificación:**
   - Si `last_checked_at === null` → Nunca verificada, necesita verificación
   - Si `last_checked_at` tiene más de 30 días → Necesita verificación
   - Mostrar advertencia o badge de "Pendiente"

3. **Filtros sugeridos:**
   - Filtrar por materiales con URLs inválidas (`status_url === false`)
   - Filtrar por materiales que necesitan verificación
   - Ordenar por `last_checked_at` (más antiguos primero)

4. **Acciones sugeridas:**
   - Botón "Verificar URLs" en la vista de materiales (solo admin)
   - Opción para verificar solo URLs pendientes o todas
   - Mostrar progreso durante la verificación (si es posible)
   - Notificación al completar la verificación con resumen de resultados

## Notas Técnicas

- El sistema solo verifica materiales que tienen `url` definida y no vacía
- Por defecto, solo verifica URLs que nunca se verificaron o que tienen más de 1 mes sin verificar
- El proceso puede tardar varios minutos dependiendo de la cantidad de materiales
- Se recomienda mostrar un indicador de carga durante la verificación
- El timeout de cada petición HTTP es de 10 segundos
- Las URLs se procesan en lotes de 50 para optimizar memoria y rendimiento
- Las URLs se normalizan automáticamente al crear o actualizar (dominio en minúsculas)
- El sistema valida que las URLs tengan DNS válido y rechaza dominios de ejemplo
- El comando muestra una tabla detallada con los resultados de la verificación
