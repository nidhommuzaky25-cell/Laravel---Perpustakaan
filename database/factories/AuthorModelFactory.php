<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AuthorModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'author_id' => $this->faker->uuid(),
            'author_name' => $this->faker->name(),
            'author_description' => $this->faker->sentence(),
        ];
    }
}
