<?php

namespace Database\Factories;

use App\Models\LeaseQuote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaseContract>
 */
class LeaseContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'lease_quote_id' => LeaseQuote::inRandomOrder()->value('id'),
            'start_date' => $this->faker->date(),
            'end_date' => $this->faker->date(),
            'total_amount' => $this->faker->randomFloat(2, 1000, 10000),
        ];
    }
}
