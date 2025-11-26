<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Module;
use App\Models\Version;
use App\Services\VersionService;
use Illuminate\Support\Facades\DB;

class CreateTestVersions extends Command
{
    protected $signature = 'create:test-versions';
    protected $description = 'Create test versions to verify versioning system';

    public function handle()
    {
        $this->info('=== CREANDO VERSIONES DE PRUEBA ===');
        
        $versionService = app(VersionService::class);
        
        try {
            // Crear una nueva versión del módulo 1
            $this->info('Creando nueva versión del módulo 1...');
            
            // Primero obtenemos la versión actual del módulo 1
            $currentVersion = Version::where('entity_type', 'module')
                ->where('entity_id', 1)
                ->where('status', 'published')
                ->first();
                
            if (!$currentVersion) {
                $this->error('No se encontró versión actual del módulo 1');
                return 1;
            }
            
            // Crear nueva versión derivada
            $newVersion = $versionService->createNewVersion(
                'module',
                1, // entity_id del módulo base
                $currentVersion->id, // parent_version_id
                [
                    'version_number' => '1.1',
                    'status' => 'draft'
                ]
            );
            
            $this->info("Nueva versión creada: ID {$newVersion->id}, Version {$newVersion->version_number}");
            
            // Crear otra versión derivada del módulo 2
            $this->info('Creando nueva versión del módulo 2...');
            
            $currentVersion2 = Version::where('entity_type', 'module')
                ->where('entity_id', 2)
                ->where('status', 'published')
                ->first();
                
            $newVersion2 = $versionService->createNewVersion(
                'module',
                2,
                $currentVersion2->id,
                [
                    'version_number' => '1.1',
                    'status' => 'published'
                ]
            );
            
            $this->info("Segunda versión creada: ID {$newVersion2->id}, Version {$newVersion2->version_number}");
            
            // Mostrar resumen
            $this->info("\n=== RESUMEN ===");
            $totalVersions = Version::where('entity_type', 'module')->count();
            $this->info("Total de versiones ahora: {$totalVersions}");
            
            // Mostrar árbol de versiones del módulo 1
            $this->info("\n=== ÁRBOL DE VERSIONES MÓDULO 1 ===");
            $versions = Version::where('entity_type', 'module')
                ->where('entity_id', 1)
                ->orderBy('created_at')
                ->get();
                
            foreach ($versions as $version) {
                $parent = $version->parent_version_id ? "Parent: {$version->parent_version_id}" : "Root";
                $this->info("Version {$version->version_number} (ID: {$version->id}) - {$parent} - Status: {$version->status}");
            }
            
        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}