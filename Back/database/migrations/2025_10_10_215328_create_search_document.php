<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Agregar solo search_document tsvector (compacto) - NO trigram
        DB::statement("ALTER TABLE courses ADD COLUMN IF NOT EXISTS search_document tsvector");
        DB::statement("ALTER TABLE diplomas ADD COLUMN IF NOT EXISTS search_document tsvector");
        DB::statement("ALTER TABLE modules ADD COLUMN IF NOT EXISTS search_document tsvector");
        DB::statement("ALTER TABLE materials ADD COLUMN IF NOT EXISTS search_document tsvector");

        // 2) Poblar search_document con múltiples campos + pesos
        DB::statement("
            UPDATE courses SET search_document = 
                setweight(to_tsvector('simple', unaccent(coalesce(title, ''))), 'A') ||
                setweight(to_tsvector('simple', unaccent(coalesce(description, ''))), 'B') ||
                setweight(to_tsvector('simple', unaccent(coalesce(contenido, ''))), 'C') ||
                setweight(to_tsvector('simple', unaccent(coalesce(introduction, ''))), 'C') ||
                setweight(to_tsvector('simple', unaccent(coalesce(notes, ''))), 'C')
        ");
        
        DB::statement("
            UPDATE diplomas SET search_document = 
                setweight(to_tsvector('simple', unaccent(coalesce(title, ''))), 'A') ||
                setweight(to_tsvector('simple', unaccent(coalesce(description, ''))), 'B') ||
                setweight(to_tsvector('simple', unaccent(coalesce(contenido, ''))), 'C') ||
                setweight(to_tsvector('simple', unaccent(coalesce(introduction, ''))), 'C') ||
                setweight(to_tsvector('simple', unaccent(coalesce(notes, ''))), 'C')
        ");

        DB::statement("
            UPDATE modules SET search_document = 
                setweight(to_tsvector('simple', unaccent(coalesce(title, ''))), 'A') ||
                setweight(to_tsvector('simple', unaccent(coalesce(description, ''))), 'B') ||
                setweight(to_tsvector('simple', unaccent(coalesce(contenido, ''))), 'C') ||
                setweight(to_tsvector('simple', unaccent(coalesce(introduction, ''))), 'C') ||
                setweight(to_tsvector('simple', unaccent(coalesce(notes, ''))), 'C')
        ");

        DB::statement("
            UPDATE materials SET search_document = 
                setweight(to_tsvector('simple', unaccent(coalesce(title, ''))), 'A') ||
                setweight(to_tsvector('simple', unaccent(coalesce(description, ''))), 'B')
        ");

        // 3) Índices GIN solo sobre tsvector (MUY eficiente)
        DB::statement("CREATE INDEX IF NOT EXISTS idx_courses_search_doc ON courses USING gin(search_document)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_diplomas_search_doc ON diplomas USING gin(search_document)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_modules_search_doc ON modules USING gin(search_document)");
        DB::statement("CREATE INDEX IF NOT EXISTS idx_materials_search_doc ON materials USING gin(search_document)");

        // 4) Trigger function para mantener search_document actualizado
        DB::statement(<<<'SQL'
CREATE OR REPLACE FUNCTION update_search_document() RETURNS trigger LANGUAGE plpgsql AS $$
BEGIN
    IF TG_TABLE_NAME = 'courses' THEN
        NEW.search_document := 
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.title, ''))), 'A') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.description, ''))), 'B') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.contenido, ''))), 'C') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.introduction, ''))), 'C') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.notes, ''))), 'C');
    ELSIF TG_TABLE_NAME = 'diplomas' THEN
        NEW.search_document := 
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.title, ''))), 'A') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.description, ''))), 'B') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.contenido, ''))), 'C') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.introduction, ''))), 'C') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.notes, ''))), 'C');
    ELSIF TG_TABLE_NAME = 'modules' THEN
        NEW.search_document := 
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.title, ''))), 'A') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.description, ''))), 'B') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.contenido, ''))), 'C') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.introduction, ''))), 'C') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.notes, ''))), 'C');
    ELSIF TG_TABLE_NAME = 'materials' THEN
        NEW.search_document := 
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.title, ''))), 'A') ||
            setweight(to_tsvector('simple', unaccent(coalesce(NEW.description, ''))), 'B');
    END IF;
    RETURN NEW;
END;
$$;
SQL);

        // 5) Triggers por tabla
        DB::statement("DROP TRIGGER IF EXISTS trg_courses_search ON courses");
        DB::statement("CREATE TRIGGER trg_courses_search BEFORE INSERT OR UPDATE ON courses FOR EACH ROW EXECUTE FUNCTION update_search_document()");
        
        DB::statement("DROP TRIGGER IF EXISTS trg_diplomas_search ON diplomas");
        DB::statement("CREATE TRIGGER trg_diplomas_search BEFORE INSERT OR UPDATE ON diplomas FOR EACH ROW EXECUTE FUNCTION update_search_document()");
        
        DB::statement("DROP TRIGGER IF EXISTS trg_modules_search ON modules");
        DB::statement("CREATE TRIGGER trg_modules_search BEFORE INSERT OR UPDATE ON modules FOR EACH ROW EXECUTE FUNCTION update_search_document()");
        
        DB::statement("DROP TRIGGER IF EXISTS trg_materials_search ON materials");
        DB::statement("CREATE TRIGGER trg_materials_search BEFORE INSERT OR UPDATE ON materials FOR EACH ROW EXECUTE FUNCTION update_search_document()");
    }

    public function down(): void
    {
        // Cleanup completo
        DB::statement("DROP TRIGGER IF EXISTS trg_courses_search ON courses");
        DB::statement("DROP TRIGGER IF EXISTS trg_diplomas_search ON diplomas");
        DB::statement("DROP TRIGGER IF EXISTS trg_modules_search ON modules");
        DB::statement("DROP TRIGGER IF EXISTS trg_materials_search ON materials");
        DB::statement("DROP FUNCTION IF EXISTS update_search_document()");
        
        DB::statement("DROP INDEX IF EXISTS idx_courses_search_doc");
        DB::statement("DROP INDEX IF EXISTS idx_diplomas_search_doc");
        DB::statement("DROP INDEX IF EXISTS idx_modules_search_doc");
        DB::statement("DROP INDEX IF EXISTS idx_materials_search_doc");
        
        DB::statement("ALTER TABLE courses DROP COLUMN IF EXISTS search_document");
        DB::statement("ALTER TABLE diplomas DROP COLUMN IF EXISTS search_document");
        DB::statement("ALTER TABLE modules DROP COLUMN IF EXISTS search_document");
        DB::statement("ALTER TABLE materials DROP COLUMN IF EXISTS search_document");
    }
};