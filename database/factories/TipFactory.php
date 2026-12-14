<?php

namespace Database\Factories;

use App\Enums\TipStatus;
use App\Models\Tip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Tip>
 */
class TipFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'sender_name' => fake()->name(),
            'amount' => fake()->randomElement([50, 100, 250, 500]),
            'message' => fake()->sentence(),
            'is_public' => true,
            'status' => TipStatus::Pending,
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TipStatus::Confirmed,
            'confirmed_at' => now(),
        ]);
    }
}
