<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->jobTitle(), // Nama mapel random
            'description' => fake()->sentence(),
            // Random ID guru antara 1 sampai 50
            'teacher_id' => fake()->numberBetween(1, 50), 
        ];
    }
}