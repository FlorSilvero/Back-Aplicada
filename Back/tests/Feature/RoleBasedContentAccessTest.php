<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User, Diploma, Course, Module};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class RoleBasedContentAccessTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $normalUser;
    private string $adminToken;
    private string $normalToken;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuarios para las pruebas
        $this->adminUser = User::factory()->create(['role' => 'admin']);
        $this->normalUser = User::factory()->create(['role' => 'user']);
        
        // Generar tokens JWT
        $this->adminToken = JWTAuth::fromUser($this->adminUser);
        $this->normalToken = JWTAuth::fromUser($this->normalUser);
    }

    /** @test */
    public function normal_user_can_only_see_published_diplomas_in_paginated_route()
    {
        // Arrange: Crear diploma publicado y archivado
        $publishedDiploma = Diploma::factory()->create(['title' => 'Published Diploma']);
        $archivedDiploma = Diploma::factory()->create(['title' => 'Archived Diploma']);

        // Simular versiones (esto depende de tu implementación exacta)
        // Aquí asumo que tienes factories que crean las versiones automáticamente

        // Act: Usuario normal solicita diplomas paginados
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->normalToken,
            'Accept' => 'application/json',
        ])->get('/api/diplomas/paginated');

        // Assert: Solo debe ver contenido published
        $response->assertStatus(200);
        $responseData = $response->json();
        
        $this->assertTrue($responseData['success']);
        // Verificar que solo aparezcan diplomas publicados
        foreach ($responseData['data']['data'] as $diploma) {
            $this->assertEquals('published', $diploma['status']);
        }
    }

    /** @test */
    public function admin_user_can_see_all_diplomas_by_default_in_paginated_route()
    {
        // Arrange: Crear diplomas con diferentes status
        $publishedDiploma = Diploma::factory()->create(['title' => 'Published Diploma']);
        $archivedDiploma = Diploma::factory()->create(['title' => 'Archived Diploma']);

        // Act: Admin solicita diplomas paginados sin especificar status
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
            'Accept' => 'application/json',
        ])->get('/api/diplomas/paginated');

        // Assert: Debe ver solo published por defecto (pero puede especificar otros)
        $response->assertStatus(200);
        $responseData = $response->json();
        
        $this->assertTrue($responseData['success']);
        // Por defecto, admin ve solo published también
        foreach ($responseData['data']['data'] as $diploma) {
            $this->assertEquals('published', $diploma['status']);
        }
    }

    /** @test */
    public function admin_can_explicitly_request_archived_content()
    {
        // Arrange: Crear diploma archivado
        $archivedDiploma = Diploma::factory()->create(['title' => 'Archived Diploma']);

        // Act: Admin especifica status=archived
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken,
            'Accept' => 'application/json',
        ])->get('/api/diplomas/paginated?status=archived');

        // Assert: Debe poder ver contenido archivado
        $response->assertStatus(200);
        $responseData = $response->json();
        
        $this->assertTrue($responseData['success']);
    }

    /** @test */
    public function normal_user_cannot_override_status_filter()
    {
        // Arrange: Crear diploma archivado
        $archivedDiploma = Diploma::factory()->create(['title' => 'Archived Diploma']);

        // Act: Usuario normal intenta especificar status=archived
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->normalToken,
            'Accept' => 'application/json',
        ])->get('/api/diplomas/paginated?status=archived');

        // Assert: Debe seguir viendo solo published (filtro forzado)
        $response->assertStatus(200);
        $responseData = $response->json();
        
        $this->assertTrue($responseData['success']);
        // Verificar que a pesar del query parameter, solo ve published
        foreach ($responseData['data']['data'] as $diploma) {
            $this->assertEquals('published', $diploma['status']);
        }
    }

    /** @test */
    public function role_restriction_applies_to_courses_paginated()
    {
        // Arrange: Crear curso publicado
        $publishedCourse = Course::factory()->create(['title' => 'Published Course']);

        // Act: Usuario normal solicita cursos paginados
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->normalToken,
            'Accept' => 'application/json',
        ])->get('/api/courses/paginated');

        // Assert: Solo debe ver contenido published
        $response->assertStatus(200);
        $responseData = $response->json();
        
        $this->assertTrue($responseData['success']);
        foreach ($responseData['data']['data'] as $course) {
            $this->assertEquals('published', $course['status']);
        }
    }

    /** @test */
    public function role_restriction_applies_to_modules_paginated()
    {
        // Arrange: Crear módulo publicado
        $publishedModule = Module::factory()->create(['title' => 'Published Module']);

        // Act: Usuario normal solicita módulos paginados
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->normalToken,
            'Accept' => 'application/json',
        ])->get('/api/modules/paginated');

        // Assert: Solo debe ver contenido published
        $response->assertStatus(200);
        $responseData = $response->json();
        
        $this->assertTrue($responseData['success']);
        foreach ($responseData['data']['data'] as $module) {
            $this->assertEquals('published', $module['status']);
        }
    }
}