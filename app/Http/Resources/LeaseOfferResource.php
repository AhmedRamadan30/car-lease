<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LeaseOfferResource extends JsonResource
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
            'vehicle_id' => $this->vehicle_id,
            'user_id' => $this->user_id,
            'term_months' => $this->term_months,
            'apr' => $this->apr,
            'down_payment' => $this->down_payment,
            'acquisition_fee' => $this->acquisition_fee,
            'residual_value' => $this->residual_value,
            'mileage_limit' => $this->mileage_limit,

            // Relationships
            'vehicle' => $this->whenLoaded('vehicle', function () {
                return [
                    'id' => $this->vehicle->id,
                    'make' => $this->vehicle->make,
                    'model' => $this->vehicle->model,
                    'year' => $this->vehicle->year,
                    'msrp' => $this->vehicle->msrp,
                ];
            }),
            'quotes_count' => $this->whenLoaded('quotes', function () {
                return $this->quotes->count();
            }),
        ];
    }
}
