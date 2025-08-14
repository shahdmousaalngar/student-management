<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word,
            'floor' => $this->faker->numberBetween(1, 5),
            'creator_id' => User::factory(),
        ];
    }
}
