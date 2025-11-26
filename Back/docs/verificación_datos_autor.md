# Verificación y Normalización de Datos del Modelo Autor

---

## Descripción general

La verificación y normalización del modelo **`Author`** tiene como finalidad asegurar que la información de cada autor o docente asociado a los cursos y diplomas del catálogo universitario se registre de forma **correcta, coherente y estandarizada**.  

Este control se aplica al momento de crear o actualizar un registro en la base de datos, verificando que los campos `name`, `last_name`, `dni`, `email` y `specialty` cumplan con los formatos esperados y conserven la consistencia visual del sitio institucional.

---

## Fundamentos

Durante el desarrollo del sistema se detectó la necesidad de evitar errores frecuentes en los datos ingresados manualmente, tales como:

- ❌ Nombres con caracteres inválidos o inconsistentes (`"jUaN"`, `"Ana123"`, `"JUAN   pérez"`).
- ❌ Documentos mal formateados (`"12.34.567"` en lugar de `"1234567"`).
- ❌ Direcciones de correo no válidas.
- ❌ Especialidades con números o símbolos innecesarios (`"PeDiatra.33"`, `"@Cardiólogo"`). 

> **Nota importante:** Dado que el entorno de uso es **institucional** y los registros son gestionados por personal autorizado, se determinó que **no era necesario implementar verificaciones externas o basadas en inteligencia artificial**, priorizando en cambio un sistema **ligero, seguro y fácil de mantener**, centrado en validaciones sintácticas y de formato.

---

## Principios de diseño

1. **Simplicidad y mantenibilidad:** Se buscó una solución clara y de bajo acoplamiento, basada en las herramientas nativas de Laravel, utilizando Traits y Utilidades reutilizables.

2. **Seguridad e integridad de datos:** Toda la validación se ejecuta en el backend mediante FormRequests, asegurando que solo se almacenen datos válidos, independientemente de la fuente de ingreso.

3. **Normalización automática:** Los nombres, apellidos, DNI, emails y especialidades se formatean automáticamente antes de guardar, garantizando uniformidad en toda la base de datos.

4. **Servicio limpio:** La normalización se delega a un Trait y una Utilidad, manteniendo el servicio enfocado en la lógica de negocio.

5. **Reutilización:** El sistema está diseñado para ser fácilmente aplicable a otros modelos que requieran normalización similar.

---

## Arquitectura del sistema

El sistema está compuesto por tres componentes principales:

### 1. FormRequests (Validación)
- **`StoreAuthorRequest`**: Valida datos al crear un autor
- **`UpdateAuthorRequest`**: Valida datos al actualizar un autor

**Ubicación:** `app/Http/Requests/`

### 2. Utilidad de Normalización
- **`AuthorDataNormalizer`**: Contiene toda la lógica de normalización de datos

**Ubicación:** `app/Utils/AuthorDataNormalizer.php`

### 3. Trait de Normalización
- **`NormalizesAuthorDataTrait`**: Trait que encapsula el acceso a la normalización, manteniendo el servicio limpio

**Ubicación:** `app/Traits/NormalizesAuthorDataTrait.php`

### 4. Servicio
- **`AuthorService`**: Utiliza el trait para normalizar datos antes de crear/actualizar

**Ubicación:** `app/Services/AuthorService.php`

---

## Estructura de archivos

```
app/
├── Http/
│   └── Requests/
│       ├── StoreAuthorRequest.php      # Validación al crear
│       └── UpdateAuthorRequest.php     # Validación al actualizar
├── Services/
│   └── AuthorService.php               # Usa NormalizesAuthorDataTrait
├── Traits/
│   └── NormalizesAuthorDataTrait.php   # Encapsula acceso a normalización
└── Utils/
    └── AuthorDataNormalizer.php        # Lógica de normalización
```

---

## Funcionamiento técnico

### 1. Validación en el backend (FormRequests)

Antes de que los datos lleguen al servicio, los FormRequests aplican las siguientes reglas de validación:

```php
// StoreAuthorRequest y UpdateAuthorRequest
'name' => [
    'required',
    'string',
    'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/u',
    'min:2',
    'max:60'
],
'last_name' => [
    'nullable',
    'string',
    'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/u',
    'min:2',
    'max:60'
],
'dni' => [
    'required',
    'string',
    'regex:/^[\d.\-\s]+$/', // Permite números, puntos, guiones y espacios
    'min:7',
    'max:15',
    'unique:authors,dni'
],
'email' => [
    'required',
    'email:rfc,dns', // Validación estricta de formato y dominio
    'max:100',
    'unique:authors,email'
],
'specialty' => [
    'nullable',
    'string',
    'regex:/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s,.\-]+$/u',
    'min:3',
    'max:100'
],
```
**Estas reglas garantizan que:**

- ✅ `name` y `last_name` contengan solo letras y espacios (con soporte para caracteres acentuados).
- ✅ `dni` acepte números con puntos, guiones o espacios (se normalizará después a solo números).
- ✅ `email` tenga un formato de correo válido según RFC y verifique que el dominio exista.
- ✅ `specialty` sea opcional, pero solo acepte letras, espacios y signos de puntuación simples (comas, puntos, guiones).

**Mensajes de error personalizados:** Todos los mensajes de validación están en inglés y son descriptivos para facilitar la integración con el frontend.

### 2. Normalización de campos

Una vez que los datos pasan la validación, el servicio utiliza el `NormalizesAuthorDataTrait` para normalizar los datos antes de guardarlos en la base de datos.

#### Flujo de normalización:

