<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReindexSearchCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'search:reindex {--table=* : Specific tables to reindex (courses, diplomas, modules, materials)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reindex search_document tsvector for all or specific tables';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tables = $this->option('table');
        $allTables = ['courses', 'diplomas', 'modules', 'materials'];

        // Si no se especifica tabla, procesar todas
        $tablesToProcess = empty($tables) ? $allTables : array_intersect($tables, $allTables);

        if (empty($tablesToProcess)) {
            $this->error('No valid tables specified. Valid tables: ' . implode(', ', $allTables));
            return 1;
        }

        $this->info('Starting search reindexing...');
        
        $startTime = microtime(true);
        $totalRecords = 0;

        foreach ($tablesToProcess as $table) {
            $this->line("Processing table: {$table}");
            
            try {
                $count = $this->reindexTable($table);
                $totalRecords += $count;
                $this->info("✓ {$table}: {$count} records updated");
                
            } catch (\Exception $e) {
                $this->error("✗ Failed to reindex {$table}: " . $e->getMessage());
            }
        }

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);

        $this->info("\nReindexing completed!");
        $this->table(['Metric', 'Value'], [
            ['Tables processed', count($tablesToProcess)],
            ['Total records', number_format($totalRecords)],
            ['Duration', "{$duration}s"],
            ['Records/sec', $duration > 0 ? number_format($totalRecords / $duration, 1) : 'N/A']
        ]);

        return 0;
    }

    /**
     * Reindexar una tabla específica
     */
    private function reindexTable(string $table): int
    {
        // Obtener conteo antes de la operación
        $count = DB::table($table)->count();
        
        if ($count === 0) {
            return 0;
        }

        // Definir campos por tabla
        $fieldsByTable = [
            'courses' => [
                'title' => 'A',
                'description' => 'B', 
                'contenido' => 'C',
                'introduction' => 'C',
                'notes' => 'C'
            ],
            'diplomas' => [
                'title' => 'A',
                'description' => 'B',
                'contenido' => 'C', 
                'introduction' => 'C',
                'notes' => 'C'
            ],
            'modules' => [
                'title' => 'A',
                'description' => 'B',
                'contenido' => 'C',
                'introduction' => 'C', 
                'notes' => 'C'
            ],
            'materials' => [
                'title' => 'A',
                'description' => 'B'
            ]
        ];

        $fields = $fieldsByTable[$table] ?? [];
        
        if (empty($fields)) {
            throw new \Exception("No field configuration found for table: {$table}");
        }

        // Construir la expresión tsvector
        $tsvectorParts = [];
        foreach ($fields as $field => $weight) {
            $tsvectorParts[] = "setweight(to_tsvector('simple', unaccent(coalesce({$field}, ''))), '{$weight}')";
        }
        
        $tsvectorExpression = implode(' || ', $tsvectorParts);

        // Ejecutar la actualización
        DB::statement("
            UPDATE {$table} 
            SET search_document = {$tsvectorExpression}
            WHERE search_document IS NULL OR search_document = ''::tsvector
        ");

        // Verificar que todos los registros tienen search_document
        $nullCount = DB::table($table)->whereNull('search_document')->count();
        if ($nullCount > 0) {
            // Si aún hay registros null, actualizar todos
            DB::statement("
                UPDATE {$table} 
                SET search_document = {$tsvectorExpression}
            ");
        }

        return $count;
    }
}