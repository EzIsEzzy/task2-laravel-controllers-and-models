<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subject>
 */
class SubjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word, // Generates a unique random word for the subject name
            'level' => $this->faker->randomElement(['Beginner', 'Intermediate', 'Advanced']), // Chooses a random element from the array
            'chapters_count' => $this->faker->numberBetween(5, 20), // Generates a random number between 5 and 20
        ];
    }
}
