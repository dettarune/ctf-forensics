<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'address' => fake()->address(),
            'gender' => fake()->randomElement(['L', 'P']),
            'birthday' => fake()->date(),
            // Asumsi kita punya 1-10 kelas, akan diacak
            'classroom_id' => fake()->numberBetween(1, 10), 
        ];
    }
}