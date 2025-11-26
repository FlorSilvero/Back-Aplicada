<?php

namespace Tests\Unit\Traits;

use Tests\TestCase;
use App\Traits\ValidationRulesExtractor;
use App\Http\Requests\{StoreAuthorRequest, UpdateAuthorRequest, StoreTopicRequest, UpdateTopicRequest, StoreMaterialRequest, UpdateMaterialRequest};

class ValidationRulesExtractorTest extends TestCase
{
    use ValidationRulesExtractor;

    /**
     * @test
     * Verifica que se pueden extraer las reglas de creación directamente del FormRequest
     */
    public function test_can_extract_create_validation_rules_from_form_request()
    {
        $rules = $this->getCreateValidationRules(StoreAuthorRequest::class);
        
        $this->assertIsArray($rules);
        $this->assertNotEmpty($rules);
        
        // Las reglas deben venir directamente del FormRequest
        // Verificamos que existan campos esperados
        $this->assertArrayHasKey('name', $rules);
        $this->assertArrayHasKey('email', $rules);
    }

    /**
     * @test
     * Verifica que se pueden extraer las reglas de edición con ID
     */
    public function test_can_extract_edit_validation_rules_with_id()
    {
        $rules = $this->getEditValidationRules(UpdateAuthorRequest::class, 123);
        
        $this->assertIsArray($rules);
        $this->assertNotEmpty($rules);
        
        // Las reglas deben incluir el ID para unique
        $this->assertArrayHasKey('name', $rules);
        $this->assertArrayHasKey('email', $rules);
        
        // Verificar que el ID se incluye correctamente en la regla unique
        if (isset($rules['email']) && strpos($rules['email'], 'unique') !== false) {
            $this->assertStringContainsString('123', $rules['email']);
        }
    }

    /**
     * @test
     * Verifica extracción de reglas para diferentes tipos de Request
     */
    public function test_can_extract_rules_from_different_request_types()
    {
        // Test StoreTopicRequest
        $topicRules = $this->getCreateValidationRules(StoreTopicRequest::class);
        $this->assertIsArray($topicRules);
        
        // Test StoreMaterialRequest
        $materialRules = $this->getCreateValidationRules(StoreMaterialRequest::class);
        $this->assertIsArray($materialRules);
        
        // Verificar que cada uno tiene sus propias reglas
        $this->assertNotEquals($topicRules, $materialRules);
    }

    /**
     * @test
     * Verifica que el método maneja errores gracefully
     */
    public function test_handles_invalid_request_class_gracefully()
    {
        $rules = $this->getCreateValidationRules('NonExistentRequest');
        
        // Debe retornar array vacío en lugar de fallar
        $this->assertIsArray($rules);
        $this->assertEmpty($rules);
    }

    /**
     * @test
     * Verifica que las reglas se mantienen sincronizadas con los FormRequest
     */
    public function test_rules_stay_synchronized_with_form_requests()
    {
        // Extraer reglas usando el trait
        $extractedRules = $this->getCreateValidationRules(StoreAuthorRequest::class);
        
        // Debe retornar array con reglas
        $this->assertIsArray($extractedRules);
        
        // Verificar que tiene campos esperados del StoreAuthorRequest
        $expectedFields = ['name', 'email'];
        foreach ($expectedFields as $field) {
            $this->assertArrayHasKey($field, $extractedRules, "Field {$field} should exist in extracted rules");
        }
    }
}