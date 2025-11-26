<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Elimina tablas que no se están utilizando en el sistema.
     */
    public function up(): void
    {
        // Eliminar tablas no utilizadas
        Schema::dropIfExists('parent_courses');
        Schema::dropIfExists('temas');
        Schema::dropIfExists('module_material');
        Schema::dropIfExists('module_author');
        Schema::dropIfExists('course_versions');
    }

    /**
     * Reverse the migrations.
     * Recrear las tablas eliminadas (solo para rollback, no se recomienda usar)
     */
    public function down(): void
    {
        // Nota: Estas tablas no se recrean porque no se están usando
        // Si necesitas hacer rollback, deberías restaurar desde un backup
    }
};
