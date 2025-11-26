<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * FASE 2: Actualización de campos en módulos
     * - Agregar campo 'introduction' (TEXT): Para intro breve del módulo
     * - Agregar campo 'contenido' (TEXT): Para contenido detallado del módulo  
     * - Remover campo 'enrollment_requirements': No necesario en módulos según requirements
     * - Mantener 'certification_requirements': Útil para módulos
     */
    public function up(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            //Agregar campos nuevos
            $table->text('introduction')->nullable()->after('creation_date')
                  ->comment('Introducción breve del módulo para mostrar en listados');
            
            $table->text('contenido')->nullable()->after('description')
                  ->comment('Contenido detallado del módulo, incluye temario y material de estudio');
            
            // Remover enrollment_requirements (no necesario en módulos)
            $table->dropColumn('enrollment_requirements');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('modules', function (Blueprint $table) {
            // Revertir cambios
            $table->dropColumn(['introduction', 'contenido']);
            
            // Restaurar enrollment_requirements
            $table->text('enrollment_requirements')->nullable()->after('description');
        });
    }
};