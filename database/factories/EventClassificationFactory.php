<?php

namespace Database\Factories;

use App\Models\EventClassification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EventClassification>
 */
class EventClassificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'description' => fake()->sentence(),
        ];
    }
}