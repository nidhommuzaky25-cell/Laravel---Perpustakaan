<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => $this->faker->uuid(),
            'category_name' => $this->faker->word(),
            'category_description' => $this->faker->sentence(),
        ];
    }
}
