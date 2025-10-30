<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $makes = [
            'Toyota' => ['Camry', 'Corolla', 'RAV4', 'Highlander', 'Prius'],
            'Ford' => ['F-150', 'Mustang', 'Explorer', 'Escape', 'Edge'],
            'Honda' => ['Civic', 'Accord', 'CR-V', 'Pilot', 'HR-V'],
            'Chevrolet' => ['Silverado', 'Malibu', 'Equinox', 'Tahoe', 'Camaro'],
            'Nissan' => ['Altima', 'Sentra', 'Rogue', 'Pathfinder', 'Maxima'],
            'BMW' => ['3 Series', '5 Series', 'X3', 'X5', 'M4'],
            'Mercedes-Benz' => ['C-Class', 'E-Class', 'GLC', 'GLE', 'S-Class'],
            'Audi' => ['A4', 'A6', 'Q5', 'Q7', 'A3'],
        ];

        $make = $this->faker->randomElement(array_keys($makes));
        $model = $this->faker->randomElement($makes[$make]);
        $year = $this->faker->numberBetween(2020, 2025);

        return [
            'vin' => strtoupper($this->faker->unique()->bothify('1??##?#?#?########')),
            'make' => $make,
            'model' => $model,
            'year' => $year,
            'msrp' => $this->faker->randomFloat(2, 25000, 85000),
            'mileage' => $this->faker->numberBetween(0, 50000),
            'available' => true, // Set all vehicles as available initially
        ];
    }
}
