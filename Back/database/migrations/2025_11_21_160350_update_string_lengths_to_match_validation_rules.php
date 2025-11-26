<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Actualiza los límites de caracteres en las columnas para que coincidan con las validaciones de los FormRequests
     */
    public function up(): void
    {
        // ============================================
        // DIPLOMAS
        // ============================================
        Schema::table('diplomas', function (Blueprint $table) {
            // title: 255 → 150
            //DB::statement('ALTER TABLE diplomas ALTER COLUMN title TYPE VARCHAR(150)');
            
            // description: 255 → 1000 (cambiar a VARCHAR(1000))
            DB::statement('ALTER TABLE diplomas ALTER COLUMN description TYPE VARCHAR(1000)');
            
            // introduction: text → VARCHAR(1000) para consistencia
            DB::statement('ALTER TABLE diplomas ALTER COLUMN introduction TYPE VARCHAR(1000)');
            
            // notes: 255 → 1000
            DB::statement('ALTER TABLE diplomas ALTER COLUMN notes TYPE VARCHAR(1000)');
            
            // enrollment_requirements: 255 → 1000
            DB::statement('ALTER TABLE diplomas ALTER COLUMN enrollment_requirements TYPE VARCHAR(1000)');
            
            // certification_requirements: 255 → 1000
            DB::statement('ALTER TABLE diplomas ALTER COLUMN certification_requirements TYPE VARCHAR(1000)');
            
            // duration: 255 → 20
            DB::statement('ALTER TABLE diplomas ALTER COLUMN duration TYPE VARCHAR(20)');
            
            // contenido ya es longText, no necesita cambio
        });

        // ============================================
        // COURSES
        // ============================================
        Schema::table('courses', function (Blueprint $table) {
            // title: 255 → 150
            //DB::statement('ALTER TABLE courses ALTER COLUMN title TYPE VARCHAR(150)');
            
            // description: 255 → 1000
            DB::statement('ALTER TABLE courses ALTER COLUMN description TYPE VARCHAR(1000)');
            
            // introduction: text → VARCHAR(1000) para consistencia
            DB::statement('ALTER TABLE courses ALTER COLUMN introduction TYPE VARCHAR(1000)');
            
            // notes: 255 → 1000
            DB::statement('ALTER TABLE courses ALTER COLUMN notes TYPE VARCHAR(1000)');
            
            // enrollment_requirements: 255 → 1000
            DB::statement('ALTER TABLE courses ALTER COLUMN enrollment_requirements TYPE VARCHAR(1000)');
            
            // certification_requirements: 255 → 1000
            DB::statement('ALTER TABLE courses ALTER COLUMN certification_requirements TYPE VARCHAR(1000)');
            
            // duration: 255 → 20
            DB::statement('ALTER TABLE courses ALTER COLUMN duration TYPE VARCHAR(20)');
            
            // contenido ya es longText, no necesita cambio
        });

        // ============================================
        // MODULES
        // ============================================
        Schema::table('modules', function (Blueprint $table) {
            // title: 255 → 150
            //DB::statement('ALTER TABLE modules ALTER COLUMN title TYPE VARCHAR(150)');
            
            // description: 255 → 1000
            DB::statement('ALTER TABLE modules ALTER COLUMN description TYPE VARCHAR(1000)');
            
            // introduction: text → VARCHAR(1000) para consistencia
            DB::statement('ALTER TABLE modules ALTER COLUMN introduction TYPE VARCHAR(1000)');
            
            // contenido: text → VARCHAR(1000) para consistencia
            DB::statement('ALTER TABLE modules ALTER COLUMN contenido TYPE VARCHAR(1000)');
            
            // notes: 255 → 1000
            DB::statement('ALTER TABLE modules ALTER COLUMN notes TYPE VARCHAR(1000)');
        });

        // ============================================
        // MATERIALS
        // ============================================
        Schema::table('materials', function (Blueprint $table) {
            // title: 255 → 150 (StoreMaterialRequest tiene max:150)
            //DB::statement('ALTER TABLE materials ALTER COLUMN title TYPE VARCHAR(150)');
            
            // description: 255 → TEXT (sin límite específico en validación, pero puede ser largo)
            DB::statement('ALTER TABLE materials ALTER COLUMN description TYPE TEXT');
            
            // format: 255 → 100
            DB::statement('ALTER TABLE materials ALTER COLUMN format TYPE VARCHAR(100)');
            
            // url: 255 → 500
            DB::statement('ALTER TABLE materials ALTER COLUMN url TYPE VARCHAR(500)');
        });

        // ============================================
        // AUTHORS
        // ============================================
        Schema::table('authors', function (Blueprint $table) {
            // name: 255 → 60
            DB::statement('ALTER TABLE authors ALTER COLUMN name TYPE VARCHAR(60)');
            
            // last_name: 255 → 60
            DB::statement('ALTER TABLE authors ALTER COLUMN last_name TYPE VARCHAR(60)');
            
            // dni: ya es 20, no necesita cambio
            
            // email: 255 → 100
            DB::statement('ALTER TABLE authors ALTER COLUMN email TYPE VARCHAR(100)');
            
            // specialty: 255 → 100
            DB::statement('ALTER TABLE authors ALTER COLUMN specialty TYPE VARCHAR(100)');
        });

        // ============================================
        // TOPICS
        // ============================================
        Schema::table('topics', function (Blueprint $table) {
            // name: 255 → 100
            DB::statement('ALTER TABLE topics ALTER COLUMN name TYPE VARCHAR(100)');
        });

        // ============================================
        // ACADEMIC_AREAS
        // ============================================
        Schema::table('academic_areas', function (Blueprint $table) {
            // name: 255 → 100
            DB::statement('ALTER TABLE academic_areas ALTER COLUMN name TYPE VARCHAR(100)');
        });
    }

    /**
     * Reverse the migrations.
     * Revierte los cambios a los valores originales (255 para la mayoría)
     */
    public function down(): void
    {
        // ============================================
        // DIPLOMAS - Revertir
        // ============================================
        Schema::table('diplomas', function (Blueprint $table) {
            //DB::statement('ALTER TABLE diplomas ALTER COLUMN title TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE diplomas ALTER COLUMN description TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE diplomas ALTER COLUMN introduction TYPE TEXT');
            DB::statement('ALTER TABLE diplomas ALTER COLUMN notes TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE diplomas ALTER COLUMN enrollment_requirements TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE diplomas ALTER COLUMN certification_requirements TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE diplomas ALTER COLUMN duration TYPE VARCHAR(255)');
        });

        // ============================================
        // COURSES - Revertir
        // ============================================
        Schema::table('courses', function (Blueprint $table) {
            //DB::statement('ALTER TABLE courses ALTER COLUMN title TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE courses ALTER COLUMN description TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE courses ALTER COLUMN introduction TYPE TEXT');
            DB::statement('ALTER TABLE courses ALTER COLUMN notes TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE courses ALTER COLUMN enrollment_requirements TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE courses ALTER COLUMN certification_requirements TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE courses ALTER COLUMN duration TYPE VARCHAR(255)');
        });

        // ============================================
        // MODULES - Revertir
        // ============================================
        Schema::table('modules', function (Blueprint $table) {
            //DB::statement('ALTER TABLE modules ALTER COLUMN title TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE modules ALTER COLUMN description TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE modules ALTER COLUMN introduction TYPE TEXT');
            DB::statement('ALTER TABLE modules ALTER COLUMN contenido TYPE TEXT');
            DB::statement('ALTER TABLE modules ALTER COLUMN notes TYPE VARCHAR(255)');
        });

        // ============================================
        // MATERIALS - Revertir
        // ============================================
        Schema::table('materials', function (Blueprint $table) {
            DB::statement('ALTER TABLE materials ALTER COLUMN title TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE materials ALTER COLUMN description TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE materials ALTER COLUMN format TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE materials ALTER COLUMN url TYPE VARCHAR(255)');
        });

        // ============================================
        // AUTHORS - Revertir
        // ============================================
        Schema::table('authors', function (Blueprint $table) {
            DB::statement('ALTER TABLE authors ALTER COLUMN name TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE authors ALTER COLUMN last_name TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE authors ALTER COLUMN email TYPE VARCHAR(255)');
            DB::statement('ALTER TABLE authors ALTER COLUMN specialty TYPE VARCHAR(255)');
        });

        // ============================================
        // TOPICS - Revertir
        // ============================================
        Schema::table('topics', function (Blueprint $table) {
            DB::statement('ALTER TABLE topics ALTER COLUMN name TYPE VARCHAR(255)');
        });

        // ============================================
        // ACADEMIC_AREAS - Revertir
        // ============================================
        Schema::table('academic_areas', function (Blueprint $table) {
            DB::statement('ALTER TABLE academic_areas ALTER COLUMN name TYPE VARCHAR(255)');
        });
    }
};
