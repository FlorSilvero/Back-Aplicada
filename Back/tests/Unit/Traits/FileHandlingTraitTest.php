<?php

namespace Tests\Unit\Traits;

use Tests\TestCase;
use App\Traits\FileHandlingTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileHandlingTraitTest extends TestCase
{
    use FileHandlingTrait;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    /** @test */
    public function it_stores_file_using_trait()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        
        $path = $this->storeFile($file);
        
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    /** @test */
    public function it_deletes_file_using_trait()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $path = $file->store('uploads', 'public');
        
        $this->deleteFile($path);
        
        $this->assertFalse(Storage::disk('public')->exists($path));
    }

    /** @test */
    public function it_checks_file_existence_using_trait()
    {
        $file = UploadedFile::fake()->image('test.jpg');
        $path = $file->store('uploads', 'public');
        
        $this->assertTrue($this->fileExists($path));
        $this->assertFalse($this->fileExists('nonexistent.jpg'));
    }
}
