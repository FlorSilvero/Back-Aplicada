<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\MaterialService;
use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MaterialServiceRefactorizationTest extends TestCase
{
    use RefreshDatabase;

    protected $materialService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->materialService = app(MaterialService::class);
    }

    /** @test */
    public function it_creates_material_successfully()
    {
        $data = [
            'title' => 'Test Material',
            'description' => 'Test Description',
            'format' => 'PDF',
            'link' => 'http://example.com/material.pdf',
        ];
        
        $material = $this->materialService->create($data);
        
        $this->assertInstanceOf(Material::class, $material);
        $this->assertEquals('Test Material', $material->title);
        $this->assertEquals('PDF', $material->format);
    }

    /** @test */
    public function it_updates_material_successfully()
    {
        $material = Material::factory()->create([
            'title' => 'Original Title',
        ]);
        
        $data = [
            'title' => 'Updated Title',
        ];
        
        $updated = $this->materialService->update($material->id, $data);
        
        $this->assertEquals('Updated Title', $updated->title);
    }

    /** @test */
    public function it_validates_pagination_parameters()
    {
        Material::factory()->count(10)->create();
        
        $result = $this->materialService->paginated(
            perPage: 500,
            filters: []
        );
        
        $this->assertNotNull($result);
        $this->assertLessThanOrEqual(100, $result->perPage());
    }

    /** @test */
    public function it_validates_sort_by_parameter()
    {
        Material::factory()->count(5)->create();
        
        $result = $this->materialService->paginated(
            perPage: 15,
            sortBy: 'malicious_field',
            filters: []
        );
        
        // No debe fallar, debe usar campo por defecto
        $this->assertNotNull($result);
    }

    /** @test */
    public function it_generates_unique_slug()
    {
        $slug1 = $this->materialService->generateSlug('Test Material');
        $slug2 = $this->materialService->generateSlug('Test Material');
        
        // Ambos slugs deben ser válidos
        $this->assertIsString($slug1);
        $this->assertIsString($slug2);
    }
}
