<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    /** @use HasFactory<\Database\Factories\VehicleFactory> */
    use HasFactory;

    protected $fillable = [
        'vin',
        'make',
        'model',
        'year',
        'msrp',
        'tax_rate',
        'mileage',
        'available',
    ];

    protected $casts = [
        'year' => 'integer',
        'msrp' => 'float',
        'tax_rate' => 'float',
        'mileage' => 'integer',
        'available' => 'boolean',
    ];

    /**
     * Summary of offers
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<LeaseOffer, Vehicle>
     */
    public function offers()
    {
        return $this->hasMany(LeaseOffer::class);
    }
}
