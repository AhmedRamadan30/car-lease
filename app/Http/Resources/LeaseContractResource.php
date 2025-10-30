<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaseContractResource extends JsonResource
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
            'quote' => [
                'id' => $this->leaseQuote->id,
                'monthly_payment' => $this->leaseQuote->monthly_payment,
                'status' => $this->leaseQuote->status,
            ],
            'customer' => [
                'id' => $this->leaseQuote->customer->id,
                'name' => $this->leaseQuote->customer->name,
                'email' => $this->leaseQuote->customer->email,
            ],
            'vehicle' => [
                'id' => $this->leaseQuote->leaseOffer->vehicle->id,
                'make' => $this->leaseQuote->leaseOffer->vehicle->make,
                'model' => $this->leaseQuote->leaseOffer->vehicle->model,
                'year' => $this->leaseQuote->leaseOffer->vehicle->year,
                'vin' => $this->leaseQuote->leaseOffer->vehicle->vin,
            ],
            'lease_offer' => [
                'id' => $this->leaseQuote->leaseOffer->id,
                'term_months' => $this->leaseQuote->leaseOffer->term_months,
                'apr' => $this->leaseQuote->leaseOffer->apr,
                'down_payment' => $this->leaseQuote->leaseOffer->down_payment,
            ],
            'created_by' => [
                'id' => $this->user->id,
                'name' => $this->user->name,
                'email' => $this->user->email,
            ],
            'start_date' => $this->start_date->format('Y-m-d'),
            'end_date' => $this->end_date->format('Y-m-d'),
            'total_amount' => $this->total_amount,
        ];
    }
}
