<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use App\Support\ApiResponse;

class JwtAuth {

    // El  middleware JwtAuth se ejecuta cada vez que llega una solicitud a las rutas donde se aplica.
    // se encarga de proteger rutas que requieren autenticación mediante JWT, como por ejemplo: /api/diplomas

    public function handle(Request $request, Closure $next): Response {
        
        /**
         * Es el método obligatorio de todos los middlewares en Laravel.
         * Recibe:
         *  $request → la solicitud que llegó.
         *  $next → la función que pasa la solicitud al siguiente middleware o controlador.
         *  Devuelve un Response, ya sea de éxito o de error.
         */

        try {
            // 1- Verificar si el token existe
            $token = JWTAuth::getToken(); // <-- Toma el token del request (generalmente viene en el header Authorization) 
            // --Se utiliza el metodo "getToken()" del facade "JWTAuth" (Funciones de un paquete sin crear instancias)--.
            if (!$token) {
                return ApiResponse::error('Token de autorización requerido', 401);
            }


            // 2- Verificar si el token es válido (intenta obtener el usuario asociado al token.)
            $user = JWTAuth::parseToken()->authenticate();
            if (!$user) {
                return ApiResponse::error('Token inválido', 401);
            }
            /**
             * parseToken() : Le dice al paquete JWT: “tomá el token de la solicitud y preparalo para ser leído”.
             * authenticate() : JWT decodifica el token (lo que está dentro del JWT, como el ID del usuario y los claims).
             *    Busca en la base de datos al usuario que corresponde a ese ID. Devuelve un objeto User completo, con todos sus atributos (id, name, role, is_active, etc.).
             * En otras palabras, $user ya es una instancia de del modelo User
             */


            // 3- Verificar si el usuario está activo
            if (!$user->is_active) {
                // Chequea el campo is_active del usuario.
                // Si el usuario está inactivo, bloquea el acceso (403 = Prohibido) y registra un log.
                return ApiResponse::error('Usuario bloqueado', 403);
            }


            // 4- Agregar usuario a la request
            $request->merge(['user' => $user]); // <-- Inserta el usuario autenticado dentro de la solicitud, para que los controladores puedan usarlo fácilmente.
            auth()->setUser($user); // <-- También lo asigna a auth(), así Laravel sabe que hay un usuario logueado.

            return $next($request);

            /**
             * ¿QUÉ OCURRE LUEGO?
             * 
             * Una vez que el middleware pasa estas tres verificaciones principales, la solicitud ya tiene:
             *      - Un usuario válido y activo asociado ($request->user y auth()->setUser($user)),
             *      - Un token que sabemos que es válido y no expirado.
             * A partir de aquí, otros middlewares pueden encargarse de verificaciones más específicas, como:
             *      - ¿El usuario tiene permiso para crear, editar o eliminar un recurso? (can:edit_post)
             *      - ¿El usuario tiene rol admin o USER? (role:admin)
             */

        } catch (TokenExpiredException $e) {
            return ApiResponse::error('Token expirado', 401);

        } catch (TokenInvalidException $e) {
            return ApiResponse::error('Token inválido', 401);

        } catch (JWTException $e) {
            return ApiResponse::error('Error de autenticación', 401);
            
        } catch (\Exception $e) {
            return ApiResponse::error('Error de autenticación', 401);
        }
    }
}
