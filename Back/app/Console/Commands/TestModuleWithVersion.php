<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Module;
use App\Http\Resources\ModuleResource;

class TestModuleWithVersion extends Command
{
    protected $signature = 'test:module-version {id=1}';
    protected $description = 'Test module with version number';

    public function handle()
    {
        $id = $this->argument('id');
        
        $this->info("=== PROBANDO MÓDULO CON VERSIÓN ID: {$id} ===");
        
        try {
            // Obtener módulo con versiones
            $module = Module::with(['authors', 'academicAreas', 'topics', 'materials', 'versions'])
                ->findOrFail($id);
                
            $this->info("Módulo encontrado: {$module->title}");
            $this->info("Versión del campo 'version': {$module->version}");
            
            // Mostrar versiones relacionadas
            $this->info("\n=== VERSIONES RELACIONADAS ===");
            foreach ($module->versions as $version) {
                $this->info("ID: {$version->id}, Version: {$version->version_number}, Status: {$version->status}");
            }
            
            // Probar el Resource
            $this->info("\n=== RESULTADO DEL RESOURCE ===");
            $resource = new ModuleResource($module);
            $array = $resource->toArray(request());
            
            $this->info("Version (campo): " . ($array['version'] ?? 'NULL'));
            $this->info("Version Number (desde tabla versions): " . ($array['version_number'] ?? 'NULL'));
            $this->info("Version Status: " . ($array['version_status'] ?? 'NULL'));
            
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
        }
        
        return 0;
    }
}