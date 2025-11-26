<?php

namespace Database\Factories;

use App\Models\Module;
use App\Models\Version;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModuleFactory extends Factory
{
    protected $model = Module::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence(3),
            'creation_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'introduction' => $this->faker->text(200), // Límite 200 caracteres
            'description' => $this->faker->text(200), // Límite 200 caracteres
            'contenido' => $this->faker->text(200), // Límite 200 caracteres
            'notes' => $this->faker->sentence(),
        ];
    }
    
    public function configure(): static
    {
        // Nota: versionado manejado por VersionService en capas superiores (services/seeders/tests)
        return $this;
    }
}
