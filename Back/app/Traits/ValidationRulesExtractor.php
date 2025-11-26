<?php

namespace App\Traits;

/**
 * Trait ValidationRulesExtractor
 * 
 * Extrae automáticamente las reglas de validación de los FormRequest
 * evitando duplicación y manteniéndose sincronizado automáticamente.
 * 
 * Solución: Delegamos a métodos estáticos en los FormRequest para 
 * obtener reglas sin instanciación completa.
 */
trait ValidationRulesExtractor {

    /**
     * Obtiene las reglas de validación para el método create
     * 
     * @param string $storeRequestClass
     * @return array
     */
    protected function getCreateValidationRules(string $storeRequestClass): array {
        // Verificar si el FormRequest tiene método estático para reglas
        if (method_exists($storeRequestClass, 'getValidationRules')) {
            return $storeRequestClass::getValidationRules();
        }
        
        // Si no tiene método estático, usar instancia simple
        try {
            $instance = new $storeRequestClass();
            return $instance->rules();
        } catch (\Exception $e) {
            // Fallback vacío si hay problemas
            return [];
        }
    }

    /**
     * Obtiene las reglas de validación para el método edit
     * 
     * @param string $updateRequestClass
     * @param mixed $id El ID de la entidad a editar
     * @return array
     */
    protected function getEditValidationRules(string $updateRequestClass, $id): array {
        // Verificar si el FormRequest tiene método estático para reglas con ID
        if (method_exists($updateRequestClass, 'getValidationRules')) {
            return $updateRequestClass::getValidationRules($id);
        }
        
        // Crear instancia con simulación de route parameter para unique rules
        try {
            $instance = new $updateRequestClass();
            
            // Simular route parameter para reglas que lo necesitan
            $instance->setRouteResolver(function() use ($id) {
                return new class($id) {
                    private $id;
                    public function __construct($id) { $this->id = $id; }
                    public function parameter($key, $default = null) { 
                        return $key === 'id' ? $this->id : $default; 
                    }
                };
            });
            
            return $instance->rules();
        } catch (\Exception $e) {
            // Fallback vacío si hay problemas
            return [];
        }
    }
}