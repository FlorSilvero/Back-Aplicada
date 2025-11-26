<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Agrega índice en parent_version_id para optimizar queries recursivos
     * que recorren el árbol de versiones siguiendo la jerarquía de padres.
     */
    public function up(): void
    {
        Schema::table('versions', function (Blueprint $table) {
            // Índice para parent_version_id - optimiza las consultas recursivas CTE
            $table->index('parent_version_id', 'idx_versions_parent_version_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('versions', function (Blueprint $table) {
            $table->dropIndex('idx_versions_parent_version_id');
        });
    }
};
