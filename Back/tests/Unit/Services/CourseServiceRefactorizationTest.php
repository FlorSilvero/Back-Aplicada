<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\CourseService;
use App\Models\Course;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Topic;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CourseServiceRefactorizationTest extends TestCase
{
    use RefreshDatabase;

    protected $courseService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->courseService = app(CourseService::class);
    }

    /** @test */
    public function it_creates_root_course_using_refactored_code()
    {
        $topic = Topic::factory()->create();
        $areas = AcademicArea::factory()->count(2)->create();
        
        $data = [
            'title' => 'Test Course',
            'description' => 'Test Description',
            'duration' => '40 horas',
            'topic_id' => $topic->id,
            'academic_areas' => $areas->pluck('id')->toArray(),
            'status' => 'published',
        ];
        
        $course = $this->courseService->createRoot($data);
        
        $this->assertInstanceOf(Course::class, $course);
        $this->assertEquals('Test Course', $course->title);
        $this->assertCount(2, $course->academicAreas);
    }

    /** @test */
    public function it_updates_course_using_relation_utils()
    {
        $course = Course::factory()->create();
        $areas = AcademicArea::factory()->count(3)->create();
        
        $data = [
            'title' => 'Updated Course',
            'academic_areas' => $areas->pluck('id')->toArray(),
        ];
        
        $updated = $this->courseService->update($course->id, $data);
        
        $this->assertEquals('Updated Course', $updated->title);
        $this->assertCount(3, $updated->academicAreas);
    }

    /** @test */
    public function it_uses_validation_trait_for_pagination()
    {
        Course::factory()->count(10)->create();
        
        $result = $this->courseService->paginated(
            perPage: 1000, // Debe limitarse a 100
            filters: []
        );
        
        $this->assertNotNull($result);
        $this->assertLessThanOrEqual(100, $result->perPage());
    }

    /** @test */
    public function it_protects_against_sql_injection_in_sort_by()
    {
        Course::factory()->count(5)->create();
        
        $result = $this->courseService->paginated(
            perPage: 15,
            sortBy: "id; DROP TABLE courses; --",
            filters: []
        );
        
        // Si llega aquí sin error, la validación funcionó
        $this->assertNotNull($result);
    }
}
