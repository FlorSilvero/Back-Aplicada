<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Primero crear datos base (sin relaciones)
        $this->call(UserSeeder::class);
        $this->call(AcademicAreaSeeder::class);
        $this->call(TopicSeeder::class);
        $this->call(AuthorSeeder::class);
        $this->call(MaterialSeeder::class);
        
        // Luego crear entidades principales con versiones y relaciones
        $this->call(ModuleSeeder::class);
        $this->call(CourseSeeder::class);
        $this->call(DiplomaSeeder::class);
    }
}
