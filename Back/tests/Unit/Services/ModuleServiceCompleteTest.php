<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ModuleService;
use App\Services\VersionService;
use App\Models\Module;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Topic;
use App\Models\Material;
use App\Models\Course;
use App\Models\Diploma;
use App\Models\Version;
use App\DTOs\References\ModuleReferencesDto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Test completo del ModuleService después de la refactorización
 * Cubre todas las funcionalidades: CRUD, versiones, referencias, paginación
 */
class ModuleServiceCompleteTest extends TestCase
{
    use RefreshDatabase;

    protected ModuleService $moduleService;
    protected VersionService $versionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->moduleService = app(ModuleService::class);
        $this->versionService = app(VersionService::class);
    }

    /** @test */
    public function it_creates_root_module_with_all_relations()
    {
        // Preparar datos de relaciones
        $topics = Topic::factory()->count(2)->create();
        $areas = AcademicArea::factory()->count(3)->create();
        $authors = Author::factory()->count(2)->create();
        $materials = Material::factory()->count(4)->create();
        
        $data = [
            'title' => 'Desarrollo Web Frontend',
            'introduction' => 'Introducción al desarrollo frontend',
            'description' => 'Curso completo de desarrollo web frontend',
            'contenido' => 'HTML, CSS, JavaScript, React',
            'notes' => 'Incluye proyecto final',
            'topics' => $topics->pluck('id')->toArray(),
            'academic_areas' => $areas->pluck('id')->toArray(),
            'authors' => $authors->pluck('id')->toArray(),
            'materials' => $materials->pluck('id')->toArray(),
            'status' => 'published',
        ];
        
        $module = $this->moduleService->create($data);
        
        // Verificaciones básicas
        $this->assertInstanceOf(Module::class, $module);
        $this->assertEquals('Desarrollo Web Frontend', $module->title);
        $this->assertEquals('Introducción al desarrollo frontend', $module->introduction);
        
        // Verificar relaciones
        $this->assertCount(2, $module->topics);
        $this->assertCount(3, $module->academicAreas);
        $this->assertCount(2, $module->authors);
        $this->assertCount(4, $module->materials);
        
        // Verificar versión creada
        $this->assertCount(1, $module->versions);
        $this->assertEquals('published', $module->versions->first()->status);
        $this->assertEquals('1.0', $module->versions->first()->version_number);
    }

    /** @test */
    public function it_creates_child_module_with_parent_version()
    {
        // Crear módulo padre
        $parentModule = Module::factory()->create();
        $this->versionService->create('module', $parentModule->id, null, ['status' => 'published']);
        
        $data = [
            'title' => 'Desarrollo Web Frontend v2.0',
            'introduction' => 'Versión actualizada',
            'description' => 'Versión mejorada del curso',
            'contenido' => 'HTML5, CSS3, JavaScript ES6+, React 18',
            'notes' => 'Incluye hooks y context API',
            'status' => 'published',
        ];
        
        $childModule = $this->moduleService->create($data, $parentModule->id);
        
        $this->assertEquals('Desarrollo Web Frontend v2.0', $childModule->title);
        
        // Verificar relación padre-hijo en versiones
        $childVersion = $childModule->versions->first();
        $parentVersion = $parentModule->versions->first();
        
        $this->assertEquals($parentVersion->id, $childVersion->parent_version_id);
        $this->assertEquals($parentVersion->id, $childVersion->base_version_id);
    }

    /** @test */
    public function it_gets_modules_by_status_correctly()
    {
        // Crear módulos con diferentes estados (solo published y archived)
        $publishedModule = Module::factory()->create();
        $archivedModule = Module::factory()->create();
        $anotherPublishedModule = Module::factory()->create();
        
        $this->versionService->create('module', $publishedModule->id, null, ['status' => 'published']);
        $this->versionService->create('module', $archivedModule->id, null, ['status' => 'archived']);
        $this->versionService->create('module', $anotherPublishedModule->id, null, ['status' => 'published']);
        
        // Probar filtrado por estado
        $published = $this->moduleService->getByStatus('published');
        $archived = $this->moduleService->getByStatus('archived');
        
        $this->assertCount(2, $published);
        $this->assertCount(1, $archived);
        
        $publishedIds = $published->pluck('id')->toArray();
        $this->assertContains($publishedModule->id, $publishedIds);
        $this->assertContains($anotherPublishedModule->id, $publishedIds);
        $this->assertEquals($archivedModule->id, $archived->first()->id);
    }

    /** @test */
    public function it_updates_module_and_preserves_relations()
    {
        // Crear módulo con relaciones iniciales
        $module = Module::factory()->create();
        $initialTopics = Topic::factory()->count(2)->create();
        $initialAreas = AcademicArea::factory()->count(2)->create();
        
        $module->topics()->sync($initialTopics->pluck('id'));
        $module->academicAreas()->sync($initialAreas->pluck('id'));
        $this->versionService->create('module', $module->id, null, ['status' => 'published']);
        
        // Actualizar con nuevas relaciones
        $newTopics = Topic::factory()->count(3)->create();
        $newAreas = AcademicArea::factory()->count(1)->create();
        
        $updateData = [
            'title' => 'Título Actualizado',
            'description' => 'Descripción actualizada',
            'topics' => $newTopics->pluck('id')->toArray(),
            'academic_areas' => $newAreas->pluck('id')->toArray(),
            'status' => 'archived'
        ];
        
        $updated = $this->moduleService->update($module->id, $updateData);
        
        // Verificaciones
        $this->assertEquals('Título Actualizado', $updated->title);
        $this->assertCount(3, $updated->topics);
        $this->assertCount(1, $updated->academicAreas);
        
        // Verificar que el estado se actualizó
        $version = $updated->versions->first();
        $this->assertEquals('archived', $version->status);
    }

    /** @test */
    public function it_gets_module_references_correctly()
    {
        // Crear módulo
        $module = Module::factory()->create();
        
        // Crear cursos y diplomas que usan este módulo
        $course1 = Course::factory()->create();
        $course2 = Course::factory()->create();
        $diploma1 = Diploma::factory()->create();
        
        // Crear versiones para que aparezcan en las consultas
        $this->versionService->create('course', $course1->id, null, ['status' => 'published']);
        $this->versionService->create('course', $course2->id, null, ['status' => 'published']);
        $this->versionService->create('diploma', $diploma1->id, null, ['status' => 'published']);
        
        // Asociar módulo con cursos y diplomas
        $course1->modules()->attach($module->id);
        $course2->modules()->attach($module->id);
        $diploma1->modules()->attach($module->id);
        
        // Obtener referencias
        $references = $this->moduleService->getReferences($module->id);
        
        $this->assertInstanceOf(ModuleReferencesDto::class, $references);
        $this->assertEquals($module->id, $references->getEntityId());
        $this->assertEquals($module->title, $references->getEntityTitle());
        $this->assertEquals(3, $references->getTotalReference());
        
        $data = $references->toArray();
        $this->assertCount(2, $data['courses']);
        $this->assertCount(1, $data['diplomas']);
    }

    /** @test */
    public function it_handles_pagination_with_search_and_filters()
    {
        // Crear módulos de prueba
        $modules = Module::factory()->count(15)->create();
        foreach ($modules as $module) {
            $this->versionService->create('module', $module->id, null, ['status' => 'published']);
        }
        
        // Crear algunos archivados
        $archivedModules = Module::factory()->count(5)->create();
        foreach ($archivedModules as $module) {
            $this->versionService->create('module', $module->id, null, ['status' => 'archived']);
        }
        
        // Probar paginación básica
        $result = $this->moduleService->paginated(5, null, 'title', 'asc');
        
        $this->assertEquals(5, $result->perPage());
        $this->assertGreaterThan(0, $result->total());
        
        // Probar filtros por estado
        $publishedResult = $this->moduleService->paginated(10, null, 'title', 'asc', ['status' => 'published']);
        $archivedResult = $this->moduleService->paginated(10, null, 'title', 'asc', ['status' => 'archived']);
        
        $this->assertEquals(15, $publishedResult->total());
        $this->assertEquals(5, $archivedResult->total());
    }

    /** @test */
    public function it_validates_pagination_parameters_correctly()
    {
        Module::factory()->count(10)->create();
        
        // Probar límites de per_page
        $result1 = $this->moduleService->paginated(1); // Muy pequeño
        $this->assertGreaterThanOrEqual(5, $result1->perPage());
        
        $result2 = $this->moduleService->paginated(200); // Muy grande
        $this->assertLessThanOrEqual(100, $result2->perPage());
        
        // Probar sortBy inválido (debería usar default)
        $result3 = $this->moduleService->paginated(15, null, 'invalid_field');
        $this->assertNotNull($result3);
    }

    /** @test */
    public function it_throws_exception_for_nonexistent_module()
    {
        $this->expectException(ModelNotFoundException::class);
        $this->moduleService->getById(99999);
    }

    /** @test */
    public function it_deletes_module_and_cleans_up_relations()
    {
        // Crear módulo con relaciones
        $module = Module::factory()->create();
        $topics = Topic::factory()->count(2)->create();
        $module->topics()->sync($topics->pluck('id'));
        $this->versionService->create('module', $module->id, null, ['status' => 'published']);
        
        // Eliminar
        $deleted = $this->moduleService->delete($module->id);
        
        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('modules', ['id' => $module->id]);
        
        // Verificar que las relaciones pivot también se eliminaron
        $this->assertDatabaseMissing('module_topic', ['module_id' => $module->id]);
    }

    /** @test */
    public function it_handles_search_functionality()
    {
        // Crear módulos con títulos específicos
        $module1 = Module::factory()->create(['title' => 'JavaScript Avanzado']);
        $module2 = Module::factory()->create(['title' => 'Python Básico']);
        $module3 = Module::factory()->create(['title' => 'JavaScript para Principiantes']);
        
        foreach ([$module1, $module2, $module3] as $module) {
            $this->versionService->create('module', $module->id, null, ['status' => 'published']);
        }
        
        // Buscar por término
        $result = $this->moduleService->paginated(15, 'JavaScript');
        
        $this->assertEquals(2, $result->total()); // Debería encontrar 2 módulos
        
        $titles = collect($result->items())->pluck('title')->toArray();
        $this->assertContains('JavaScript Avanzado', $titles);
        $this->assertContains('JavaScript para Principiantes', $titles);
        $this->assertNotContains('Python Básico', $titles);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }
}