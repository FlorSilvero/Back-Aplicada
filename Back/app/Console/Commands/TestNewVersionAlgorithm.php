<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ModuleService;

class TestNewVersionAlgorithm extends Command
{
    protected $signature = 'test:new-version-algorithm';
    protected $description = 'Test the new version numbering algorithm';

    public function handle()
    {
        $this->info('Testing new differentiated version algorithm...');
        
        try {
            $moduleService = app(ModuleService::class);
            
            // === CASO 1: Padre con 2 niveles (major.minor) ===
            $this->info('=== CASO 1: Padre con 2 niveles (major.minor) ===');
            
            $rootData = [
                'title' => 'Test Root - Case 1',
                'description' => 'Root module with 2-level version',
                'contenido' => 'Root content',
                'introduction' => 'Root intro',
                'creation_date' => '2025-10-04',
                'version' => 'v1.0',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $rootModule = $moduleService->createRoot($rootData);
            $this->info("Root module created with ID: {$rootModule->id}");
            
            $rootVersion = $rootModule->versions()->first();
            $this->info("Root version: {$rootVersion->version_number}");
            
            // Hijo 1 del root (debería ser 1.1)
            $child1Data = [
                'title' => 'Child 1 of Root',
                'description' => 'First child of 2-level parent',
                'contenido' => 'Child 1 content',
                'introduction' => 'Child 1 intro',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $child1 = $moduleService->createChild($child1Data, $rootModule->id);
            $child1Version = $child1->versions()->first();
            $this->info("Child 1 version: {$child1Version->version_number}");
            $this->info($child1Version->version_number === '1.1' ? '✅ CORRECT: Expected 1.1' : '❌ ERROR: Expected 1.1');
            
            // Hijo 2 del root (debería ser 1.2)
            $child2Data = [
                'title' => 'Child 2 of Root',
                'description' => 'Second child of 2-level parent',
                'contenido' => 'Child 2 content',
                'introduction' => 'Child 2 intro',
                'creation_date' => '2025-10-04',
                'version' => 'v1.2',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $child2 = $moduleService->createChild($child2Data, $rootModule->id);
            $child2Version = $child2->versions()->first();
            $this->info("Child 2 version: {$child2Version->version_number}");
            $this->info($child2Version->version_number === '1.2' ? '✅ CORRECT: Expected 1.2' : '❌ ERROR: Expected 1.2');
            
            // === CASO 2: Padre con 3+ niveles ===
            $this->info("\n=== CASO 2: Padre con 3+ niveles ===");
            
            // Nieto del child1 (hijo de 1.1, debería ser 1.1.1)
            $grandchild1Data = [
                'title' => 'Grandchild 1 of Child1',
                'description' => 'First grandchild of 3-level parent',
                'contenido' => 'Grandchild 1 content',
                'introduction' => 'Grandchild 1 intro',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.1',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $grandchild1 = $moduleService->createChild($grandchild1Data, $child1->id);
            $grandchild1Version = $grandchild1->versions()->first();
            $this->info("Grandchild 1 version: {$grandchild1Version->version_number}");
            $this->info($grandchild1Version->version_number === '1.1.1' ? '✅ CORRECT: Expected 1.1.1' : '❌ ERROR: Expected 1.1.1');
            
            // Segundo nieto del child1 (hijo de 1.1, debería ser 1.1.2)
            $grandchild2Data = [
                'title' => 'Grandchild 2 of Child1',
                'description' => 'Second grandchild of 3-level parent',
                'contenido' => 'Grandchild 2 content',
                'introduction' => 'Grandchild 2 intro',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.2',
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $grandchild2 = $moduleService->createChild($grandchild2Data, $child1->id);
            $grandchild2Version = $grandchild2->versions()->first();
            $this->info("Grandchild 2 version: {$grandchild2Version->version_number}");
            $this->info($grandchild2Version->version_number === '1.1.2' ? '✅ CORRECT: Expected 1.1.2' : '❌ ERROR: Expected 1.1.2');
            
            $this->info("\n🎉 Test completed! Algorithm should handle both 2-level and 3+ level parents correctly.");
            
        } catch (\Exception $e) {
            $this->error('ERROR: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}