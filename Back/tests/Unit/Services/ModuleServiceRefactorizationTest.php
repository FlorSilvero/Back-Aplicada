<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\ModuleService;
use App\Models\Module;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ModuleServiceRefactorizationTest extends TestCase
{
    use RefreshDatabase;

    protected $moduleService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->moduleService = app(ModuleService::class);
    }

    /** @test */
    public function it_creates_root_module_with_refactored_code()
    {
        $topics = Topic::factory()->count(2)->create();
        $areas = AcademicArea::factory()->count(2)->create();
        
        $data = [
            'title' => 'Test Module',
            'description' => 'Test Description',
            'topics' => $topics->pluck('id')->toArray(),
            'academic_areas' => $areas->pluck('id')->toArray(),
            'status' => 'published',
        ];
        
        $module = $this->moduleService->createRoot($data);
        
        $this->assertInstanceOf(Module::class, $module);
        $this->assertEquals('Test Module', $module->title);
        $this->assertCount(2, $module->topics);
        $this->assertCount(2, $module->academicAreas);
    }

    /** @test */
    public function it_updates_module_using_relation_utils()
    {
        $module = Module::factory()->create();
        $authors = Author::factory()->count(3)->create();
        
        $data = [
            'title' => 'Updated Module',
            'authors' => $authors->pluck('id')->toArray(),
        ];
        
        $updated = $this->moduleService->update($module->id, $data);
        
        $this->assertEquals('Updated Module', $updated->title);
        $this->assertCount(3, $updated->authors);
    }

    /** @test */
    public function it_uses_form_data_utils()
    {
        AcademicArea::factory()->count(2)->create();
        Topic::factory()->count(2)->create();
        
        $formData = $this->moduleService->getFormData();
        
        $this->assertArrayHasKey('academic_areas', $formData);
        $this->assertArrayHasKey('topics', $formData);
    }

    /** @test */
    public function it_validates_pagination_parameters()
    {
        Module::factory()->count(10)->create();
        
        $result = $this->moduleService->paginated(
            perPage: 2,
            filters: []
        );
        
        $this->assertNotNull($result);
        $this->assertGreaterThanOrEqual(5, $result->perPage()); // Mínimo 5
    }
}
