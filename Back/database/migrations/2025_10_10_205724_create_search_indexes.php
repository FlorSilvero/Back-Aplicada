<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Si tu entorno ejecuta migrations dentro de transacción y te da problemas con CREATE INDEX CONCURRENTLY,
    // puedes dejar la creación normal (sin CONCURRENTLY). Aquí usamos CREATE INDEX normal.
    public function up(): void
    {
        // 1) Agregar columnas de búsqueda normalizada
        DB::statement("ALTER TABLE courses   ADD COLUMN IF NOT EXISTS title_search TEXT");
        DB::statement("ALTER TABLE diplomas  ADD COLUMN IF NOT EXISTS title_search TEXT");
        DB::statement("ALTER TABLE modules   ADD COLUMN IF NOT EXISTS title_search TEXT");
        DB::statement("ALTER TABLE materials ADD COLUMN IF NOT EXISTS title_search TEXT");

        // 2) Llenar columnas existentes con unaccent(lower(title))
        // Asegurate que extension unaccent fue creada previamente.
        DB::statement("UPDATE courses   SET title_search = unaccent(lower(coalesce(title, '')))");
        DB::statement("UPDATE diplomas  SET title_search = unaccent(lower(coalesce(title, '')))");
        DB::statement("UPDATE modules   SET title_search = unaccent(lower(coalesce(title, '')))");
        DB::statement("UPDATE materials SET title_search = unaccent(lower(coalesce(title, '')))");

        // 3) Crear índice trigram GIN sobre la columna normalizada
        DB::statement("CREATE INDEX IF NOT EXISTS idx_courses_title_search_trgm ON courses USING gin (title_search gin_trgm_ops)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_diplomas_title_search_trgm ON diplomas USING gin (title_search gin_trgm_ops)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_modules_title_search_trgm ON modules USING gin (title_search gin_trgm_ops)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_materials_title_search_trgm ON materials USING gin (title_search gin_trgm_ops)");

        // 4) Crear función y triggers para mantener actualizada la columna title_search
        // Usamos una función genérica que actualiza NEW.title_search con unaccent(lower(title))
        DB::statement(<<<'SQL'
            CREATE OR REPLACE FUNCTION update_title_search_column() RETURNS trigger LANGUAGE plpgsql AS $$
            BEGIN
                IF TG_ARGV[0] = 'title' THEN
                    NEW.title_search := unaccent(lower(coalesce(NEW.title, '')));
                ELSIF TG_ARGV[0] = 'title_from_field' THEN
                    NEW.title_search := unaccent(lower(coalesce(NEW.title_from_field, '')));
                END IF;
                RETURN NEW;
            END;
            $$;
            SQL
        );

        // Triggers por tabla (trigger que llama a la función con argumento 'title')
        DB::statement("DROP TRIGGER IF EXISTS trg_courses_title_search ON courses");
        DB::statement("CREATE TRIGGER trg_courses_title_search BEFORE INSERT OR UPDATE ON courses FOR EACH ROW EXECUTE FUNCTION update_title_search_column('title')");

        DB::statement("DROP TRIGGER IF EXISTS trg_diplomas_title_search ON diplomas");
        DB::statement("CREATE TRIGGER trg_diplomas_title_search BEFORE INSERT OR UPDATE ON diplomas FOR EACH ROW EXECUTE FUNCTION update_title_search_column('title')");

        DB::statement("DROP TRIGGER IF EXISTS trg_modules_title_search ON modules");
        DB::statement("CREATE TRIGGER trg_modules_title_search BEFORE INSERT OR UPDATE ON modules FOR EACH ROW EXECUTE FUNCTION update_title_search_column('title')");

        DB::statement("DROP TRIGGER IF EXISTS trg_materials_title_search ON materials");
        DB::statement("CREATE TRIGGER trg_materials_title_search BEFORE INSERT OR UPDATE ON materials FOR EACH ROW EXECUTE FUNCTION update_title_search_column('title')");
    }

    public function down(): void
    {
        // Dropear triggers y función
        DB::statement("DROP TRIGGER IF EXISTS trg_courses_title_search ON courses");
        DB::statement("DROP TRIGGER IF EXISTS trg_diplomas_title_search ON diplomas");
        DB::statement("DROP TRIGGER IF EXISTS trg_modules_title_search ON modules");
        DB::statement("DROP TRIGGER IF EXISTS trg_materials_title_search ON materials");

        DB::statement("DROP FUNCTION IF EXISTS update_title_search_column()");

        // Drop indexes
        DB::statement("DROP INDEX IF EXISTS idx_courses_title_search_trgm");
        DB::statement("DROP INDEX IF EXISTS idx_diplomas_title_search_trgm");
        DB::statement("DROP INDEX IF EXISTS idx_modules_title_search_trgm");
        DB::statement("DROP INDEX IF EXISTS idx_materials_title_search_trgm");

        // Drop columns
        DB::statement("ALTER TABLE courses   DROP COLUMN IF EXISTS title_search");
        DB::statement("ALTER TABLE diplomas  DROP COLUMN IF EXISTS title_search");
        DB::statement("ALTER TABLE modules   DROP COLUMN IF EXISTS title_search");
        DB::statement("ALTER TABLE materials DROP COLUMN IF EXISTS title_search");
    }
};
