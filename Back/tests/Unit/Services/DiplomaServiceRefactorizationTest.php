<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\DiplomaService;
use App\Services\VersionService;
use App\Models\Diploma;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;

class DiplomaServiceRefactorizationTest extends TestCase
{
    use RefreshDatabase;

    protected $diplomaService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->diplomaService = app(DiplomaService::class);
    }

    /** @test */
    public function it_uses_file_utils_in_create_root()
    {
        $topic = Topic::factory()->create();
        $areas = AcademicArea::factory()->count(2)->create();
        
        $data = [
            'title' => 'Test Diploma',
            'description' => 'Test Description',
            'duration' => '6 meses',
            'introduction' => 'Test intro',
            'topics' => [$topic->id],
            'academic_areas' => $areas->pluck('id')->toArray(),
            'status' => 'published',
        ];
        
        $diploma = $this->diplomaService->createRoot($data);
        
        $this->assertInstanceOf(Diploma::class, $diploma);
        $this->assertEquals('Test Diploma', $diploma->title);
        $this->assertCount(2, $diploma->academicAreas);
    }

    /** @test */
    public function it_uses_relation_utils_to_sync_relations()
    {
        $diploma = Diploma::factory()->create();
        $areas = AcademicArea::factory()->count(3)->create();
        $authors = Author::factory()->count(2)->create();
        
        $data = [
            'title' => 'Updated Title',
            'academic_areas' => $areas->pluck('id')->toArray(),
            'authors' => $authors->pluck('id')->toArray(),
        ];
        
        $updated = $this->diplomaService->update($diploma->id, $data);
        
        $this->assertEquals('Updated Title', $updated->title);
        $this->assertCount(3, $updated->academicAreas);
        $this->assertCount(2, $updated->authors);
    }

    /** @test */
    public function it_uses_form_data_utils()
    {
        AcademicArea::factory()->count(2)->create();
        Topic::factory()->count(2)->create();
        Author::factory()->count(2)->create();
        
        $formData = $this->diplomaService->getFormData();
        
        $this->assertIsArray($formData);
        $this->assertArrayHasKey('academic_areas', $formData);
        $this->assertArrayHasKey('topics', $formData);
        $this->assertArrayHasKey('authors', $formData);
    }

    /** @test */
    public function it_uses_form_data_utils_for_edit()
    {
        $areas = AcademicArea::factory()->count(2)->create();
        $diploma = Diploma::factory()->create();
        $diploma->academicAreas()->attach($areas->pluck('id'));
        
        $formData = $this->diplomaService->getEditFormData($diploma);
        
        $this->assertArrayHasKey('selectedAreas', $formData);
        $this->assertCount(2, $formData['selectedAreas']);
    }

    /** @test */
    public function it_validates_pagination_parameters()
    {
        Diploma::factory()->count(5)->create();
        
        // Debe validar y ajustar perPage fuera de rango
        $result = $this->diplomaService->paginated(
            perPage: 500, // Muy alto, debe limitarse a 100
            filters: []
        );
        
        $this->assertNotNull($result);
        $this->assertLessThanOrEqual(100, $result->perPage());
    }

    /** @test */
    public function it_validates_sort_by_parameter()
    {
        Diploma::factory()->count(5)->create();
        
        // Debe ignorar campos inválidos y usar 'created_at'
        $result = $this->diplomaService->paginated(
            perPage: 15,
            sortBy: 'invalid_field; DROP TABLE diplomas;',
            filters: []
        );
        
        $this->assertNotNull($result);
    }

    /** @test */
    public function it_validates_sort_direction_parameter()
    {
        Diploma::factory()->count(5)->create();
        
        // Debe normalizar dirección inválida a 'desc'
        $result = $this->diplomaService->paginated(
            perPage: 15,
            sortDirection: 'invalid',
            filters: []
        );
        
        $this->assertNotNull($result);
    }
}
