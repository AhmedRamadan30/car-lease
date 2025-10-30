<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['role' => 'admin']);
    }

    public function test_can_get_all_vehicles()
    {
        $user = User::factory()->create();
        Vehicle::factory()->count(5)->create();

        $response = $this->actingAs($user)->getJson('/api/vehicles');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
        ]);
    }

    public function test_can_create_vehicle()
    {
        $vehicleData = [
            'vin' => 'TEST123456789ABCD',
            'make' => 'Toyota',
            'model' => 'Camry',
            'year' => 2024,
            'msrp' => 30000,
            'mileage' => 0,
            'color' => 'Silver',
            'tax_rate' => 7.5,
            'available' => true,
        ];

        $response = $this->actingAs($this->user)
            ->postJson('/api/vehicles', $vehicleData);

        $response->assertStatus(201);

        $this->assertDatabaseHas('vehicles', [
            'vin' => 'TEST123456789ABCD',
            'make' => 'Toyota',
        ]);
    }

    public function test_can_get_single_vehicle()
    {
        $user = User::factory()->create();
        $vehicle = Vehicle::factory()->create();

        $response = $this->actingAs($user)->getJson("/api/vehicles/{$vehicle->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $vehicle->id,
            'vin' => $vehicle->vin,
        ]);
    }

    public function test_can_update_vehicle()
    {
        $vehicle = Vehicle::factory()->create();

        $updateData = [
            'msrp' => 35000,
            'mileage' => 100,
        ];

        $response = $this->actingAs($this->user)
            ->putJson("/api/vehicles/{$vehicle->id}", $updateData);

        $response->assertStatus(200);

        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicle->id,
            'msrp' => 35000,
            'mileage' => 100,
        ]);
    }

    public function test_can_delete_vehicle()
    {
        $vehicle = Vehicle::factory()->create();

        $response = $this->actingAs($this->user)
            ->deleteJson("/api/vehicles/{$vehicle->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('vehicles', [
            'id' => $vehicle->id,
            'deleted_at' => null,
        ]);
    }

    public function test_can_filter_vehicles_by_make()
    {
        $user = User::factory()->create();
        Vehicle::factory()->create(['make' => 'Toyota']);
        Vehicle::factory()->create(['make' => 'Honda']);

        $response = $this->actingAs($user)->getJson('/api/vehicles?make=Toyota');

        $response->assertStatus(200);
        $response->assertJsonStructure(['status', 'message']);
    }
}
