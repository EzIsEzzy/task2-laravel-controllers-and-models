<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SchoolClass>
 */
class SchoolClassFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3), // Generates a random sentence of 3 words for the class name
            'students_count' => $this->faker->numberBetween(10, 50), // Generates a random number between 10 and 50
            'school' => $this->faker->city, // Generates a random city name for the school
        ];
    }
}
