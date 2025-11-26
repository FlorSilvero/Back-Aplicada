<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Limpiar la implementación anterior de search (trigram + title_search)
     * para usar solo la nueva implementación con tsvector
     */
    public function up(): void
    {
        // Eliminar triggers de la migración anterior
        DB::statement("DROP TRIGGER IF EXISTS trg_courses_title_search ON courses");
        DB::statement("DROP TRIGGER IF EXISTS trg_diplomas_title_search ON diplomas");
        DB::statement("DROP TRIGGER IF EXISTS trg_modules_title_search ON modules");
        DB::statement("DROP TRIGGER IF EXISTS trg_materials_title_search ON materials");

        // Eliminar función de la migración anterior
        DB::statement("DROP FUNCTION IF EXISTS update_title_search_column()");

        // Eliminar índices trigram de la migración anterior
        DB::statement("DROP INDEX IF EXISTS idx_courses_title_search_trgm");
        DB::statement("DROP INDEX IF EXISTS idx_diplomas_title_search_trgm");
        DB::statement("DROP INDEX IF EXISTS idx_modules_title_search_trgm");
        DB::statement("DROP INDEX IF EXISTS idx_materials_title_search_trgm");

        // Eliminar columnas title_search de la migración anterior
        DB::statement("ALTER TABLE courses DROP COLUMN IF EXISTS title_search");
        DB::statement("ALTER TABLE diplomas DROP COLUMN IF EXISTS title_search");
        DB::statement("ALTER TABLE modules DROP COLUMN IF EXISTS title_search");
        DB::statement("ALTER TABLE materials DROP COLUMN IF EXISTS title_search");
    }

    public function down(): void
    {
        // En caso de rollback, recrear la estructura anterior
        // (Opcional - puedes dejarlo vacío si no planeas hacer rollback)
        
        // Recrear columnas title_search
        DB::statement("ALTER TABLE courses ADD COLUMN IF NOT EXISTS title_search TEXT");
        DB::statement("ALTER TABLE diplomas ADD COLUMN IF NOT EXISTS title_search TEXT");
        DB::statement("ALTER TABLE modules ADD COLUMN IF NOT EXISTS title_search TEXT");
        DB::statement("ALTER TABLE materials ADD COLUMN IF NOT EXISTS title_search TEXT");

        // Poblar con datos actuales
        DB::statement("UPDATE courses SET title_search = unaccent(lower(coalesce(title, '')))");
        DB::statement("UPDATE diplomas SET title_search = unaccent(lower(coalesce(title, '')))");
        DB::statement("UPDATE modules SET title_search = unaccent(lower(coalesce(title, '')))");
        DB::statement("UPDATE materials SET title_search = unaccent(lower(coalesce(title, '')))");

        // Recrear índices
        DB::statement("CREATE INDEX IF NOT EXISTS idx_courses_title_search_trgm ON courses USING gin (title_search gin_trgm_ops)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_diplomas_title_search_trgm ON diplomas USING gin (title_search gin_trgm_ops)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_modules_title_search_trgm ON modules USING gin (title_search gin_trgm_ops)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_materials_title_search_trgm ON materials USING gin (title_search gin_trgm_ops)");
    }
};