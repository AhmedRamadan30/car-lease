<?php

namespace App\Repositories;

use App\Models\LeaseContract;
use App\Repositories\Interfaces\LeaseContractRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class LeaseContractRepository implements LeaseContractRepositoryInterface
{
    /**
     * Get all contracts with relationships (avoid N+1)
     */
    public function getAllWithRelations(): Collection
    {
        return LeaseContract::with([
            'leaseQuote.leaseOffer.vehicle',
            'leaseQuote.customer',
            'user',
        ])->latest()->get();
    }

    /**
     * Find contract by ID with relationships (avoid N+1)
     */
    public function findWithRelations(int $id): ?LeaseContract
    {
        return LeaseContract::with([
            'leaseQuote.leaseOffer.vehicle',
            'leaseQuote.customer',
            'user',
        ])->find($id);
    }

    /**
     * Create contract from quote
     */
    public function create(array $data): LeaseContract
    {
        $contract = LeaseContract::create($data);

        // Load relationships to avoid N+1
        return $contract->load([
            'leaseQuote.leaseOffer.vehicle',
            'leaseQuote.customer',
            'user',
        ]);
    }
}
