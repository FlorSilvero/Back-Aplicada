<?php

namespace Tests\Unit\Utils;

use Tests\TestCase;
use App\Utils\FileUtils;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUtilsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function it_stores_file_successfully()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        
        $path = FileUtils::storeFile($file);
        
        $this->assertNotNull($path);
        $this->assertStringContainsString('uploads/', $path);
        Storage::disk('public')->assertExists($path);
    }

    /** @test */
    public function it_returns_null_when_no_file_provided()
    {
        $path = FileUtils::storeFile(null);
        
        $this->assertNull($path);
    }

    /** @test */
    public function it_returns_string_when_string_provided()
    {
        // Simula cuando se pasa una string (como en tests o datos de migración)
        $stringPath = 'existing/path/to/file.jpg';
        
        $path = FileUtils::storeFile($stringPath);
        
        $this->assertEquals($stringPath, $path);
    }

    /** @test */
    public function it_deletes_file_successfully()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $path = $file->store('uploads', 'public');
        
        $this->assertTrue(Storage::disk('public')->exists($path));
        
        FileUtils::deleteFile($path);
        
        $this->assertFalse(Storage::disk('public')->exists($path));
    }

    /** @test */
    public function it_does_not_fail_when_deleting_null_path()
    {
        // No debe fallar si el path es null
        FileUtils::deleteFile(null);
        
        $this->assertTrue(true); // Si llega aquí, no hubo excepción
    }

    /** @test */
    public function it_does_not_fail_when_deleting_nonexistent_file()
    {
        FileUtils::deleteFile('uploads/nonexistent.jpg');
        
        $this->assertTrue(true); // Si llega aquí, no hubo excepción
    }

    /** @test */
    public function it_checks_if_file_exists()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $path = $file->store('uploads', 'public');
        
        $this->assertTrue(FileUtils::fileExists($path));
        $this->assertFalse(FileUtils::fileExists('uploads/nonexistent.jpg'));
        $this->assertFalse(FileUtils::fileExists(null));
    }
}
