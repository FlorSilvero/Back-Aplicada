<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Traits\ChecksUrlStatusTrait;

class CheckMaterialUrlsCommand extends Command {
    use ChecksUrlStatusTrait;

    protected $signature = 'materials:check-urls {--all : Verifica todas las URLs sin importar la fecha de revisión}';
    protected $description = 'Verifica el estado de las URLs almacenadas en la base de datos de materiales.';

    public function handle() {
        $onlyOld = !$this->option('all');
        
        $this->info('Iniciando verificación de URLs de materiales...');
        
        if ($onlyOld) {
            $this->info('Modo: Solo URLs no verificadas o con más de 1 mes sin verificar');
        } else {
            $this->info('Modo: Verificando todas las URLs');
        }
        
        $this->newLine();
        
        // Almacenar resultados para mostrar al final
        $urlResults = [];
        
        // Callback para mostrar progreso en tiempo real
        $callback = function($id, $url, $status, $prevStatus, $changed, $httpStatus) use (&$urlResults) {
            $urlResults[] = [
                'ID' => $id,
                'URL' => $url,
                'Estado' => $status ? '✓ Activa' : '✗ Inactiva',
                'Estado Previo' => $prevStatus ? '✓ Activa' : '✗ Inactiva',
                'Cambió' => $changed ? 'Sí' : 'No',
                'HTTP' => $httpStatus ?? 'N/A'
            ];
        };
        
        $result = $this->checkMaterialUrls($onlyOld, 50, $callback);
        
        $this->newLine();
        $this->info("Verificación completada.");
        $this->newLine();
        
        // Mostrar tabla con todos los resultados
        if (!empty($urlResults)) {
            $this->info('Resultados de la verificación:');
            $this->table(
                ['ID', 'URL', 'Estado', 'Estado Previo', 'Cambió', 'HTTP'],
                $urlResults
            );
        } else {
            $this->warn('No se encontraron URLs para verificar.');
        }
        
        $this->newLine();
        $this->info("Resumen:");
        $this->line("  • Total de materiales verificados: {$result['total_checked']}");
        $this->line("  • Materiales con estado actualizado: {$result['checked_changed']}");
        $this->line("  • Fecha de verificación: {$result['checked_at']}");
        
        // Mostrar estadísticas adicionales
        $activeCount = count(array_filter($urlResults, fn($r) => str_contains($r['Estado'], '✓')));
        $inactiveCount = count(array_filter($urlResults, fn($r) => str_contains($r['Estado'], '✗')));
        
        $this->newLine();
        $this->info("Estadísticas:");
        $this->line("  • URLs activas: {$activeCount}");
        $this->line("  • URLs inactivas: {$inactiveCount}");
        
        return Command::SUCCESS;
    }
}


/* 
    Cómo funciona:
     - Permite ejecutar manualmente: php artisan materials:check-urls
     - Si querés revisar todas las URLs, ignorando la fecha de última revisión: php artisan materials:check-urls --all 
     
*/
