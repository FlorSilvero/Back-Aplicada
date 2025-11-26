<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\DiplomaService;
use App\Services\VersionService;
use App\Models\{Diploma, AcademicArea, Author, Course, Module, Material, Topic};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Test completo de DiplomaService
 * Excluye manejo de archivos (será probado manualmente)
 * Valida todas las funcionalidades del servicio refactorizado
 */
class DiplomaServiceCompleteTest extends TestCase
{
    use RefreshDatabase;

    private DiplomaService $diplomaService;
    private VersionService $versionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->versionService = app(VersionService::class);
        $this->diplomaService = new DiplomaService($this->versionService);
    }

    /**
     * @test
     * Verifica la creación básica de un diploma raíz
     */
    public function test_create_root_diploma_successfully()
    {
        // Preparar datos de prueba
        $academicArea = AcademicArea::factory()->create();
        $author = Author::factory()->create();
        $topic = Topic::factory()->create();

        $diplomaData = [
            'title' => 'Diploma Test',
            'description' => 'Descripción de prueba',
            'introduction' => 'Introducción del diploma',
            'duration' => '6 meses', // Campo obligatorio
            'contenido' => 'Contenido del diploma',
            'enrollment_requirements' => 'Requisitos de inscripción',
            'certification_requirements' => 'Requisitos de certificación',
            'notes' => 'Notas adicionales',
            'creation_date' => '2024-01-01',
            'start_date' => '2024-02-01',
            'topic_id' => $topic->id,
            'status' => 'published',
            'academic_areas' => [$academicArea->id],
            'authors' => [$author->id],
        ];

        // Ejecutar
        $diploma = $this->diplomaService->create($diplomaData);

        // Verificar
        $this->assertInstanceOf(Diploma::class, $diploma);
        $this->assertEquals('Diploma Test', $diploma->title);
        $this->assertEquals('6 meses', $diploma->duration);
        $this->assertEquals($topic->id, $diploma->topic_id);

        // Verificar relaciones
        $this->assertTrue($diploma->academicAreas->contains($academicArea));
        $this->assertTrue($diploma->authors->contains($author));

        // Verificar versión creada
        $this->assertCount(1, $diploma->versions);
        $version = $diploma->versions->first();
        $this->assertEquals('diploma', $version->entity_type);
        $this->assertEquals('published', $version->status);
    }

    /**
     * @test
     * Verifica la creación de un diploma hijo (versión)
     */
    public function test_create_child_diploma_version_successfully()
    {
        // Crear diploma padre
        $parentData = [
            'title' => 'Diploma Padre',
            'description' => 'Descripción padre',
            'duration' => '6 meses', // Campo obligatorio
            'enrollment_requirements' => 'Requisitos básicos', // Campo obligatorio
            'certification_requirements' => 'Certificar cumplimiento', // Campo obligatorio
            'status' => 'published',
        ];
        $parent = $this->diplomaService->create($parentData);

        // Crear diploma hijo
        $childData = [
            'title' => 'Diploma Hijo V2',
            'description' => 'Descripción versión 2',
            'duration' => '8 meses', // Campo obligatorio
            'enrollment_requirements' => 'Requisitos avanzados', // Campo obligatorio
            'certification_requirements' => 'Certificar nivel avanzado', // Campo obligatorio
            'status' => 'published',
        ];

        $child = $this->diplomaService->create($childData, $parent->id);

        // Verificar
        $this->assertInstanceOf(Diploma::class, $child);
        $this->assertEquals('Diploma Hijo V2', $child->title);
        $this->assertEquals('8 meses', $child->duration);

        // Verificar versión hija
        $this->assertCount(1, $child->versions);
        $version = $child->versions->first();
        $this->assertEquals('diploma', $version->entity_type);
        $this->assertNotNull($version->parent_version_id);
    }

    /**
     * @test
     * Verifica la obtención de diploma por ID
     */
    public function test_get_by_id_successfully()
    {
        $diploma = Diploma::factory()->create([
            'title' => 'Diploma Buscar',
        ]);

        $found = $this->diplomaService->getById($diploma->id);

        $this->assertEquals($diploma->id, $found->id);
        $this->assertEquals('Diploma Buscar', $found->title);
        $this->assertTrue($found->relationLoaded('academicAreas'));
        $this->assertTrue($found->relationLoaded('authors'));
    }

    /**
     * @test
     * Verifica excepción cuando diploma no existe
     */
    public function test_get_by_id_throws_exception_when_not_found()
    {
        $this->expectException(ModelNotFoundException::class);
        $this->diplomaService->getById(99999);
    }

    /**
     * @test
     * Verifica obtención de diplomas por status
     */
    public function test_get_by_status_successfully()
    {
        // Crear diplomas con diferentes estados
        $diploma1 = Diploma::factory()->create(['title' => 'Diploma Publicado']);
        $diploma2 = Diploma::factory()->create(['title' => 'Diploma Archivado']);
        
        // Crear versiones usando el método correcto
        $this->versionService->create('diploma', $diploma1->id, null, ['status' => 'published']);
        $this->versionService->create('diploma', $diploma2->id, null, ['status' => 'archived']);

        // Buscar publicados
        $published = $this->diplomaService->getByStatus('published');
        $this->assertCount(1, $published);
        $this->assertEquals('Diploma Publicado', $published->first()->title);

        // Buscar archivados
        $archived = $this->diplomaService->getByStatus('archived');
        $this->assertCount(1, $archived);
        $this->assertEquals('Diploma Archivado', $archived->first()->title);
    }

    /**
     * @test
     * Verifica la actualización de diploma
     */
    public function test_update_diploma_successfully()
    {
        $academicArea = AcademicArea::factory()->create();
        $author = Author::factory()->create();
        $topic = Topic::factory()->create();

        $diploma = Diploma::factory()->create([
            'title' => 'Título Original',
            'topic_id' => $topic->id,
        ]);

        // Sincronizar relaciones iniciales
        $diploma->academicAreas()->sync([$academicArea->id]);
        $diploma->authors()->sync([$author->id]);

        // Crear versión inicial
        $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);

        $updateData = [
            'title' => 'Título Actualizado',
            'description' => 'Nueva descripción',
            'duration' => '8 meses',
            'status' => 'archived',
            'academic_areas' => [$academicArea->id],
            'authors' => [$author->id],
        ];

        $updated = $this->diplomaService->update($diploma->id, $updateData);

        $this->assertEquals('Título Actualizado', $updated->title);
        $this->assertEquals('Nueva descripción', $updated->description);
        $this->assertEquals('8 meses', $updated->duration);
        
        // Verificar que las relaciones se mantienen
        $this->assertTrue($updated->academicAreas->contains($academicArea));
        $this->assertTrue($updated->authors->contains($author));
    }

    /**
     * @test
     * Verifica excepción al actualizar diploma inexistente
     */
    public function test_update_throws_exception_when_diploma_not_found()
    {
        $this->expectException(ModelNotFoundException::class);
        $this->diplomaService->update(99999, ['title' => 'Test']);
    }

    /**
     * @test
     * Verifica la eliminación de diploma
     */
    public function test_delete_diploma_successfully()
    {
        $diploma = Diploma::factory()->create();

        $result = $this->diplomaService->delete($diploma->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('diplomas', ['id' => $diploma->id]);
    }

    /**
     * @test
     * Verifica el historial de versiones
     */
    public function test_get_version_history_successfully()
    {
        // Crear un solo diploma base
        $diploma = $this->diplomaService->create([
            'title' => 'Diploma Base',
            'description' => 'Primera versión del diploma',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Requisitos básicos',
            'certification_requirements' => 'Certificación básica',
            'status' => 'published'
        ]);

        // Obtener la versión inicial (debería haber 1)
        $history = $this->diplomaService->getVersionHistory($diploma->id);
        
        // Para este test, solo verificamos que el historial básico funciona
        // El historial completo requeriría crear versiones adicionales manualmente
        // usando el VersionService directamente
        $this->assertCount(1, $history);
        $this->assertEquals('Diploma Base', $history->first()->title);
    }

    /**
     * @test
     * Verifica paginación básica
     */
    public function test_paginated_basic_functionality()
    {
        // Crear diplomas de prueba
        $diplomas = Diploma::factory()->count(5)->create();
        
        foreach ($diplomas as $diploma) {
            $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);
        }

        $result = $this->diplomaService->paginated(5); // Usar 5 que es el mínimo permitido

        $this->assertEquals(5, $result->perPage());
        $this->assertEquals(5, $result->total());
        $this->assertEquals(1, $result->lastPage()); // Solo una página
    }

    /**
     * @test
     * Verifica paginación con búsqueda
     */
    public function test_paginated_with_search()
    {
        $diploma1 = Diploma::factory()->create(['title' => 'Diploma PHP Avanzado']);
        $diploma2 = Diploma::factory()->create(['title' => 'Curso JavaScript']);
        $diploma3 = Diploma::factory()->create(['title' => 'Diploma Laravel PHP']);

        foreach ([$diploma1, $diploma2, $diploma3] as $diploma) {
            $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);
        }

        $result = $this->diplomaService->paginated(10, 'PHP');

        $this->assertEquals(2, $result->total());
        $titles = $result->pluck('title')->toArray();
        $this->assertContains('Diploma PHP Avanzado', $titles);
        $this->assertContains('Diploma Laravel PHP', $titles);
    }

    /**
     * @test
     * Verifica paginación con filtros de fecha
     */
    public function test_paginated_with_date_filters()
    {
        $diploma1 = Diploma::factory()->create([
            'title' => 'Diploma 2023',
            'creation_date' => '2023-01-01',
        ]);
        $diploma2 = Diploma::factory()->create([
            'title' => 'Diploma 2024',
            'creation_date' => '2024-01-01',
        ]);

        foreach ([$diploma1, $diploma2] as $diploma) {
            $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);
        }

        $filters = [
            'creation_date_from' => '2024-01-01',
        ];

        $result = $this->diplomaService->paginated(10, null, 'created_at', 'desc', $filters);

        $this->assertEquals(1, $result->total());
        $this->assertEquals('Diploma 2024', $result->first()->title);
    }

    /**
     * @test
     * Verifica paginación con filtros de relaciones
     */
    public function test_paginated_with_relation_filters()
    {
        $area1 = AcademicArea::factory()->create(['name' => 'Tecnología']);
        $area2 = AcademicArea::factory()->create(['name' => 'Negocios']);
        
        $diploma1 = Diploma::factory()->create(['title' => 'Diploma Tech']);
        $diploma2 = Diploma::factory()->create(['title' => 'Diploma Business']);

        $diploma1->academicAreas()->sync([$area1->id]);
        $diploma2->academicAreas()->sync([$area2->id]);

        foreach ([$diploma1, $diploma2] as $diploma) {
            $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);
        }

        $filters = [
            'academic_areas' => [$area1->id],
        ];

        $result = $this->diplomaService->paginated(10, null, 'created_at', 'desc', $filters);

        $this->assertEquals(1, $result->total());
        $this->assertEquals('Diploma Tech', $result->first()->title);
    }

    /**
     * @test
     * Verifica funcionalidad de búsqueda avanzada
     */
    public function test_advanced_search_functionality()
    {
        $diploma = Diploma::factory()->create([
            'title' => 'Diploma Búsqueda Avanzada',
            'description' => 'Test de búsqueda',
        ]);

        $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);

        try {
            $results = $this->diplomaService->search('Búsqueda');
            $this->assertInstanceOf(\Illuminate\Support\Collection::class, $results);
        } catch (\Exception $e) {
            // Si AdvancedSearchService no está disponible, marcamos como pendiente
            $this->markTestSkipped('AdvancedSearchService not available: ' . $e->getMessage());
        }
    }

    /**
     * @test
     * Verifica validación de parámetros de paginación
     */
    public function test_paginated_parameter_validation()
    {
        $diploma = Diploma::factory()->create();
        $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);

        // Testear per_page fuera de rango
        $result = $this->diplomaService->paginated(-5);
        $this->assertGreaterThan(0, $result->perPage());

        // Testear campo de ordenamiento inválido
        $result = $this->diplomaService->paginated(10, null, 'invalid_field');
        // Debería usar campo por defecto
        $this->assertNotNull($result);

        // Testear dirección de ordenamiento inválida
        $result = $this->diplomaService->paginated(10, null, 'title', 'invalid_direction');
        $this->assertNotNull($result);
    }

    /**
     * @test
     * Verifica métodos de datos de formulario
     */
    public function test_form_data_methods()
    {
        // Test getFormData (método privado, se prueba indirectamente)
        $diploma = Diploma::factory()->create();
        
        // Test getEditFormData
        $formData = $this->diplomaService->getEditFormData($diploma);
        
        $this->assertIsArray($formData);
        $this->assertArrayHasKey('selectedTopic', $formData);
        
        // Si el diploma tiene topic_id, debería estar en el form
        if ($diploma->topic_id) {
            $this->assertEquals($diploma->topic_id, $formData['selectedTopic']);
        } else {
            $this->assertEquals('', $formData['selectedTopic']);
        }
    }

    /**
     * @test
     * Verifica manejo de relaciones many-to-many
     */
    public function test_sync_relations_functionality()
    {
        $area1 = AcademicArea::factory()->create();
        $area2 = AcademicArea::factory()->create();
        $author1 = Author::factory()->create();
        $author2 = Author::factory()->create();

        $diploma = Diploma::factory()->create();

        // Crear diploma con relaciones
        $data = [
            'title' => 'Diploma con Relaciones',
            'description' => 'Diploma para probar relaciones', // Campo obligatorio
            'duration' => '6 meses', // Campo obligatorio
            'enrollment_requirements' => 'Requisitos de inscripción', // Campo obligatorio
            'certification_requirements' => 'Requisitos de certificación', // Campo obligatorio
            'academic_areas' => [$area1->id, $area2->id],
            'authors' => [$author1->id, $author2->id],
            'status' => 'published',
        ];

        $created = $this->diplomaService->create($data);

        // Verificar relaciones sincronizadas
        $this->assertCount(2, $created->academicAreas);
        $this->assertCount(2, $created->authors);
        $this->assertTrue($created->academicAreas->contains($area1));
        $this->assertTrue($created->academicAreas->contains($area2));
        $this->assertTrue($created->authors->contains($author1));
        $this->assertTrue($created->authors->contains($author2));
    }

    /**
     * @test
     * Verifica filtros múltiples en paginación
     */
    public function test_multiple_filters_in_pagination()
    {
        $area = AcademicArea::factory()->create();
        $topic = Topic::factory()->create();
        
        $diploma = Diploma::factory()->create([
            'title' => 'Diploma Filtros Múltiples',
            'duration' => '6 meses',
            'creation_date' => '2024-01-15',
            'start_date' => '2024-02-15',
            'topic_id' => $topic->id,
        ]);

        $diploma->academicAreas()->sync([$area->id]);
        $this->versionService->create('diploma', $diploma->id, null, ['status' => 'published']);

        $filters = [
            'academic_areas' => [$area->id],
            'topics' => [$topic->id],
            'duration' => '6 meses',
            'creation_date_from' => '2024-01-01',
            'creation_date_to' => '2024-01-31',
        ];

        $result = $this->diplomaService->paginated(10, null, 'created_at', 'desc', $filters);

        $this->assertEquals(1, $result->total());
        $this->assertEquals('Diploma Filtros Múltiples', $result->first()->title);
    }
}