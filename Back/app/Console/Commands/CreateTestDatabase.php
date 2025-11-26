<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateTestDatabase extends Command
{
    protected $signature = 'db:create-test';
    protected $description = 'Create test database for PostgreSQL';

    public function handle()
    {
        try {
            // Configuración temporal para conectar sin especificar base de datos
            $config = config('database.connections.pgsql');
            $config['database'] = 'postgres'; // Conectar a la BD por defecto
            
            config(['database.connections.temp_pgsql' => $config]);
            
            // Crear la base de datos de testing
            DB::connection('temp_pgsql')->statement('CREATE DATABASE "dbGestionCursosUAP_test"');
            
            $this->info('✅ Base de datos de testing creada: dbGestionCursosUAP_test');
            
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'already exists')) {
                $this->info('ℹ️  La base de datos de testing ya existe');
            } else {
                $this->error('❌ Error creando base de datos: ' . $e->getMessage());
            }
        }
    }
}