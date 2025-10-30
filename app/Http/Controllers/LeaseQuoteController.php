<?php

namespace App\Http\Controllers;

use App\Http\Resources\LeaseQuoteResource;
use App\Models\LeaseOffer;
use App\Models\LeaseQuote;
use App\Services\LeaseCalculator;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class LeaseQuoteController extends Controller
{
    use ApiResponse;

    /**
     * Display the authenticated customer's quotes
     */
    public function index(): JsonResponse
    {
        try {
            $quotes = LeaseQuote::with(['leaseOffer.vehicle', 'customer'])
                ->where('customer_id', auth()->id())
                ->latest()
                ->get();

            return $this->successWithData(
                LeaseQuoteResource::collection($quotes),
                'Quotes retrieved successfully.'
            );
        } catch (\Exception $e) {
            return $this->error(
                'Failed to retrieve quotes: '.$e->getMessage(),
                500
            );
        }
    }

    /**
     * Store a newly created quote for a specific offer
     */
    public function store(int $offerId): JsonResponse
    {
        try {
            // Get the offer with vehicle details
            $offer = LeaseOffer::with('vehicle')->findOrFail($offerId);

            // Check if offer is available
            if ($offer->status !== 'available') {
                return $this->error(
                    'This offer is not available.',
                    400
                );
            }

            // Check if customer already has a quote for this offer
            $existingQuote = LeaseQuote::where('lease_offer_id', $offerId)
                ->where('customer_id', auth()->id())
                ->first();

            if ($existingQuote) {
                return $this->error(
                    "You already have a quote for this offer. Current status: {$existingQuote->status}",
                    409
                );
            }

            $vehicle = $offer->vehicle;

            // Calculate tax amount based on vehicle's tax rate
            // Tax is calculated on the depreciation amount
            $depreciation = $vehicle->msrp - $offer->residual_value - $offer->down_payment;
            $taxAmount = ($depreciation * $vehicle->tax_rate) / 100;

            // Calculate monthly payment using LeaseCalculator service
            $monthlyPayment = LeaseCalculator::monthlyPayment(
                msrp: $vehicle->msrp,
                downPayment: $offer->down_payment,
                residualValue: $offer->residual_value,
                acquisitionFee: $offer->acquisition_fee,
                taxes: $taxAmount,
                aprPercent: $offer->apr,
                termMonths: $offer->term_months
            );

            // Create the quote
            $quote = LeaseQuote::create([
                'lease_offer_id' => $offer->id,
                'customer_id' => auth()->id(),
                'monthly_payment' => $monthlyPayment,
                'status' => 'pending',
            ]);

            // Load relationships for response
            $quote->load(['leaseOffer.vehicle', 'customer']);

            return $this->successWithData(
                new LeaseQuoteResource($quote),
                'Quote created successfully.',
                201
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->error('Offer not found.', 404);
        } catch (\Exception $e) {
            return $this->error(
                'Failed to create quote: '.$e->getMessage(),
                500
            );
        }
    }

    /**
     * Display the specified quote
     */
    public function show(int $id): JsonResponse
    {
        try {
            $quote = LeaseQuote::with(['leaseOffer.vehicle', 'customer'])
                ->where('customer_id', auth()->id())
                ->findOrFail($id);

            return $this->successWithData(
                new LeaseQuoteResource($quote),
                'Quote retrieved successfully.'
            );
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return $this->error('Quote not found.', 404);
        } catch (\Exception $e) {
            return $this->error(
                'Failed to retrieve quote: '.$e->getMessage(),
                500
            );
        }
    }
}
