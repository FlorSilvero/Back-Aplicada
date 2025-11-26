<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\CourseService;
use App\Services\VersionService;
use App\Models\Course;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Topic;
use App\Models\Material;
use App\Models\Module;
use App\Models\Diploma;
use App\Models\Version;
use App\DTOs\References\CourseReferencesDto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\ModelNotFoundException;

/**
 * Test completo del CourseService después de la refactorización
 * Cubre todas las funcionalidades: CRUD, versiones, referencias, paginación
 */
class CourseServiceCompleteTest extends TestCase
{
    use RefreshDatabase;

    protected CourseService $courseService;
    protected VersionService $versionService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->courseService = app(CourseService::class);
        $this->versionService = app(VersionService::class);
    }

    /** @test */
    public function it_creates_root_course_with_all_relations()
    {
        // Preparar datos de relaciones
        $topic = Topic::factory()->create();
        $areas = AcademicArea::factory()->count(2)->create();
        $authors = Author::factory()->count(3)->create();
        $materials = Material::factory()->count(5)->create();
        $modules = Module::factory()->count(4)->create();
        
        $data = [
            'title' => 'Curso Full Stack Developer',
            'introduction' => 'Conviértete en desarrollador full stack',
            'description' => 'Curso completo de desarrollo web full stack',
            'contenido' => 'Frontend: React, Backend: Node.js, DB: MongoDB',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Conocimientos básicos de programación',
            'certification_requirements' => 'Proyecto final aprobado',
            'notes' => 'Incluye mentoría 1:1',
            'topic_id' => $topic->id,
            'academic_areas' => $areas->pluck('id')->toArray(),
            'authors' => $authors->pluck('id')->toArray(),
            'materials' => $materials->pluck('id')->toArray(),
            'modules' => $modules->pluck('id')->toArray(),
            'status' => 'published',
        ];
        
        $course = $this->courseService->create($data);
        
        // Verificaciones básicas
        $this->assertInstanceOf(Course::class, $course);
        $this->assertEquals('Curso Full Stack Developer', $course->title);
        $this->assertEquals('6 meses', $course->duration);
        $this->assertEquals($topic->id, $course->topic_id);
        
        // Verificar relaciones M:M
        $this->assertCount(2, $course->academicAreas);
        $this->assertCount(3, $course->authors);
        $this->assertCount(5, $course->materials);
        $this->assertCount(4, $course->modules);
        
        // Verificar versión creada
        $this->assertCount(1, $course->versions);
        $this->assertEquals('published', $course->versions->first()->status);
        $this->assertEquals('1.0', $course->versions->first()->version_number);
    }

    /** @test */
    public function it_creates_child_course_with_version_hierarchy()
    {
        // Crear curso padre
        $parentCourse = Course::factory()->create();
                $this->versionService->create('course', $parentCourse->id, null, ['status' => 'published']);
        
        $data = [
            'title' => 'Curso Full Stack Developer v2.0',
            'introduction' => 'Versión actualizada con tecnologías modernas',
            'description' => 'Ahora incluye TypeScript y GraphQL',
            'contenido' => 'Frontend: React+TS, Backend: Node.js+GraphQL, DB: PostgreSQL',
            'duration' => '8 meses',
            'enrollment_requirements' => 'Conocimientos de JavaScript',
            'certification_requirements' => 'Portafolio completo',
            'notes' => 'Incluye deployment con Docker',
            'status' => 'archived',
        ];
        
        $childCourse = $this->courseService->create($data, $parentCourse->id);
        
        $this->assertEquals('Curso Full Stack Developer v2.0', $childCourse->title);
        
        // Verificar jerarquía de versiones
        $childVersion = $childCourse->versions->first();
        $parentVersion = $parentCourse->versions->first();
        
        $this->assertEquals($parentVersion->id, $childVersion->parent_version_id);
        $this->assertEquals($parentVersion->id, $childVersion->base_version_id);
        $this->assertEquals('archived', $childVersion->status);
    }

    /** @test */
    public function it_gets_courses_by_status_with_proper_filtering()
    {
        // Crear cursos con diferentes estados (solo published y archived)
        $publishedCourse = Course::factory()->create();
        $archivedCourse = Course::factory()->create();
        $anotherPublishedCourse = Course::factory()->create();
        
        $this->versionService->create('course', $publishedCourse->id, null, ['status' => 'published']);
        $this->versionService->create('course', $archivedCourse->id, null, ['status' => 'archived']);
        $this->versionService->create('course', $anotherPublishedCourse->id, null, ['status' => 'published']);
        
        // Probar filtrado por estado
        $published = $this->courseService->getByStatus('published');
        $archived = $this->courseService->getByStatus('archived');
        
        $this->assertCount(2, $published);
        $this->assertCount(1, $archived);
        
        $publishedIds = $published->pluck('id')->toArray();
        $this->assertContains($publishedCourse->id, $publishedIds);
        $this->assertContains($anotherPublishedCourse->id, $publishedIds);
        $this->assertEquals($archivedCourse->id, $archived->first()->id);
    }

    /** @test */
    public function it_updates_course_with_complex_relations()
    {
        // Crear curso con relaciones iniciales
        $topic = Topic::factory()->create();
        $course = Course::factory()->create(['topic_id' => $topic->id]);
        
        $initialAreas = AcademicArea::factory()->count(2)->create();
        $initialModules = Module::factory()->count(3)->create();
        
        $course->academicAreas()->sync($initialAreas->pluck('id'));
        $course->modules()->sync($initialModules->pluck('id'));
        $this->versionService->create('course', $course->id, null, ['status' => 'published']);
        
        // Preparar actualización
        $newTopic = Topic::factory()->create();
        $newAreas = AcademicArea::factory()->count(4)->create();
        $newModules = Module::factory()->count(2)->create();
        
        $updateData = [
            'title' => 'Curso Actualizado',
            'duration' => '12 semanas',
            'topic_id' => $newTopic->id,
            'academic_areas' => $newAreas->pluck('id')->toArray(),
            'modules' => $newModules->pluck('id')->toArray(),
            'status' => 'archived'
        ];
        
        $updated = $this->courseService->update($course->id, $updateData);
        
        // Verificaciones
        $this->assertEquals('Curso Actualizado', $updated->title);
        $this->assertEquals('12 semanas', $updated->duration);
        $this->assertEquals($newTopic->id, $updated->topic_id);
        $this->assertCount(4, $updated->academicAreas);
        $this->assertCount(2, $updated->modules);
        
        // Verificar cambio de estado
        $version = $updated->versions->first();
        $this->assertEquals('archived', $version->status);
    }

    /** @test */
    public function it_gets_course_references_from_diplomas()
    {
        // Crear curso
        $course = Course::factory()->create();
        $this->versionService->create('course', $course->id, null, ['status' => 'published']);
        
        // Crear diplomas que usan este curso
        $diploma1 = Diploma::factory()->create();
        $diploma2 = Diploma::factory()->create();
        $diploma3 = Diploma::factory()->create();
        
        // Crear versiones para los diplomas
        $this->versionService->create('diploma', $diploma1->id, null, ['status' => 'published']);
        $this->versionService->create('diploma', $diploma2->id, null, ['status' => 'published']);
        $this->versionService->create('diploma', $diploma3->id, null, ['status' => 'archived']);
        
        // Asociar curso con diplomas
        $diploma1->courses()->attach($course->id);
        $diploma2->courses()->attach($course->id);
        $diploma3->courses()->attach($course->id);
        
        // Obtener referencias
        $references = $this->courseService->getReferences($course->id);
        
        $this->assertInstanceOf(CourseReferencesDto::class, $references);
        $this->assertEquals($course->id, $references->getEntityId());
        $this->assertEquals($course->title, $references->getEntityTitle());
        
        $data = $references->toArray();
        
        // Debería incluir los 3 diplomas (published y archived)
        $this->assertCount(3, $data['diplomas']);
        $this->assertEquals(3, $references->getTotalReference());
    }

    /** @test */
    public function it_handles_pagination_with_advanced_filters()
    {
        // Crear topic y área académica para filtros
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();
        
        // Crear cursos variados
        $courses = Course::factory()->count(20)->create();
        foreach ($courses->take(10) as $course) {
            $this->versionService->create('course', $course->id, null, ['status' => 'published']);
        }
        foreach ($courses->skip(10) as $course) {
            $this->versionService->create('course', $course->id, null, ['status' => 'archived']);
        }
        
        // Asociar algunos cursos con el área académica
        $courses->take(5)->each(function($course) use ($area) {
            $course->academicAreas()->attach($area->id);
        });
        
        // Probar paginación básica
        $result = $this->courseService->paginated(5);
        $this->assertEquals(5, $result->perPage());
        $this->assertEquals(20, $result->total());
        
        // Probar filtro por estado
        $publishedResult = $this->courseService->paginated(15, null, 'title', 'asc', ['status' => 'published']);
        $this->assertEquals(10, $publishedResult->total());
        
        // Probar filtro por área académica
        $areaResult = $this->courseService->paginated(15, null, 'title', 'asc', [
            'status' => 'published',
            'academic_areas' => [$area->id]
        ]);
        $this->assertEquals(5, $areaResult->total());
    }

    /** @test */
    public function it_validates_and_sanitizes_pagination_parameters()
    {
        Course::factory()->count(10)->create();
        
        // Probar parámetros fuera de rango
        $result1 = $this->courseService->paginated(2); // Muy pequeño
        $this->assertGreaterThanOrEqual(5, $result1->perPage());
        
        $result2 = $this->courseService->paginated(500); // Muy grande
        $this->assertLessThanOrEqual(100, $result2->perPage());
        
        // Probar sort_by inválido
        $result3 = $this->courseService->paginated(15, null, 'malicious_field');
        $this->assertNotNull($result3); // Debería usar campo por defecto
        
        // Probar sort_direction inválido
        $result4 = $this->courseService->paginated(15, null, 'title', 'invalid_direction');
        $this->assertNotNull($result4); // Debería usar dirección por defecto
    }

    /** @test */
    public function it_performs_text_search_across_fields()
    {
        // Crear cursos con contenido específico
        $course1 = Course::factory()->create([
            'title' => 'Desarrollo React Avanzado',
            'description' => 'Curso de React con hooks y context'
        ]);
        $course2 = Course::factory()->create([
            'title' => 'Backend con Node.js',
            'description' => 'API REST con Express y MongoDB'
        ]);
        $course3 = Course::factory()->create([
            'title' => 'Full Stack JavaScript',
            'description' => 'React + Node.js completo'
        ]);
        
        foreach ([$course1, $course2, $course3] as $course) {
            $this->versionService->create('course', $course->id, null, ['status' => 'published']);
        }
        
        // Buscar por "React"
        $reactResult = $this->courseService->paginated(15, 'React');
        $this->assertEquals(2, $reactResult->total()); // course1 y course3
        
        // Buscar por "Node.js"
        $nodeResult = $this->courseService->paginated(15, 'Node.js');
        $this->assertEquals(2, $nodeResult->total()); // course2 y course3
        
        // Buscar por término que no existe
        $noResult = $this->courseService->paginated(15, 'Angular');
        $this->assertEquals(0, $noResult->total());
    }

    /** @test */
    public function it_handles_date_filters_correctly()
    {
        // Crear cursos con fechas específicas
        $course1 = Course::factory()->create([
            'creation_date' => '2024-01-15',
            'start_date' => '2024-02-01'
        ]);
        $course2 = Course::factory()->create([
            'creation_date' => '2024-06-10',
            'start_date' => '2024-07-01'
        ]);
        
        foreach ([$course1, $course2] as $course) {
            $this->versionService->create('course', $course->id, null, ['status' => 'published']);
        }
        
        // Filtrar por fecha de creación
        $result1 = $this->courseService->paginated(15, null, 'title', 'asc', [
            'creation_date_from' => '2024-01-01',
            'creation_date_to' => '2024-03-31'
        ]);
        $this->assertEquals(1, $result1->total());
        
        // Filtrar por fecha de inicio
        $result2 = $this->courseService->paginated(15, null, 'title', 'asc', [
            'start_date_from' => '2024-06-01',
            'start_date_to' => '2024-12-31'
        ]);
        $this->assertEquals(1, $result2->total());
    }

    /** @test */
    public function it_throws_exception_for_nonexistent_course()
    {
        $this->expectException(ModelNotFoundException::class);
        $this->courseService->getById(99999);
    }

    /** @test */
    public function it_deletes_course_and_cascades_properly()
    {
        // Crear curso con relaciones
        $course = Course::factory()->create();
        $modules = Module::factory()->count(3)->create();
        $course->modules()->sync($modules->pluck('id'));
        $this->versionService->create('course', $course->id, null, ['status' => 'published']);
        
        // Eliminar
        $deleted = $this->courseService->delete($course->id);
        
        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
        
        // Las relaciones pivot deberían eliminarse automáticamente
        $this->assertDatabaseMissing('course_module', ['course_id' => $course->id]);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }
}