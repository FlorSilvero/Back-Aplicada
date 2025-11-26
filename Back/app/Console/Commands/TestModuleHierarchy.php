<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ModuleService;

class TestModuleHierarchy extends Command
{
    protected $signature = 'test:module-hierarchy';
    protected $description = 'Test module hierarchy with correct parent_module_id';

    public function handle()
    {
        $this->info('Testing module hierarchy creation...');
        
        try {
            $moduleService = app(ModuleService::class);
            
            // Simulate the exact request data from Postman
            $childData = [
                'title' => 'Hijo de 9 - Test Final',
                'description' => 'Hijo del módulo 9',
                'contenido' => 'Este módulo cubre los fundamentos de la programación: variables, estructuras de control, funciones y programación orientada a objetos.',
                'introduction' => 'Aprende los conceptos básicos de programación de manera práctica',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.3.1',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            // The parent_module_id from the Postman request
            $parentModuleId = 9;
            
            $this->info("Creating child module of parent ID: $parentModuleId");
            $this->info("Expected parent version: 1.1.3");
            $this->info("Expected child version: 1.1.3.1");
            
            // Create the child module
            $childModule = $moduleService->createChild($childData, $parentModuleId);
            
            $this->info("SUCCESS: Child module created with ID: {$childModule->id}");
            
            // Verify the version created
            $version = $childModule->versions()->first();
            if ($version) {
                $this->info("✅ Version created: {$version->version_number}");
                $this->info("✅ Parent version ID: {$version->parent_version_id}");
                $this->info("✅ Status: {$version->status}");
                
                // Verify parent version
                if ($version->parent_version_id) {
                    $parentVersion = \App\Models\Version::find($version->parent_version_id);
                    if ($parentVersion) {
                        $this->info("✅ Parent version number: {$parentVersion->version_number}");
                        $this->info("✅ Parent module ID: {$parentVersion->entity_id}");
                    }
                }
                
                if ($version->version_number === '1.1.3.1') {
                    $this->info("🎉 SUCCESS: Version number is correct!");
                } else {
                    $this->error("❌ ERROR: Expected version 1.1.3.1, got {$version->version_number}");
                }
            } else {
                $this->error("❌ ERROR: No version found for created module!");
            }
            
        } catch (\Exception $e) {
            $this->error('ERROR: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}