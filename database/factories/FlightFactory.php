<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Flight>
 */
class FlightFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'from' => $this->faker->city(),
            'to' => $this->faker->city(),
            'date' => $this->faker->date(),
            'time' => $this->faker->time(),
            'price' => $this->faker->numberBetween(100, 1000),
            'seats' => $this->faker->numberBetween(10, 100),
            'available_seats' => $this->faker->numberBetween(10, 100),
            'image' => $this->faker->imageUrl(),
            'active' => $this->faker->boolean(),
        ];
    }
}
