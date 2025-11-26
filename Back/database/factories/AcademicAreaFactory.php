<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AcademicArea>
 */
class AcademicAreaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->randomElement([
                'Informática',
                'Matemáticas',
                'Física',
                'Química',
                'Biología',
                'Ingeniería',
                'Medicina',
                'Derecho',
                'Administración',
                'Psicología',
                'Historia',
                'Literatura',
                'Filosofía',
                'Arte',
                'Música',
                'Educación',
                'Comunicación',
                'Arquitectura',
                'Economía',
                'Sociología'
            ]),
        ];
    }

    /**
     * State for creating academic areas with custom names
     */
    public function withName(string $name): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $name,
        ]);
    }

    /**
     * State for creating academic areas with prefix for testing
     */
    public function withPrefix(string $prefix): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => $prefix . ' ' . $this->faker->word(),
        ]);
    }
}
