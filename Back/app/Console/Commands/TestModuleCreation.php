<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ModuleService;

class TestModuleCreation extends Command
{
    protected $signature = 'test:module-creation';
    protected $description = 'Test module creation functionality';

    public function handle()
    {
        $this->info('Testing corrected version algorithm...');
        
        try {
            $moduleService = app(ModuleService::class);
            
            // Test creating multiple children of module ID=2
            $this->info('Creating first child of module ID=2 (which has version 1.1)...');
            
            $childData1 = [
                'title' => 'Test Child 1 - Corrected Version',
                'description' => 'First child with correct version algorithm',
                'contenido' => 'Test content 1',
                'introduction' => 'Test intro 1',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.1',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $childModule1 = $moduleService->createChild($childData1, 2);
            $this->info("SUCCESS: First child module created with ID: {$childModule1->id}");
            
            $version1 = $childModule1->versions()->first();
            if ($version1) {
                $this->info("First child version: {$version1->version_number}");
            }
            
            // Test creating second child
            $this->info('Creating second child of module ID=2...');
            
            $childData2 = [
                'title' => 'Test Child 2 - Corrected Version',
                'description' => 'Second child with correct version algorithm',
                'contenido' => 'Test content 2',
                'introduction' => 'Test intro 2',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.2',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $childModule2 = $moduleService->createChild($childData2, 2);
            $this->info("SUCCESS: Second child module created with ID: {$childModule2->id}");
            
            $version2 = $childModule2->versions()->first();
            if ($version2) {
                $this->info("Second child version: {$version2->version_number}");
                $this->info("Expected progression: 1.1.1 -> 1.1.2");
            }
            
        } catch (\Exception $e) {
            $this->error('ERROR: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}