<?php

namespace App\Repositories;

use App\Models\LeaseQuote;
use App\Repositories\Interfaces\LeaseQuoteRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LeaseQuoteRepository implements LeaseQuoteRepositoryInterface
{
    /**
     * Get all quotes with relationships (avoid N+1)
     */
    public function getAllWithRelations(): Collection
    {
        return LeaseQuote::with([
            'leaseOffer.vehicle',
            'customer',
        ])->latest()->get();
    }

    /**
     * Find quote by ID with relationships (avoid N+1)
     */
    public function findWithRelations(int $id): ?LeaseQuote
    {
        return LeaseQuote::with([
            'leaseOffer.vehicle',
            'customer',
        ])->find($id);
    }

    /**
     * Update quote status
     */
    public function updateStatus(int $id, string $status): ?LeaseQuote
    {
        $quote = $this->findWithRelations($id);

        if ($quote) {
            $quote->update(['status' => $status]);

            return $quote->fresh(['leaseOffer.vehicle', 'customer']);
        }

        return null;
    }

    /**
     * Get customer quotes with relationships (avoid N+1)
     */
    public function getCustomerQuotes(int $customerId): Collection
    {
        return LeaseQuote::with([
            'leaseOffer.vehicle',
            'customer',
        ])->where('customer_id', $customerId)
            ->latest()
            ->get();
    }
}
