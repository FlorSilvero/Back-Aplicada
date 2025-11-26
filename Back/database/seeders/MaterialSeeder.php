<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Material;

class MaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void{
        $materials = [
            [
                'title' => 'Introducción a la Programación',
                'description' => 'Material introductorio para aprender los conceptos básicos de programación.',
                'format' => 'PDF',
                'url' => 'https://example.com/intro_programming.pdf',
            ],
            [
                'title' => 'Guía de Algoritmos',
                'description' => 'Guía completa sobre algoritmos y estructuras de datos.',
                'format' => 'PDF',
                'url' => 'https://example.com/algorithms_guide.pdf',
            ],
            [
                'title' => 'Curso de Laravel',
                'description' => 'Curso en video para aprender Laravel desde cero.',
                'format' => 'Video',
                'url' => 'https://example.com/laravel_course',
            ],
            [
                'title' => 'Manual de Base de Datos',
                'description' => 'Manual detallado sobre diseño y administración de bases de datos.',
                'format' => 'PDF',
                'url' => 'https://example.com/database_manual.pdf',
            ],
            [
                'title' => 'Introducción a la Inteligencia Artificial',
                'description' => 'Material introductorio sobre conceptos básicos de IA.',
                'format' => 'PDF',
                'url' => 'https://example.com/ai_intro.pdf',
            ],
        ];

        foreach ($materials as $material) {
            Material::create($material);
        }
    }
}
