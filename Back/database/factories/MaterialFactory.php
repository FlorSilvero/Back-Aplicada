<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->text(200), // Límite 200 caracteres
            'format' => $this->faker->randomElement(['PDF', 'Video', 'Audio', 'Documento', 'Imagen']),
            'url' => $this->faker->url(),
            'status_url' => $this->faker->optional()->url(),
            'last_checked_at' => $this->faker->optional()->dateTimeBetween('-30 days', 'now'),
            // No generamos slug automáticamente aquí para evitar conflictos
        ];
    }
}
