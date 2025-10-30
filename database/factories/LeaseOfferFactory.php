<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaseOffer>
 */
class LeaseOfferFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $termMonths = $this->faker->randomElement([24, 36, 48, 60]);
        $msrp = $this->faker->randomFloat(2, 25000, 85000);
        $downPayment = $this->faker->randomFloat(2, 2000, 8000);
        $acquisitionFee = $this->faker->randomFloat(2, 500, 1500);

        // Residual value is typically 40-60% of MSRP depending on term
        $residualPercentage = match ($termMonths) {
            24 => $this->faker->randomFloat(2, 0.55, 0.65),
            36 => $this->faker->randomFloat(2, 0.45, 0.55),
            48 => $this->faker->randomFloat(2, 0.35, 0.45),
            60 => $this->faker->randomFloat(2, 0.25, 0.35),
            default => 0.50,
        };

        return [
            'vehicle_id' => Vehicle::inRandomOrder()->value('id') ?? Vehicle::factory(),
            'user_id' => User::inRandomOrder()->value('id') ?? User::factory(),
            'term_months' => $termMonths,
            'apr' => $this->faker->randomFloat(2, 2.5, 7.5),
            'down_payment' => $downPayment,
            'acquisition_fee' => $acquisitionFee,
            'residual_value' => round($msrp * $residualPercentage, 2),
            'mileage_limit' => $this->faker->randomElement([10000, 12000, 15000]),
        ];
    }
}
