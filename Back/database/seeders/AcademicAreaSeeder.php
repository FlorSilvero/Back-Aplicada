<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AcademicArea;

class AcademicAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AcademicArea::create([
            'name' => 'Medicina',
        ]);

        AcademicArea::create([
            'name' => 'Odontología',
        ]);

        AcademicArea::create([
            'name' => 'Ingeniería',
        ]);

        AcademicArea::create([
            'name' => 'Derecho',
        ]);

        AcademicArea::create([
            'name' => 'Ciencias Económicas',
        ]);

        AcademicArea::create([
            'name' => 'Arquitectura',
        ]);
    }

}
