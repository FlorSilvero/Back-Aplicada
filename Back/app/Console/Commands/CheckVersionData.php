<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Module;
use App\Models\Version;

class CheckVersionData extends Command
{
    protected $signature = 'check:version-data';
    protected $description = 'Check version data for debugging';

    public function handle()
    {
        $this->info('=== VERIFICACIÓN DE DATOS DE VERSIONADO ===');
        
        // Contar datos
        $moduleCount = Module::count();
        $versionCount = Version::where('entity_type', 'module')->count();
        
        $this->info("Módulos: {$moduleCount}");
        $this->info("Versiones de módulos: {$versionCount}");
        
        // Mostrar primeras 5 versiones
        $this->info("\n=== PRIMERAS 5 VERSIONES ===");
        $versions = Version::where('entity_type', 'module')
            ->take(5)
            ->get(['id', 'entity_id', 'parent_version_id', 'base_version_id', 'version_number', 'status']);
            
        foreach ($versions as $version) {
            $this->info("ID: {$version->id}, EntityID: {$version->entity_id}, Parent: {$version->parent_version_id}, Base: {$version->base_version_id}, Version: {$version->version_number}, Status: {$version->status}");
        }
        
        // Verificar relaciones polimórficas
        $this->info("\n=== VERIFICAR RELACIONES POLIMÓRFICAS ===");
        $firstVersion = Version::where('entity_type', 'module')->first();
        if ($firstVersion) {
            try {
                $module = $firstVersion->versionable;
                $this->info("Relación polimórfica funciona: " . ($module ? "SÍ" : "NO"));
                if ($module) {
                    $this->info("Módulo relacionado: {$module->title}");
                }
            } catch (\Exception $e) {
                $this->error("Error en relación polimórfica: " . $e->getMessage());
            }
        }
        
        return 0;
    }
}