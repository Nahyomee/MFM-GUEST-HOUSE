<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word, 
            'room_no' => (string)fake()->numberBetween(0,100), 
            'price' => fake()->numberBetween(5000, 100000), 
            'facility' => fake()->sentence, 
            'capacity' => 4, 
            'description' => fake()->text
        ];
    }
}
