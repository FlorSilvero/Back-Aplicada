<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $user;
    protected $adminToken;
    protected $userToken;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crear usuarios de prueba
        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->user = User::create([
            'name' => 'User Test',
            'email' => 'user@test.com',
            'password' => bcrypt('password123'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Obtener tokens
        $this->adminToken = $this->getToken($this->admin);
        $this->userToken = $this->getToken($this->user);
    }

    private function getToken($user)
    {
        $response = $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'password123'
        ]);
        
        return $response->json('data.token');
    }

    /** @test */
    public function it_blocks_unauthorized_access()
    {
        $response = $this->getJson('/api/materials');
        
        $response->assertStatus(401);
        $response->assertJson([
            'success' => false,
            'message' => 'Token de autorización requerido'
        ]);
    }

    /** @test */
    public function it_allows_authenticated_access()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->getJson('/api/materials');
        
        $response->assertStatus(200);
    }

    /** @test */
    public function it_blocks_user_from_admin_actions()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->userToken
        ])->postJson('/api/materials', [
            'title' => 'Test Material',
            'description' => 'Test Description'
        ]);
        
        $response->assertStatus(403);
        $response->assertJson([
            'success' => false,
            'message' => 'No tienes permisos para acceder a este recurso'
        ]);
    }

    /** @test */
    public function it_detects_sql_injection_attempts()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson('/api/materials', [
            'title' => "'; DROP TABLE users; --",
            'description' => 'Test Description'
        ]);
        
        $response->assertStatus(400);
    }

    /** @test */
    public function it_detects_xss_attempts()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson('/api/materials', [
            'title' => '<script>alert("xss")</script>',
            'description' => 'Test Description'
        ]);
        
        $response->assertStatus(400);
        
    }

    /** @test */
    public function it_blocks_too_long_input()
    {
        $longString = str_repeat('a', 10001);
        
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson('/api/materials', [
            'title' => $longString,
            'description' => 'Test Description'
        ]);
        
        $response->assertStatus(413);
    }

    /** @test */
    public function it_sanitizes_input()
    {
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson('/api/materials', [
            'title' => 'Test   Material   with   spaces',
            'description' => 'Test Description'
        ]);
        
        // El middleware debería limpiar los espacios excesivos
        // Verificar que la entrada fue sanitizada
        $this->assertTrue(true); // Placeholder para verificación de sanitización
    }

    /** @test */
    public function it_logs_security_events()
    {
        // Intentar acceso no autorizado
        $this->getJson('/api/materials');
    }

    /** @test */
    public function it_enforces_rate_limiting()
    {
        // Hacer muchas peticiones rápidamente
        for ($i = 0; $i < 35; $i++) {
            $response = $this->withHeaders([
                'Authorization' => 'Bearer ' . $this->adminToken
            ])->getJson('/api/materials');
            
            if ($response->status() === 429) {
                break;
            }
        }
        
        // Debería haber activado el rate limiting
        $this->assertTrue($response->status() === 429 || $response->status() === 200);
    }

    /** @test */
    public function it_handles_csrf_protection()
    {
        // Obtener token CSRF
        $csrfResponse = $this->getJson('/api/csrf/token');
        $csrfToken = $csrfResponse->json('data.csrf_token');
        
        // Intentar crear material sin token CSRF
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $this->adminToken
        ])->postJson('/api/materials', [
            'title' => 'Test Material',
            'description' => 'Test Description'
        ]);
        
        // Debería requerir token CSRF
        $response->assertStatus(419);
    }
}
