<?php

namespace Database\Factories;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_type' => 'passport',
            'id_no' => fake()->randomAscii(), 
            'check_in' => Carbon::now()->toDateString(),
            'check_out' => Carbon::now()->addDays(4)->toDateString(),
            'no_of_guests' => 2,
            'status' => 'booked',
            'payment_status' => 'paid',
            'booked_status' => 'confirmed'
        ];
    }
}
