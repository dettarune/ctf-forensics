<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Contoh: X IPA 1, XI IPS 3, dll
            'name' => fake()->randomElement(['X', 'XI', 'XII']) . ' ' . fake()->randomElement(['PPLG', 'TJKT', 'DKV', 'RPL']) . ' ' . fake()->numberBetween(1, 5),
        ];
    }
}