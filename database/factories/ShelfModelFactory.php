<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ShelfModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'shelf_id' => $this->faker->uuid(),
            'shelf_name' => 'Rak ' . $this->faker->unique()->randomLetter(),
            'shelf_position' => 'Lantai ' . $this->faker->numberBetween(1, 3),
        ];
    }
}
