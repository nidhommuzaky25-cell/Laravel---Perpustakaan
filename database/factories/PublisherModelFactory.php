<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PublisherModelFactory extends Factory
{
    public function definition(): array
    {
        return [
            'publisher_id' => $this->faker->uuid(),
            'publisher_name' => $this->faker->company(),
            'publisher_description' => $this->faker->catchPhrase(),
        ];
    }
}
