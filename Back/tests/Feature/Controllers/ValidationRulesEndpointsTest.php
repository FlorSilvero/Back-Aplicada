<?php

namespace Tests\Feature\Controllers;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\{Author, Topic, AcademicArea};

class ValidationRulesEndpointsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @test
     * Verifica que el endpoint create de AuthorController retorna reglas de validación
     */
    public function test_author_create_endpoint_returns_validation_rules()
    {
        $response = $this->getJson('/api/authors/create');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message', 
                    'data' => [
                        'validation_rules' => [
                            'name',
                            'email',
                            'last_name',
                            'specialty'
                        ]
                    ]
                ]);

        $rules = $response->json('data.validation_rules');
        $this->assertStringContainsString('required', $rules['name']);
        $this->assertStringContainsString('unique:authors', $rules['email']);
    }

    /**
     * @test
     * Verifica que el endpoint edit de AuthorController retorna reglas de validación con ID
     */
    public function test_author_edit_endpoint_returns_validation_rules_with_id()
    {
        $author = Author::factory()->create();

        $response = $this->getJson("/api/authors/{$author->id}/edit");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'author',
                        'validation_rules' => [
                            'name',
                            'email'
                        ]
                    ]
                ]);

        $rules = $response->json('data.validation_rules');
        $this->assertStringContainsString("unique:authors,email,{$author->id}", $rules['email']);
    }

    /**
     * @test
     * Verifica que el endpoint create de TopicController retorna reglas de validación
     */
    public function test_topic_create_endpoint_returns_validation_rules()
    {
        $response = $this->getJson('/api/topics/create');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'validation_rules' => [
                            'name'
                        ]
                    ]
                ]);

        $rules = $response->json('data.validation_rules');
        $this->assertStringContainsString('unique:topics', $rules['name']);
    }

    /**
     * @test
     * Verifica que el endpoint edit de TopicController retorna reglas de validación con ID
     */
    public function test_topic_edit_endpoint_returns_validation_rules_with_id()
    {
        $topic = Topic::factory()->create();

        $response = $this->getJson("/api/topics/{$topic->id}/edit");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'topic',
                        'validation_rules' => [
                            'name'
                        ]
                    ]
                ]);

        $rules = $response->json('data.validation_rules');
        $this->assertStringContainsString("unique:topics,name,{$topic->id}", $rules['name']);
    }

    /**
     * @test
     * Verifica que el endpoint create de AcademicAreaController retorna reglas de validación
     */
    public function test_academic_area_create_endpoint_returns_validation_rules()
    {
        $response = $this->getJson('/api/academic-areas/create');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'validation_rules' => [
                            'name'
                        ]
                    ]
                ]);

        $rules = $response->json('data.validation_rules');
        $this->assertStringContainsString('unique:academic_areas', $rules['name']);
    }

    /**
     * @test
     * Verifica que el endpoint edit de AcademicAreaController retorna reglas de validación con ID
     */
    public function test_academic_area_edit_endpoint_returns_validation_rules_with_id()
    {
        $area = AcademicArea::factory()->create();

        $response = $this->getJson("/api/academic-areas/{$area->id}/edit");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'academic_area',
                        'validation_rules' => [
                            'name'
                        ]
                    ]
                ]);

        $rules = $response->json('data.validation_rules');
        $this->assertStringContainsString("unique:academic_areas,name,{$area->id}", $rules['name']);
    }
}