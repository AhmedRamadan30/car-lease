<?php

namespace App\Repositories\Interfaces;

use App\Models\LeaseQuote;
use Illuminate\Database\Eloquent\Collection;

interface LeaseQuoteRepositoryInterface
{
    /**
     * Get all quotes with relationships
     */
    public function getAllWithRelations(): Collection;

    /**
     * Find quote by ID with relationships
     */
    public function findWithRelations(int $id): ?LeaseQuote;

    /**
     * Update quote status
     */
    public function updateStatus(int $id, string $status): ?LeaseQuote;

    /**
     * Get customer quotes
     */
    public function getCustomerQuotes(int $customerId): Collection;
}
