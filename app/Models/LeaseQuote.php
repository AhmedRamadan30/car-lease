<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeaseQuote extends Model
{
    /** @use HasFactory<\Database\Factories\LeaseQuoteFactory> */
    use HasFactory;

    protected $fillable = [
        'lease_offer_id',
        'customer_id',
        'monthly_payment',
        'status',
    ];

    /**
     * Get the lease offer that owns the quote.
     */
    public function leaseOffer(): BelongsTo
    {
        return $this->belongsTo(LeaseOffer::class);
    }

    /**
     * Get the customer that owns the quote.
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the contract for this quote
     */
    public function contract()
    {
        return $this->hasOne(LeaseContract::class);
    }
}
