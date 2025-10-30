<?php

namespace Tests\Feature;

use App\Models\LeaseOffer;
use App\Models\LeaseQuote;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaseQuoteTest extends TestCase
{
    use RefreshDatabase;

    protected $customer;

    protected $vehicle;

    protected $offer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->customer = User::factory()->create(['role' => 'customer']);
        $this->vehicle = Vehicle::factory()->create([
            'msrp' => 40000,
            'tax_rate' => 8.0,
        ]);

        $this->offer = LeaseOffer::factory()->create([
            'vehicle_id' => $this->vehicle->id,
            'down_payment' => 5000,
            'residual_value' => 24000,
            'apr' => 5.5,
            'term_months' => 36,
            'acquisition_fee' => 695,
            'status' => 'available',
        ]);
    }

    public function test_customer_can_create_quote_from_offer()
    {
        $response = $this->actingAs($this->customer)
            ->postJson("/api/lease-quotes/offers/{$this->offer->id}");

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'data' => [
                'id',
                'monthly_payment',
                'status',
                'lease_offer',
            ],
        ]);

        $this->assertDatabaseHas('lease_quotes', [
            'lease_offer_id' => $this->offer->id,
            'customer_id' => $this->customer->id,
            'status' => 'pending',
        ]);
    }

    public function test_customer_cannot_create_duplicate_quote()
    {
        // Create first quote
        LeaseQuote::factory()->create([
            'lease_offer_id' => $this->offer->id,
            'customer_id' => $this->customer->id,
        ]);

        // Try to create another
        $response = $this->actingAs($this->customer)
            ->postJson("/api/lease-quotes/offers/{$this->offer->id}");

        $response->assertStatus(409);
    }

    public function test_customer_can_get_their_quotes()
    {
        LeaseQuote::factory()->count(3)->create([
            'customer_id' => $this->customer->id,
        ]);

        $response = $this->actingAs($this->customer)
            ->getJson('/api/lease-quotes');

        $response->assertStatus(200);
        $response->assertJsonCount(3, 'data');
    }

    public function test_customer_can_view_single_quote()
    {
        $quote = LeaseQuote::factory()->create([
            'customer_id' => $this->customer->id,
        ]);

        $response = $this->actingAs($this->customer)
            ->getJson("/api/lease-quotes/{$quote->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment([
            'id' => $quote->id,
        ]);
    }

    public function test_cannot_create_quote_for_unavailable_offer()
    {
        $this->offer->update(['status' => 'expired']);

        $response = $this->actingAs($this->customer)
            ->postJson("/api/lease-quotes/offers/{$this->offer->id}");

        $response->assertStatus(400);
    }
}
