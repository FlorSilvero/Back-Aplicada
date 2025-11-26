<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Version;
use App\Models\AcademicArea;
use App\Models\Topic;
use App\Models\Author;
use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    /**
     * Crear 20 módulos con datos realistas, versiones y relaciones
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener entidades relacionadas existentes
            $academicAreas = AcademicArea::all();
            $topics = Topic::all();
            $authors = Author::all();
            $materials = Material::all();

            // Datos base para módulos
            $moduleData = [
                [
                    'title' => 'Fundamentos de Programación',
                    'introduction' => 'Conceptos básicos de programación y lógica computacional',
                    'description' => 'Introducción a variables, estructuras de control y funciones.',
                    'contenido' => 'Unidad 1: Variables. Unidad 2: Control. Unidad 3: Funciones.',
                    'notes' => 'Ideal para principiantes'
                ],
                [
                    'title' => 'Programación Orientada a Objetos',
                    'introduction' => 'Clases, objetos y principios de la POO',
                    'description' => 'Encapsulación, herencia, polimorfismo y abstracción.',
                    'contenido' => 'Unidad 1: Clases. Unidad 2: Herencia. Unidad 3: Polimorfismo.',
                    'notes' => 'Requiere fundamentos previos'
                ],
                [
                    'title' => 'Bases de Datos Relacionales',
                    'introduction' => 'Diseño e implementación de bases SQL',
                    'description' => 'Modelado, normalización y consultas SQL.',
                    'contenido' => 'Unidad 1: Modelo relacional. Unidad 2: SQL básico.',
                    'notes' => 'Incluye ejercicios con MySQL'
                ],
                [
                    'title' => 'Desarrollo Web Frontend',
                    'introduction' => 'Interfaces modernas con HTML, CSS y JS',
                    'description' => 'HTML5, CSS3, JavaScript y frameworks.',
                    'contenido' => 'Unidad 1: HTML5. Unidad 2: CSS3. Unidad 3: JS.',
                    'notes' => 'Proyecto final obligatorio'
                ],
                [
                    'title' => 'Desarrollo Web Backend',
                    'introduction' => 'APIs, autenticación y bases de datos',
                    'description' => 'APIs, JWT, ORM y despliegue.',
                    'contenido' => 'Unidad 1: Servidores. Unidad 2: APIs REST.',
                    'notes' => 'Se requiere conocimiento intermedio'
                ],
                [
                    'title' => 'Algoritmos y Estructuras de Datos',
                    'introduction' => 'Optimización y estructuras fundamentales',
                    'description' => 'Listas, árboles, grafos y complejidad.',
                    'contenido' => 'Unidad 1: Complejidad. Unidad 2: Árboles.',
                    'notes' => 'Muy requerido en entrevistas'
                ],
                [
                    'title' => 'Seguridad Informática',
                    'introduction' => 'Ciberseguridad y criptografía',
                    'description' => 'Criptografía, autenticación y vulnerabilidades.',
                    'contenido' => 'Unidad 1: Seguridad. Unidad 2: Criptografía.',
                    'notes' => 'Incluye prácticas éticas'
                ],
                [
                    'title' => 'Inteligencia Artificial',
                    'introduction' => 'Fundamentos de IA y machine learning',
                    'description' => 'Algoritmos, redes neuronales y deep learning.',
                    'contenido' => 'Unidad 1: IA. Unidad 2: ML.',
                    'notes' => 'Requiere estadística'
                ],
                [
                    'title' => 'DevOps y Cloud Computing',
                    'introduction' => 'Automatización y despliegue en cloud',
                    'description' => 'Docker, CI/CD y Kubernetes.',
                    'contenido' => 'Unidad 1: Docker. Unidad 2: CI/CD.',
                    'notes' => 'Proyecto en cloud incluido'
                ],
                [
                    'title' => 'Análisis de Datos',
                    'introduction' => 'Procesamiento y visualización de datos',
                    'description' => 'Estadística, limpieza y BI.',
                    'contenido' => 'Unidad 1: Estadística. Unidad 2: Visualización.',
                    'notes' => 'Python requerido'
                ],
            ];

            // Estados válidos para las versiones
            $statusOptions = ['published', 'archived'];

            $createdModules = [];

            // Crear módulos principales
            foreach ($moduleData as $data) {

                $topic = $topics->random(); // Cada módulo pertenece a 1 solo topic

                /** @var Module $module */
                $module = Module::create([
                    'title'        => $data['title'],
                    'introduction' => $data['introduction'],
                    'description'  => $data['description'],
                    'contenido'    => $data['contenido'],
                    'notes'        => $data['notes'],
                    'creation_date' => now()->subDays(rand(1, 200)),
                    'topic_id'     => $topic->id, // <<< UN SOLO TOPIC
                ]);

                // Crear versión inicial del módulo
                $version = Version::create([
                    'entity_type'        => 'module',
                    'entity_id'          => $module->id,
                    'parent_version_id'  => null,
                    'base_version_id'    => null,
                    'version_number'     => '1.0',
                    'status'             => $statusOptions[array_rand($statusOptions)],
                ]);

                $version->update(['base_version_id' => $version->id]);

                $createdModules[] = ['module' => $module, 'version' => $version];

                // Relaciones M:M
                if ($academicAreas->count()) {
                    $module->academicAreas()->attach(
                        $academicAreas->random(rand(1, min(3, $academicAreas->count())))->pluck('id')
                    );
                }

                if ($authors->count()) {
                    $module->authors()->attach(
                        $authors->random(rand(1, min(2, $authors->count())))->pluck('id')
                    );
                }

                if ($materials->count()) {
                    $module->materials()->attach(
                        $materials->random(rand(1, min(4, $materials->count())))->pluck('id')
                    );
                }
            }

            // Crear versiones hijas (30%)
            $modulesForChildren = collect($createdModules)->random(
                intval(count($createdModules) * 0.3)
            );

            foreach ($modulesForChildren as $item) {
                $parentModule = $item['module'];
                $parentVersion = $item['version'];

                for ($i = 1; $i <= rand(1, 2); $i++) {

                    $childModule = Module::create([
                        'title'         => "{$parentModule->title} v1.$i",
                        'introduction'  => "{$parentModule->introduction} (Actualizado)",
                        'description'   => "{$parentModule->description} (Versión actualizada)",
                        'contenido'     => "{$parentModule->contenido} + ejercicios extra",
                        'notes'         => "{$parentModule->notes} - Versión modificada",
                        'creation_date' => $parentVersion->created_at->addDays(rand(10, 50)),
                        'topic_id'      => $parentModule->topic_id, // hereda el topic
                    ]);

                    $childVersion = Version::create([
                        'entity_type'       => 'module',
                        'entity_id'         => $childModule->id,
                        'parent_version_id' => $parentVersion->id,
                        'base_version_id'   => $parentVersion->base_version_id,
                        'version_number'    => "1.$i",
                        'status'            => $statusOptions[array_rand($statusOptions)],
                        'created_at'        => $childModule->creation_date,
                    ]);

                    $createdModules[] = ['module' => $childModule, 'version' => $childVersion];
                }
            }

            echo "✅ Creados módulos con versiones y relaciones realistas\n";
        });
    }
}

