<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Version;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // REMOVED: 'version' field - now handled by versions table
            'title' => $this->faker->sentence(4),
            'duration' => $this->faker->randomElement(['3 months', '6 months', '1 year', '2 years']),
            'description' => $this->faker->text(200), // Límite 200 caracteres
            
            'enrollment_requirements' => $this->faker->text(200), // Límite 200 caracteres
            'certification_requirements' => $this->faker->text(200), // Límite 200 caracteres
            
            'creation_date' => $this->faker->dateTime(),
            'start_date' => $this->faker->optional()->date(), // o $this->faker->dateTimeBetween('now', '+6 months')->format('Y-m-d')
            
            // Note: version info will be handled through VersionService when creating courses
        ];
    }
    
    /**
     * Configure the model factory.
     */
    public function configure(): static
    {
        // Nota: versionado manejado por VersionService en capas superiores (services/seeders/tests)
        return $this;
    }
}
