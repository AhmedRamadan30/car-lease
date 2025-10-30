<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaseOffer extends Model
{
    /** @use HasFactory<\Database\Factories\LeaseOfferFactory> */
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'user_id',
        'term_months',
        'apr',
        'down_payment',
        'acquisition_fee',
        'residual_value',
        'mileage_limit',
        'status',
    ];

    protected $casts = [
        'term_months' => 'integer',
        'apr' => 'float',
        'down_payment' => 'float',
        'acquisition_fee' => 'float',
        'residual_value' => 'float',
        'mileage_limit' => 'integer',
    ];

    /**
     * Summary of vehicle
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<Vehicle, LeaseOffer>
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Summary of user
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, LeaseOffer>
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Summary of quotes
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<LeaseQuote, LeaseOffer>
     */
    public function quotes()
    {
        return $this->hasMany(LeaseQuote::class);
    }
}
