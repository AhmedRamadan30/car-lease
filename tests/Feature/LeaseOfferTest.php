<?php

namespace Tests\Feature;

use App\Models\LeaseOffer;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaseOfferTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_can_list_all_offers()
    {
        $user = User::factory()->create();
        LeaseOffer::factory()->count(5)->create();

        $response = $this->actingAs($user)->getJson('/api/lease-offers');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'message',
        ]);
        $this->assertNotNull($response->json());
    }

    public function test_admin_can_create_offer()
    {
        $vehicle = Vehicle::factory()->create();

        $offerData = [
            'vehicle_id' => $vehicle->id,
            'down_payment' => 5000,
            'residual_value' => 20000,
            'apr' => 4.5,
            'term_months' => 36,
            'acquisition_fee' => 695,
            'mileage_limit' => 12000,
            'status' => 'available',
        ];

        $response = $this->actingAs($this->admin)
            ->postJson('/api/lease-offers', $offerData);

        $response->assertStatus(201);
        $this->assertDatabaseHas('lease_offers', [
            'vehicle_id' => $vehicle->id,
            'apr' => 4.5,
        ]);
    }

    public function test_can_get_single_offer()
    {
        $offer = LeaseOffer::factory()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson("/api/lease-offers/{$offer->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $offer->id,
        ]);
    }

    public function test_authenticated_user_can_view_offers()
    {
        $user = User::factory()->create();
        $offers = LeaseOffer::factory()->count(3)->create(['status' => 'available']);

        $response = $this->actingAs($user)->getJson('/api/lease-offers');

        $response->assertStatus(200);
    }
}
