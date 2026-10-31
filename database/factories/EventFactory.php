<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\EventClassification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'occurred_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'latitude' => fake()->latitude(-7.1, -6.8),
            'longitude' => fake()->longitude(107.4, 107.8),
            'event_classification_id' => EventClassification::factory(),
            'recorded_by' => User::factory(),
            'status' => Event::STATUS_PENDING,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => Event::STATUS_APPROVED,
            'verified_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => Event::STATUS_REJECTED,
            'verified_at' => now(),
            'rejection_reason' => 'Data tidak lengkap.',
        ]);
    }
}
