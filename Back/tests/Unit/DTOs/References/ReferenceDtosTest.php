<?php

namespace Tests\Unit\DTOs\References;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Author, Topic, AcademicArea, Diploma, Course, Module};
use App\DTOs\References\{AuthorReferencesDto, TopicReferencesDto, AcademicAreaReferencesDto};

class ReferenceDtosTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * Verifica que AuthorReferencesDto funciona correctamente
     */
    public function test_author_references_dto_works_correctly()
    {
        // Crear autor con relaciones
        $author = Author::factory()->create(['name' => 'Juan', 'last_name' => 'Pérez']);
        $diploma = Diploma::factory()->create(['title' => 'Test Diploma']);
        $course = Course::factory()->create(['title' => 'Test Course']);
        $module = Module::factory()->create(['title' => 'Test Module']);

        // Asociar relaciones
        $author->diplomas()->attach($diploma->id);
        $author->courses()->attach($course->id);
        $author->modules()->attach($module->id);

        // Crear DTO
        $dto = AuthorReferencesDto::fromModel($author);

        // Verificaciones
        $this->assertInstanceOf(AuthorReferencesDto::class, $dto);
        $this->assertEquals($author->id, $dto->getEntityId());
        $this->assertEquals('Juan Pérez', $dto->getEntityTitle());
        $this->assertEquals(3, $dto->getTotalReference()); // 1 diploma + 1 curso + 1 módulo

        $array = $dto->toArray();
        $this->assertArrayHasKey('diplomas', $array);
        $this->assertArrayHasKey('courses', $array);
        $this->assertArrayHasKey('modules', $array);
        $this->assertEquals(3, $array['total_references']);
    }

    /**
     * @test
     * Verifica que TopicReferencesDto funciona correctamente
     */
    public function test_topic_references_dto_works_correctly()
    {
        // Crear tema con relaciones
        $topic = Topic::factory()->create(['name' => 'Programación']);
        $diploma = Diploma::factory()->create(['title' => 'Test Diploma', 'topic_id' => $topic->id]);
        $course = Course::factory()->create(['title' => 'Test Course', 'topic_id' => $topic->id]);
        $module = Module::factory()->create(['title' => 'Test Module']);

        // Asociar módulo (relación M:M)
        $topic->modules()->attach($module->id);

        // Crear DTO
        $dto = TopicReferencesDto::fromModel($topic);

        // Verificaciones
        $this->assertInstanceOf(TopicReferencesDto::class, $dto);
        $this->assertEquals($topic->id, $dto->getEntityId());
        $this->assertEquals('Programación', $dto->getEntityTitle());
        $this->assertEquals(3, $dto->getTotalReference()); // 1 diploma + 1 curso + 1 módulo

        $array = $dto->toArray();
        $this->assertArrayHasKey('summary', $array);
        $this->assertEquals(1, $array['summary']['diplomas_count']);
        $this->assertEquals(1, $array['summary']['courses_count']);
        $this->assertEquals(1, $array['summary']['modules_count']);
    }

    /**
     * @test
     * Verifica que AcademicAreaReferencesDto funciona correctamente
     */
    public function test_academic_area_references_dto_works_correctly()
    {
        // Crear área académica con relaciones
        $area = AcademicArea::factory()->create(['name' => 'Ingeniería']);
        $diploma = Diploma::factory()->create(['title' => 'Test Diploma']);
        $course = Course::factory()->create(['title' => 'Test Course']);
        $module = Module::factory()->create(['title' => 'Test Module']);

        // Asociar relaciones (todas son M:M)
        $area->diplomas()->attach($diploma->id);
        $area->courses()->attach($course->id);
        $area->modules()->attach($module->id);

        // Crear DTO
        $dto = AcademicAreaReferencesDto::fromModel($area);

        // Verificaciones
        $this->assertInstanceOf(AcademicAreaReferencesDto::class, $dto);
        $this->assertEquals($area->id, $dto->getEntityId());
        $this->assertEquals('Ingeniería', $dto->getEntityTitle());
        $this->assertEquals(3, $dto->getTotalReference());

        // Verificar estructura del array
        $array = $dto->toArray();
        $this->assertIsArray($array['diplomas']);
        $this->assertIsArray($array['courses']);
        $this->assertIsArray($array['modules']);
        $this->assertEquals(3, $array['total_references']);
    }

    /**
     * @test
     * Verifica manejo de entidades sin referencias
     */
    public function test_dtos_handle_empty_references()
    {
        $author = Author::factory()->create(['name' => 'Sin', 'last_name' => 'Referencias']);
        $topic = Topic::factory()->create(['name' => 'Sin Referencias']);
        $area = AcademicArea::factory()->create(['name' => 'Sin Referencias']);

        $authorDto = AuthorReferencesDto::fromModel($author);
        $topicDto = TopicReferencesDto::fromModel($topic);
        $areaDto = AcademicAreaReferencesDto::fromModel($area);

        // Todos deben tener 0 referencias
        $this->assertEquals(0, $authorDto->getTotalReference());
        $this->assertEquals(0, $topicDto->getTotalReference());
        $this->assertEquals(0, $areaDto->getTotalReference());

        // Arrays deben estar vacíos pero existir
        $authorArray = $authorDto->toArray();
        $this->assertEmpty($authorArray['diplomas']);
        $this->assertEmpty($authorArray['courses']);
        $this->assertEmpty($authorArray['modules']);
        $this->assertEquals(0, $authorArray['total_references']);
    }
}