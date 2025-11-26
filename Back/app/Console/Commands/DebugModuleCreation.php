<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ModuleService;
use App\Models\Version;

class DebugModuleCreation extends Command
{
    protected $signature = 'debug:module-creation';
    protected $description = 'Debug module creation with detailed logging';

    public function handle()
    {
        $this->info('Creating child module with debug info...');
        
        try {
            // Check parent module version first
            $parentId = 9;
            $this->info("Checking parent module ID: $parentId");
            
            $parentVersion = Version::where('entity_type', 'module')
                ->where('entity_id', $parentId)
                ->where('status', 'published')
                ->orderBy('created_at', 'desc')
                ->first();
                
            if ($parentVersion) {
                $this->info("Found parent version: {$parentVersion->version_number} (Version ID: {$parentVersion->id})");
            } else {
                $this->error("Parent version not found!");
                return 1;
            }
            
            $moduleService = app(ModuleService::class);
            
            $childData = [
                'title' => 'Debug Child Module',
                'description' => 'Debug test with detailed logging',
                'contenido' => 'Debug content',
                'introduction' => 'Debug intro',
                'creation_date' => '2025-10-04',
                'version' => 'v1.1.3.1', // Expected version
                'academic_areas' => [],
                'authors' => [],
                'materials' => [],
                'topics' => []
            ];
            
            $this->info('Creating child module...');
            $childModule = $moduleService->createChild($childData, $parentId);
            
            $this->info("Child module created with ID: {$childModule->id}");
            
            // Check the version created
            $createdVersion = Version::where('entity_type', 'module')
                ->where('entity_id', $childModule->id)
                ->first();
                
            if ($createdVersion) {
                $this->info("Created version details:");
                $this->info("  - Version number: {$createdVersion->version_number}");
                $this->info("  - Parent version ID: {$createdVersion->parent_version_id}");
                $this->info("  - Status: {$createdVersion->status}");
            } else {
                $this->error("No version found for created module!");
            }
            
        } catch (\Exception $e) {
            $this->error('ERROR: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}