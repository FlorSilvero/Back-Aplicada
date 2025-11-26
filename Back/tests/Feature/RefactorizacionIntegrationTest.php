<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Diploma;
use App\Models\Course;
use App\Models\Module;
use App\Models\Topic;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Services\DiplomaService;
use App\Services\CourseService;
use App\Services\ModuleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RefactorizacionIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected $diplomaService;
    protected $courseService;
    protected $moduleService;

    protected function setUp(): void
    {
        parent::setUp();
        
        Storage::fake('public');
        
        $this->diplomaService = app(DiplomaService::class);
        $this->courseService = app(CourseService::class);
        $this->moduleService = app(ModuleService::class);
    }

    /** @test */
    public function it_creates_diploma_root_using_data_preparation_and_version_utils()
    {
        // Arrange: Crear datos necesarios
        $topic = Topic::factory()->create(['name' => 'Test Topic']);
        $area = AcademicArea::factory()->create(['name' => 'Test Area']);
        $author = Author::factory()->create(['name' => 'Test', 'last_name' => 'Author']);

        $data = [
            'title' => 'Diploma Test',
            'description' => 'Test Description',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Test enrollment requirements',
            'certification_requirements' => 'Test certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [$author->id],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];

        // Act: Crear diploma usando el servicio refactorizado
        $diploma = $this->diplomaService->createRoot($data);

        // Assert: Verificar que se creó correctamente
        $this->assertInstanceOf(Diploma::class, $diploma);
        $this->assertEquals('Diploma Test', $diploma->title);
        $this->assertEquals($topic->id, $diploma->topic_id);
        
        // Verificar que la relación se sincronizó
        $this->assertTrue($diploma->academicAreas->contains($area));
        $this->assertTrue($diploma->authors->contains($author));
        
        // Verificar que se creó la versión usando VersionUtils
        $this->assertNotNull($diploma->versions);
        $this->assertCount(1, $diploma->versions);
        $this->assertEquals('1.0', $diploma->versions->first()->version_number);
        $this->assertEquals('published', $diploma->versions->first()->status);
    }

    /** @test */
    public function it_creates_diploma_child_using_version_utils_create_child()
    {
        // Arrange: Crear diploma padre primero
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        $parentData = [
            'title' => 'Diploma Padre',
            'description' => 'Parent Description',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Parent enrollment requirements',
            'certification_requirements' => 'Parent certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];

        $parent = $this->diplomaService->createRoot($parentData);

        // Datos para diploma hijo
        $childData = [
            'title' => 'Diploma Hijo',
            'description' => 'Child Description',
            'duration' => '8 meses',
            'enrollment_requirements' => 'Child enrollment requirements',
            'certification_requirements' => 'Child certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];

        // Act: Crear diploma hijo
        $child = $this->diplomaService->createChild($childData, $parent->id);

        // Assert: Verificar versión hijo
        $this->assertInstanceOf(Diploma::class, $child);
        $this->assertEquals('Diploma Hijo', $child->title);
        
        // Verificar que la versión se creó correctamente
        $this->assertCount(1, $child->versions);
        $childVersion = $child->versions->first();
        $this->assertEquals('1.1', $childVersion->version_number);
        $this->assertEquals('published', $childVersion->status);
        
        // Verificar que tiene parent_version_id
        $this->assertNotNull($childVersion->parent_version_id);
    }

    /** @test */
    public function it_updates_diploma_status_using_version_utils()
    {
        // Arrange: Crear diploma
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        $data = [
            'title' => 'Diploma to Update',
            'description' => 'Will change status',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Update enrollment requirements',
            'certification_requirements' => 'Update certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];

        $diploma = $this->diplomaService->createRoot($data);
        
        // Verificar estado inicial
        $this->assertEquals('published', $diploma->versions->first()->status);

        // Act: Actualizar el estado a archived
        $updateData = [
            'title' => 'Diploma to Update',
            'description' => 'Will change status',
            'duration' => '6 meses',
            'status' => 'archived',
        ];

        $updated = $this->diplomaService->update($diploma->id, $updateData);

        // Assert: Verificar que el estado cambió
        $this->assertInstanceOf(Diploma::class, $updated);
        
        // Refrescar para obtener última versión
        $updated->refresh();
        $latestVersion = $updated->versions()->orderBy('created_at', 'desc')->first();
        
        $this->assertEquals('archived', $latestVersion->status);
    }

    /** @test */
    public function it_gets_version_history_using_version_utils()
    {
        // Arrange: Crear cadena de versiones
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        // Diploma raíz (v1.0)
        $rootData = [
            'title' => 'Diploma Root',
            'description' => 'Root version',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Root enrollment requirements',
            'certification_requirements' => 'Root certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];
        $root = $this->diplomaService->createRoot($rootData);

        // Diploma hijo 1 (v1.1)
        $child1Data = [
            'title' => 'Diploma Child 1',
            'description' => 'First child',
            'duration' => '7 meses',
            'enrollment_requirements' => 'Child1 enrollment requirements',
            'certification_requirements' => 'Child1 certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];
        $child1 = $this->diplomaService->createChild($child1Data, $root->id);

        // Diploma hijo 2 (v1.2)
        $child2Data = [
            'title' => 'Diploma Child 2',
            'description' => 'Second child',
            'duration' => '8 meses',
            'enrollment_requirements' => 'Child2 enrollment requirements',
            'certification_requirements' => 'Child2 certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];
        $child2 = $this->diplomaService->createChild($child2Data, $child1->id);

        // Act: Obtener historial desde child2
        $history = $this->diplomaService->getVersionHistory($child2->id);

        // Assert: Verificar que obtiene toda la cadena (child2 -> child1 -> root)
        $this->assertCount(3, $history);
        
        // Verificar orden (del más reciente al más antiguo)
        $this->assertEquals($child2->id, $history[0]->id);
        $this->assertEquals($child1->id, $history[1]->id);
        $this->assertEquals($root->id, $history[2]->id);
        
        // Verificar títulos
        $this->assertEquals('Diploma Child 2', $history[0]->title);
        $this->assertEquals('Diploma Child 1', $history[1]->title);
        $this->assertEquals('Diploma Root', $history[2]->title);
    }

    /** @test */
    public function it_queries_diplomas_by_status_using_query_builder_utils()
    {
        // Arrange: Crear diplomas con diferentes estados
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        // Diploma publicado
        $publishedData = [
            'title' => 'Published Diploma',
            'description' => 'This is published',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Published enrollment requirements',
            'certification_requirements' => 'Published certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];
        $published = $this->diplomaService->createRoot($publishedData);

        // Diploma archivado
        $archivedData = [
            'title' => 'Archived Diploma',
            'description' => 'This is archived',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Archived enrollment requirements',
            'certification_requirements' => 'Archived certification requirements',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'archived',
        ];
        $archived = $this->diplomaService->createRoot($archivedData);

        // Act & Assert: Consultar solo publicados
        $publishedDiplomas = $this->diplomaService->all();
        $this->assertTrue($publishedDiplomas->contains('id', $published->id));
        $this->assertFalse($publishedDiplomas->contains('id', $archived->id));

        // Act & Assert: Consultar solo archivados
        $archivedDiplomas = $this->diplomaService->allArchived();
        $this->assertTrue($archivedDiplomas->contains('id', $archived->id));
        $this->assertFalse($archivedDiplomas->contains('id', $published->id));
    }

    /** @test */
    public function it_creates_course_using_refactored_code()
    {
        // Arrange
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();
        $author = Author::factory()->create();

        $data = [
            'title' => 'Course Test',
            'description' => 'Test Description',
            'duration' => '3 meses',
            'enrollment_requirements' => 'Course enrollment requirements',
            'certification_requirements' => 'Course certification requirements',
            'topic_id' => $topic->id,
            'academic_areas' => [$area->id],
            'authors' => [$author->id],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];

        // Act
        $course = $this->courseService->createRoot($data);

        // Assert
        $this->assertInstanceOf(Course::class, $course);
        $this->assertEquals('Course Test', $course->title);
        $this->assertEquals($topic->id, $course->topic_id);
        
        // Verificar versión creada con VersionUtils
        $this->assertCount(1, $course->versions);
        $this->assertEquals('1.0', $course->versions->first()->version_number);
        $this->assertEquals('published', $course->versions->first()->status);
    }

    /** @test */
    public function it_creates_module_using_refactored_code()
    {
        // Arrange
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        $data = [
            'title' => 'Module Test',
            'description' => 'Test Description',
            'certification_requirements' => 'Module certification requirements',
            'academic_areas' => [$area->id],
            'authors' => [],
            'materials' => [],
            'topics' => [$topic->id], // Module usa M:M con topics
            'status' => 'published',
        ];

        // Act
        $module = $this->moduleService->createRoot($data);

        // Assert
        $this->assertInstanceOf(Module::class, $module);
        $this->assertEquals('Module Test', $module->title);
        
        // Verificar relación M:M con topics
        $this->assertTrue($module->topics->contains($topic));
        
        // Verificar versión creada con VersionUtils
        $this->assertCount(1, $module->versions);
        $this->assertEquals('1.0', $module->versions->first()->version_number);
        $this->assertEquals('published', $module->versions->first()->status);
    }

    /** @test */
    public function it_paginates_diplomas_with_status_filter()
    {
        // Arrange: Crear múltiples diplomas
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        // Crear 3 diplomas publicados
        for ($i = 1; $i <= 3; $i++) {
            $this->diplomaService->createRoot([
                'title' => "Published Diploma $i",
                'description' => 'Published',
                'duration' => '6 meses',
                'enrollment_requirements' => "Enrollment $i",
                'certification_requirements' => "Certification $i",
                'topics' => [$topic->id],
                'academic_areas' => [$area->id],
                'authors' => [],
                'courses' => [],
                'modules' => [],
                'materials' => [],
                'status' => 'published',
            ]);
        }

        // Crear 2 diplomas archivados
        for ($i = 1; $i <= 2; $i++) {
            $this->diplomaService->createRoot([
                'title' => "Archived Diploma $i",
                'description' => 'Archived',
                'duration' => '6 meses',
                'enrollment_requirements' => "Archived Enrollment $i",
                'certification_requirements' => "Archived Certification $i",
                'topics' => [$topic->id],
                'academic_areas' => [$area->id],
                'authors' => [],
                'courses' => [],
                'modules' => [],
                'materials' => [],
                'status' => 'archived',
            ]);
        }

        // Act: Paginar diplomas publicados
        $result = $this->diplomaService->paginated(
            10,  // perPage
            null, // search
            'created_at', // sortBy
            'desc', // sortDirection
            ['status' => 'published'] // filters
        );

        // Assert
        $this->assertEquals(3, $result->total());
        $this->assertEquals(10, $result->perPage());
        
        // Verificar que todos son published
        foreach ($result->items() as $diploma) {
            $latestVersion = $diploma->versions->first();
            $this->assertEquals('published', $latestVersion->status);
        }
    }

    /** @test */
    public function it_validates_status_in_version_utils()
    {
        // Arrange
        $topic = Topic::factory()->create();
        $area = AcademicArea::factory()->create();

        $data = [
            'title' => 'Test Diploma',
            'description' => 'Test',
            'duration' => '6 meses',
            'enrollment_requirements' => 'Test enrollment',
            'certification_requirements' => 'Test certification',
            'topics' => [$topic->id],
            'academic_areas' => [$area->id],
            'authors' => [],
            'courses' => [],
            'modules' => [],
            'materials' => [],
            'status' => 'published',
        ];

        $diploma = $this->diplomaService->createRoot($data);

        // Act & Assert: Intentar actualizar con status inválido
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Estado inválido para versión');

        $this->diplomaService->update($diploma->id, [
            'title' => 'Test Diploma',
            'description' => 'Test',
            'duration' => '6 meses',
            'status' => 'invalid_status', // Estado inválido
        ]);
    }
}
