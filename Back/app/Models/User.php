<?php

namespace App\Models;


/**
 * Este archivo define el modelo User, que representa a los usuarios de la aplicación en la base de datos y en el sistema de autenticación JWT.
 * Es el modelo que Laravel usa para cosas como: iniciar sesión, verificar contraseñas, asignar roles y permisos, y generar tokens JWT (para APIs).
 */

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; // <-- Permite enviar notificaciones al usuario (por mail, SMS, etc.). --Recuperación de contraseñas--
use Tymon\JWTAuth\Contracts\JWTSubject; // <--Interfaz del paquete Tymon JWT para usar tokens JWT.
use Spatie\Permission\Traits\HasRoles; // <--Trait (Conjunto de funciones) del paquete Spatie Permissions, que agrega manejo de roles y permisos.

/**
 * Authenticatable es una clase base que viene incluida con Laravel y está pensada para 
 * representar a un usuario autenticable del sistema (es decir, alguien que puede iniciar sesión).
 * Authenticatable	Una clase de Laravel que representa a un usuario autenticable
 * Dónde está? : Illuminate\Foundation\Auth\User
 * Para qué sirve: Proporciona las funciones básicas de autenticación
 * Por qué no la ves definida¡: Porque forma parte del framework, no de tu código
 * 
 */

class User extends Authenticatable implements JWTSubject { // <-- Permite evitar tener qeu definir a "mano" todas las funcionalidades que se necesitan

    /**
     * Extiende Authenticatable → hereda todas las funciones de autenticación (login, remember_token, etc.).
     * Implementa JWTSubject → obliga a definir los métodos para trabajar con JWT.
     */


    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    // Al escribir "use HasRole" dentro de la clase User, automáticamente el modelo User ahora puede manejar roles y permisos usando esas funciones.
    // le da a los usuarios la habilidad de tener roles (admin, alumno, profesor, etc) y permisos (crear, leer, actualizar, borrar), sin tener que programarlo desde cero.

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [ // <-- Datos que se pueden asignar masivamente
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [ // <-- Indica qué atributos no deben mostrarse cuando el modelo se convierte en JSON o array
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     */
    public function getJWTIdentifier() { // <-- Función obligatoria por la interfaz JWTSubject
        // Devuelve el ID del usuario (clave primaria) para incluirlo dentro del token JWT.
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     */
    public function getJWTCustomClaims() { // <-- Función obligatoria por la interfaz JWTSubject
        // Agrega información extra dentro del token JWT (en este caso, el rol y si está activo).
        // Así, cuando el servidor valida el token, puede saber de inmediato el estado y nivel del usuario.
        return [
            'role' => $this->role,
            'is_active' => $this->is_active,
        ];
    }



    /**
     * Metodos helpers para verificar el rol del usuario
     */
    public function hasRole($role) {
        return $this->role === $role;
    }
    
    public function isAdmin() {
        return $this->role === 'admin';
    }
    
    public function isUser() {
        return $this->role === 'user';
    }
}
