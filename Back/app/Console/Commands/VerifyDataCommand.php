<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Diploma;
use App\Models\Course;
use App\Models\Module;
use App\Models\Version;
use App\Models\Topic;
use App\Models\AcademicArea;
use App\Models\Author;
use App\Models\Material;

class VerifyDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verify:data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verificar los datos creados por el seeder';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== RESUMEN DE DATOS CREADOS ===');
        $this->newLine();

        $this->info('📊 CONTEO TOTAL:');
        $this->line("  - Diplomas: " . Diploma::count());
        $this->line("  - Cursos: " . Course::count());
        $this->line("  - Módulos: " . Module::count());
        $this->line("  - Versiones: " . Version::count());
        $this->line("  - Topics: " . Topic::count());
        $this->line("  - Áreas Académicas: " . AcademicArea::count());
        $this->line("  - Autores: " . Author::count());
        $this->line("  - Materiales: " . Material::count());
        $this->newLine();

        $this->info('🎓 ÚLTIMOS 5 DIPLOMAS CREADOS:');
        $latestDiplomas = Diploma::latest()->take(5)->get(['id', 'title', 'duration', 'creation_date']);
        foreach ($latestDiplomas as $diploma) {
            $this->line("  - {$diploma->id}: {$diploma->title} ({$diploma->duration}) - {$diploma->creation_date}");
        }

        $this->newLine();
        $this->info('📚 ÚLTIMOS 5 CURSOS CREADOS:');
        $latestCourses = Course::latest()->take(5)->get(['id', 'title', 'duration', 'creation_date']);
        foreach ($latestCourses as $course) {
            $this->line("  - {$course->id}: {$course->title} ({$course->duration}) - {$course->creation_date}");
        }

        $this->newLine();
        $this->info('📖 ÚLTIMOS 5 MÓDULOS CREADOS:');
        $latestModules = Module::latest()->take(5)->get(['id', 'title', 'creation_date']);
        foreach ($latestModules as $module) {
            $this->line("  - {$module->id}: {$module->title} - {$module->creation_date}");
        }

        $this->newLine();
        $this->info('🔄 VERSIONES POR TIPO DE ENTIDAD:');
        $versionsCount = Version::selectRaw('entity_type, COUNT(*) as count')
            ->groupBy('entity_type')
            ->get();
        foreach ($versionsCount as $version) {
            $this->line("  - {$version->entity_type}: {$version->count} versiones");
        }

        $this->newLine();
        $this->info('✅ Verificación completada!');
    }
}
