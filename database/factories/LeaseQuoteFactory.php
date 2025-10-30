<?php

namespace Database\Factories;

use App\Models\LeaseOffer;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaseQuote>
 */
class LeaseQuoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lease_offer_id' => LeaseOffer::inRandomOrder()->value('id'),
            'customer_id' => User::inRandomOrder()->value('id'),
            'monthly_payment' => $this->faker->randomFloat(2, 200, 1000),
        ];
    }
}
