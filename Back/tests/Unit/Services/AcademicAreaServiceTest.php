<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\AcademicAreaService;
use App\Models\{AcademicArea, Diploma, Course, Module};
use App\DTOs\References\AcademicAreaReferencesDto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AcademicAreaServiceTest extends TestCase
{
    use RefreshDatabase;

    private AcademicAreaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(AcademicAreaService::class);
    }

    /** @test */
    public function test_can_get_all_academic_areas()
    {
        // Arrange
        AcademicArea::factory(3)->create();

        // Act
        $result = $this->service->all();

        // Assert
        $this->assertCount(3, $result);
        $this->assertArrayHasKey('id', $result->first()->toArray());
        $this->assertArrayHasKey('name', $result->first()->toArray());
    }

    /** @test */
    public function test_can_get_academic_area_by_id()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Test Area']);

        // Act
        $result = $this->service->getById($area->id);

        // Assert
        $this->assertInstanceOf(AcademicArea::class, $result);
        $this->assertEquals('Test Area', $result->name);
        $this->assertEquals($area->id, $result->id);
    }

    /** @test */
    public function test_throws_exception_when_academic_area_not_found()
    {
        // Assert
        $this->expectException(ModelNotFoundException::class);

        // Act
        $this->service->getById(999);
    }

    /** @test */
    public function test_can_create_academic_area()
    {
        // Arrange
        $data = ['name' => 'New Academic Area'];

        // Act
        $result = $this->service->create($data);

        // Assert
        $this->assertInstanceOf(AcademicArea::class, $result);
        $this->assertEquals('New Academic Area', $result->name);
        $this->assertDatabaseHas('academic_areas', ['name' => 'New Academic Area']);
    }

    /** @test */
    public function test_cannot_create_duplicate_academic_area()
    {
        // Arrange
        AcademicArea::factory()->create(['name' => 'Existing Area']);
        $data = ['name' => 'Existing Area'];

        // Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('El área académica ya existe.');

        // Act
        $this->service->create($data);
    }

    /** @test */
    public function test_trims_whitespace_when_creating()
    {
        // Arrange
        $data = ['name' => '  Trimmed Area  '];

        // Act
        $result = $this->service->create($data);

        // Assert
        $this->assertEquals('Trimmed Area', $result->name);
    }

    /** @test */
    public function test_can_update_academic_area()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Original Name']);
        $data = ['name' => 'Updated Name'];

        // Act
        $result = $this->service->update($area->id, $data);

        // Assert
        $this->assertInstanceOf(AcademicArea::class, $result);
        $this->assertEquals('Updated Name', $result->name);
        $this->assertDatabaseHas('academic_areas', ['id' => $area->id, 'name' => 'Updated Name']);
    }

    /** @test */
    public function test_cannot_update_to_duplicate_name()
    {
        // Arrange
        AcademicArea::factory()->create(['name' => 'Existing Area']);
        $area = AcademicArea::factory()->create(['name' => 'Different Area']);
        $data = ['name' => 'Existing Area'];

        // Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('El área académica ya existe.');

        // Act
        $this->service->update($area->id, $data);
    }

    /** @test */
    public function test_can_delete_academic_area_without_relations()
    {
        // Arrange
        $area = AcademicArea::factory()->create();

        // Act
        $result = $this->service->delete($area->id);

        // Assert
        $this->assertTrue($result);
        $this->assertDatabaseMissing('academic_areas', ['id' => $area->id]);
    }

    /** @test */
    public function test_cannot_delete_academic_area_with_relations()
    {
        // Arrange
        $area = AcademicArea::factory()->create();
        $diploma = Diploma::factory()->create();
        $area->diplomas()->attach($diploma->id);

        // Assert
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('No se puede eliminar el área académica porque está asociada a otros registros.');

        // Act
        $this->service->delete($area->id);
    }

    /** @test */
    public function test_can_get_references()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Test Area']);
        $diploma = Diploma::factory()->create();
        $course = Course::factory()->create();
        $module = Module::factory()->create();

        // Attach relations
        $area->diplomas()->attach($diploma->id);
        $area->courses()->attach($course->id);
        $area->modules()->attach($module->id);

        // Act
        $result = $this->service->getReferences($area->id);

        // Assert
        $this->assertInstanceOf(AcademicAreaReferencesDto::class, $result);
        $this->assertEquals($area->id, $result->getEntityId());
        $this->assertEquals('Test Area', $result->getEntityTitle());
        $this->assertEquals(3, $result->getTotalReference());
    }

    /** @test */
    public function test_get_references_with_empty_relations()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Empty Area']);

        // Act
        $result = $this->service->getReferences($area->id);

        // Assert
        $this->assertInstanceOf(AcademicAreaReferencesDto::class, $result);
        $this->assertEquals(0, $result->getTotalReference());
    }
}