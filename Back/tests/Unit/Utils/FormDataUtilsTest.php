<?php

namespace Tests\Unit\Utils;

use Tests\TestCase;
use App\Utils\FormDataUtils;
use App\Models\AcademicArea;
use App\Models\Topic;
use App\Models\Author;
use App\Models\Course;
use App\Models\Module;
use App\Models\Material;
use App\Models\Diploma;
use Illuminate\Foundation\Testing\RefreshDatabase;

class FormDataUtilsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_returns_basic_form_data()
    {
        // Crear datos de prueba
        AcademicArea::factory()->count(2)->create();
        Topic::factory()->count(2)->create();
        Author::factory()->count(2)->create();
        Course::factory()->count(2)->create();
        Module::factory()->count(2)->create();
        Material::factory()->count(2)->create();
        
        $formData = FormDataUtils::getBasicFormData();
        
        $this->assertArrayHasKey('academic_areas', $formData);
        $this->assertArrayHasKey('topics', $formData);
        $this->assertArrayHasKey('authors', $formData);
        $this->assertArrayHasKey('courses', $formData);
        $this->assertArrayHasKey('modules', $formData);
        $this->assertArrayHasKey('materials', $formData);
        
        $this->assertCount(2, $formData['academic_areas']);
        $this->assertCount(2, $formData['topics']);
        $this->assertCount(2, $formData['authors']);
    }

    /** @test */
    public function it_returns_edit_form_data_with_selected_relations()
    {
        $areas = AcademicArea::factory()->count(3)->create();
        $authors = Author::factory()->count(2)->create();
        
        $diploma = Diploma::factory()->create();
        $diploma->academicAreas()->attach($areas->take(2)->pluck('id'));
        $diploma->authors()->attach($authors->pluck('id'));
        
        $relationMap = [
            'selectedAreas' => 'academicAreas',
            'selectedAuthors' => 'authors',
        ];
        
        $formData = FormDataUtils::getEditFormData($diploma, $relationMap);
        
        // Verifica que contiene los datos básicos
        $this->assertArrayHasKey('academic_areas', $formData);
        $this->assertArrayHasKey('authors', $formData);
        
        // Verifica que contiene las selecciones
        $this->assertArrayHasKey('selectedAreas', $formData);
        $this->assertArrayHasKey('selectedAuthors', $formData);
        
        // Verifica que las selecciones son arrays de IDs
        $this->assertIsArray($formData['selectedAreas']);
        $this->assertIsArray($formData['selectedAuthors']);
        $this->assertCount(2, $formData['selectedAreas']);
        $this->assertCount(2, $formData['selectedAuthors']);
    }

    /** @test */
    public function it_handles_empty_relations_in_edit_form()
    {
        $diploma = Diploma::factory()->create();
        
        $relationMap = [
            'selectedAreas' => 'academicAreas',
            'selectedAuthors' => 'authors',
        ];
        
        $formData = FormDataUtils::getEditFormData($diploma, $relationMap);
        
        $this->assertArrayHasKey('selectedAreas', $formData);
        $this->assertArrayHasKey('selectedAuthors', $formData);
        $this->assertIsArray($formData['selectedAreas']);
        $this->assertIsArray($formData['selectedAuthors']);
        $this->assertEmpty($formData['selectedAreas']);
        $this->assertEmpty($formData['selectedAuthors']);
    }
}
