<?php

namespace Tests\Unit\Traits;

use Tests\TestCase;
use App\Http\Requests\StoreAuthorRequest;

class SimpleTraitTest extends TestCase
{
    /**
     * @test
     * Test simple para verificar que podemos obtener reglas de un FormRequest
     */
    public function test_can_get_rules_from_form_request()
    {
        // Probar obtener reglas directamente
        $request = app(StoreAuthorRequest::class);
        $rules = $request->rules();
        
        $this->assertIsArray($rules);
        $this->assertNotEmpty($rules);
        
        echo "Reglas obtenidas: " . json_encode($rules);
    }
}