<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaseQuoteResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'customer' => [
                'id' => $this->customer->id,
                'name' => $this->customer->name,
                'email' => $this->customer->email,
            ],
            'lease_offer' => [
                'id' => $this->leaseOffer->id,
                'vehicle' => [
                    'id' => $this->leaseOffer->vehicle->id,
                    'make' => $this->leaseOffer->vehicle->make,
                    'model' => $this->leaseOffer->vehicle->model,
                    'year' => $this->leaseOffer->vehicle->year,
                    'msrp' => $this->leaseOffer->vehicle->msrp,
                ],
                'down_payment' => $this->leaseOffer->down_payment,
                'residual_value' => $this->leaseOffer->residual_value,
                'acquisition_fee' => $this->leaseOffer->acquisition_fee,
                'apr' => $this->leaseOffer->apr,
                'term_months' => $this->leaseOffer->term_months,
            ],
            'monthly_payment' => $this->monthly_payment,
            'status' => $this->status,
        ];
    }
}
