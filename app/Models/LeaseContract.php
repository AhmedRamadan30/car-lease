<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaseContract extends Model
{
    /** @use HasFactory<\Database\Factories\LeaseContractFactory> */
    use HasFactory;

    protected $fillable = [
        'lease_quote_id',
        'user_id',
        'customer_id',
        'start_date',
        'end_date',
        'total_amount',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_amount' => 'float',
    ];

    /**
     * Summary of leaseQuote
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<LeaseQuote, LeaseContract>
     */
    public function leaseQuote()
    {
        return $this->belongsTo(LeaseQuote::class);
    }

    /**
     * Get the user (admin/sales) who created the contract
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<User, LeaseContract>
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the contract for a quote
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne<LeaseContract, LeaseQuote>
     */
    public function contract()
    {
        return $this->hasOne(LeaseContract::class);
    }
}
