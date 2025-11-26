<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User, AcademicArea};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class AcademicAreaApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuario admin para las pruebas
        $this->user = User::factory()->create([
            'email' => 'admin@test.com',
            'role' => 'admin'
        ]);
        
        // Generar token JWT
        $this->token = JWTAuth::fromUser($this->user);
    }

    /** @test */
    public function test_can_get_academic_areas_list()
    {
        // Arrange
        AcademicArea::factory(3)->create();

        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/academic-areas');

        // Assert
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        '*' => ['id', 'name']
                    ]
                ]);
    }

    /** @test */
    public function test_cannot_access_without_token()
    {
        // Act
        $response = $this->withHeaders([
            'Accept' => 'application/json',
        ])->get('/api/academic-areas');

        // Assert
        $response->assertStatus(401);
    }

    /** @test */
    public function test_can_create_academic_area()
    {
        // Arrange
        $data = ['name' => 'Nueva Área Académica'];

        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/academic-areas', $data);

        // Assert
        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => ['id', 'name']
                ]);

        $this->assertDatabaseHas('academic_areas', ['name' => 'Nueva Área Académica']);
    }

    /** @test */
    public function test_can_show_specific_academic_area()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Test Area']);

        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/academic-areas/' . $area->id);

        // Assert
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'id' => $area->id,
                        'name' => 'Test Area'
                    ]
                ]);
    }

    /** @test */
    public function test_can_update_academic_area()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Original Name']);
        $data = ['name' => 'Updated Name'];

        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->put('/api/academic-areas/' . $area->id, $data);

        // Assert
        $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'data' => [
                        'name' => 'Updated Name'
                    ]
                ]);

        $this->assertDatabaseHas('academic_areas', [
            'id' => $area->id,
            'name' => 'Updated Name'
        ]);
    }

    /** @test */
    public function test_can_delete_academic_area()
    {
        // Arrange
        $area = AcademicArea::factory()->create();

        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->delete('/api/academic-areas/' . $area->id);

        // Assert
        $response->assertStatus(200);
        $this->assertDatabaseMissing('academic_areas', ['id' => $area->id]);
    }

    /** @test */
    public function test_can_get_academic_area_references()
    {
        // Arrange
        $area = AcademicArea::factory()->create(['name' => 'Test Area']);

        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/academic-areas/' . $area->id . '/references');

        // Assert
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'id',
                        'title',
                        'diplomas',
                        'courses',
                        'modules',
                        'total_references',
                        'summary'
                    ]
                ]);
    }

    /** @test */
    public function test_validation_errors_on_create()
    {
        // Act - Send empty data
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->post('/api/academic-areas', []);

        // Assert
        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name']);
    }

    /** @test */
    public function test_returns_404_for_nonexistent_area()
    {
        // Act
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->token,
            'Accept' => 'application/json',
        ])->get('/api/academic-areas/999');

        // Assert
        $response->assertStatus(404);
    }
}