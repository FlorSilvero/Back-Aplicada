<?php

namespace Tests\Unit\Traits;

use Tests\TestCase;
use App\Traits\ValidationRulesExtractor;
use App\Http\Requests\{StoreAuthorRequest, UpdateAuthorRequest};

class ValidationRulesExtractorFinalTest extends TestCase
{
    use ValidationRulesExtractor;

    /**
     * @test
     * Verifica que el trait obtiene reglas automáticamente sincronizadas
     */
    public function test_trait_gets_synchronized_rules()
    {
        // Test para reglas de creación
        $createRules = $this->getCreateValidationRules(StoreAuthorRequest::class);
        
        $this->assertIsArray($createRules);
        $this->assertArrayHasKey('name', $createRules);
        $this->assertArrayHasKey('email', $createRules);
        $this->assertStringContainsString('required', $createRules['name']);
        $this->assertStringContainsString('unique:authors,email', $createRules['email']);
        
        // Test para reglas de edición con ID
        $editRules = $this->getEditValidationRules(UpdateAuthorRequest::class, 123);
        
        $this->assertIsArray($editRules);
        $this->assertArrayHasKey('email', $editRules);
        $this->assertStringContainsString('unique:authors,email,123', $editRules['email']);
        
        echo "\n✅ Create Rules: " . json_encode($createRules, JSON_PRETTY_PRINT);
        echo "\n✅ Edit Rules: " . json_encode($editRules, JSON_PRETTY_PRINT);
    }
    
    /**
     * @test
     * Demuestra que las reglas se mantienen sincronizadas automáticamente
     */
    public function test_rules_auto_sync_with_form_request_changes()
    {
        // Si cambio las reglas en StoreAuthorRequest, automáticamente se reflejan aquí
        $rules = $this->getCreateValidationRules(StoreAuthorRequest::class);
        
        // Las reglas vienen directamente del FormRequest
        // Si modifico StoreAuthorRequest::getValidationRules(), estos tests fallarán
        // si no actualizo el FormRequest, garantizando sincronización
        
        $this->assertCount(5, $rules, 'Should have exactly 5 validation rules for Author including DNI');
        
        // Verificar campos específicos
        $expectedFields = ['name', 'last_name', 'dni', 'email', 'specialty'];
        foreach ($expectedFields as $field) {
            $this->assertArrayHasKey($field, $rules, "Field {$field} missing from rules");
        }
    }
}