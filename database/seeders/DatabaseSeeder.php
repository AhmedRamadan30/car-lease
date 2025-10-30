<?php

namespace Database\Seeders;

use App\Models\LeaseOffer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create Sales User
        $sales = User::factory()->sales()->create([
            'name' => 'Sales Representative',
            'email' => 'sales@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create 5 Customer Users
        $customers = User::factory()->customer()->count(5)->create();

        // Create 15 Vehicles
        $vehicles = Vehicle::factory()->count(15)->create();

        // Create 1-2 Offers per Vehicle
        foreach ($vehicles as $vehicle) {
            $offerCount = rand(1, 2);

            for ($i = 0; $i < $offerCount; $i++) {
                LeaseOffer::factory()->create([
                    'vehicle_id' => $vehicle->id,
                    'user_id' => $sales->id, // Sales representative creates the offers
                ]);
            }
        }
    }
}
