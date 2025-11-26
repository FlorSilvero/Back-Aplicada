<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Topic::truncate();
        
        $topics = [
            'Anatomía',
            'Fisiología',
            'Bioquímica',
            'Microbiología',
            'Salud Pública',
            'Ética Profesional',
            'Historia del Derecho',
            'Contratación Pública',
            'Estructuras y Materiales',
            'Dibujo Técnico',
            'Contabilidad Básica',
            'Economía Aplicada',
        ];

        foreach ($topics as $name) {
            \App\Models\Topic::create(['name' => $name]);
        }
    }
}