1. **Controller** recibe el request y valida con FormRequest
2. **Controller** llama al servicio con `$request->validated()`
3. **Service** utiliza el trait `normalizeAuthorData()` antes de crear/actualizar
4. **Trait** delega a `AuthorDataNormalizer::normalize()`
5. **Normalizer** aplica las transformaciones necesarias
6. **Service** guarda los datos normalizados en la base de datos

#### Transformaciones aplicadas:

**Nombre y Apellido:**
// Entrada: "jUAN   pérez"
// Salida:  "Juan Pérez"- Trim de espacios al inicio y final
- Normalización de espacios múltiples a uno solo
- Capitalización estándar (primera letra de cada palabra en mayúscula)

**DNI:**
// Entrada: "12.345.678" o "12-345-678" o "12 345 678"
// Salida:  "12345678"- Eliminación de puntos, guiones y espacios
- Solo se conservan números

**Email:**
// Entrada: "Juan.Perez@EXAMPLE.COM"
// Salida:  "juan.perez@example.com"- Trim de espacios
- Conversión a minúsculas

**Especialidad:**
// Entrada: "  pediatra  clínico  " o "PeDiatra.33"
// Salida:  "Pediatra Clínico" o null (si está vacío)- Trim de espacios
- Normalización de espacios múltiples
- Capitalización estándar
- Si está vacío, se convierte a `null`

### 3. Implementación en el servicio

El `AuthorService` utiliza el trait para mantener el código limpio:

```php
class AuthorService implements BaseServiceInterface {
    use ReferencableTrait;
    use NormalizesAuthorDataTrait; // <-- Trait de normalización

    public function create(array $data): Author {
        return DB::transaction(function () use ($data) {
            // Normalizar datos antes de crear
            $normalizedData = $this->normalizeAuthorData($data);
            
            $author = Author::create($normalizedData);
            return $author->fresh();
        });
    }

    public function update(int $id, array $data): Author {
        $author = $this->getById($id);

        return DB::transaction(function () use ($author, $data) {
            // Normalizar datos antes de actualizar
            $normalizedData = $this->normalizeAuthorData($data);
            
            $author->update($normalizedData);
            return $author->fresh();
        });
    }
}
```

### 4. Validación en el frontend (Opcional)

Como mejora de la experiencia de usuario, el formulario de creación/edición de autores puede incluir una verificación rápida antes del envío:

```js
const regexNombre = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
const regexEspecialidad = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s,.\-]+$/;
const regexDni = /^[\d.\-\s]+$/;

if (!regexNombre.test(nombre)) {
  setError("The name can only contain letters and spaces");
}

if (dni && !regexDni.test(dni)) {
  setError("The DNI format is invalid");
}

if (specialty && !regexEspecialidad.test(specialty)) {
  setError("The specialty can only contain letters, spaces, and simple punctuation marks (, . -)");
}

```
> **Importante:** La validación del frontend es opcional y solo mejora la UX. La validación real y la normalización siempre se realizan en el backend, garantizando la integridad de los datos.


## Ejemplos de transformación

### Ejemplo 1: Creación de autor

**Request enviado:**
```json
{
  "name": "jUAN   carlos",
  "last_name": "pÉrEz  gARCÍA",
  "dni": "12.345.678",
  "email": "Juan.Perez@EXAMPLE.COM",
  "specialty": "  pediatra  clínico  "
}
```
**Datos después de validación (FormRequest):**
- ✅ Pasan todas las validaciones

**Datos después de normalización (AuthorDataNormalizer):**
```json
{
  "name": "Juan Carlos",
  "last_name": "Pérez García",
  "dni": "12345678",
  "email": "juan.perez@example.com",
  "specialty": "Pediatra Clínico"
}
```
**Datos guardados en la base de datos:**
- Exactamente como se muestra arriba

### Ejemplo 2: Actualización de autor

**Request enviado:**
```json
{
  "name": "MARÍA",
  "dni": "98-765-432",
  "email": "MARIA@GMAIL.COM",
  "specialty": ""
}
```
**Datos normalizados:**
```json
{
  "name": "María",
  "dni": "98765432",
  "email": "maria@gmail.com",
  "specialty": null  // Se convierte a null si está vacío
}
```


## Ventajas del enfoque adoptado

- **Datos consistentes y legibles:** Todos los registros de autores mantienen el mismo formato de escritura, independientemente de cómo se ingresen.

- **Reducción de errores:** Se evitan nombres, correos o DNIs mal escritos antes de llegar a la base de datos.

- **Seguridad garantizada:** Toda verificación crítica se realiza del lado del servidor mediante FormRequests.

- **Servicio limpio:** El servicio se mantiene enfocado en la lógica de negocio, delegando la normalización al trait.

- **Reutilización:** El `AuthorDataNormalizer` y el `NormalizesAuthorDataTrait` pueden reutilizarse fácilmente en otros modelos (por ejemplo, Estudiante, Docente, Usuario).

- **Mantenimiento sencillo:** Las reglas de validación están centralizadas en FormRequests y la lógica de normalización en una única utilidad.

- **Testeable:** La normalización puede probarse de forma independiente sin necesidad de instanciar el servicio completo.

- **Escalable:** Para aplicar normalización a otro modelo, solo se necesita:
  1. Crear un nuevo normalizer (o extender `AuthorDataNormalizer`)
  2. Usar el trait en el servicio correspondiente
  3. Llamar a `normalizeAuthorData()` antes de crear/actualizar


## Conclusión

El sistema de verificación y normalización del modelo **Autor** constituye una solución eficiente y alineada con las necesidades de una plataforma académica.

Su diseño prioriza la **calidad y coherencia** de los datos, sin sacrificar rendimiento ni complejidad.
