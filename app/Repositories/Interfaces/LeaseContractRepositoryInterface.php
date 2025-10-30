<?php

namespace App\Repositories\Interfaces;

use App\Models\LeaseContract;
use Illuminate\Database\Eloquent\Collection;

interface LeaseContractRepositoryInterface
{
    /**
     * Get all contracts with relationships
     */
    public function getAllWithRelations(): Collection;

    /**
     * Find contract by ID with relationships
     */
    public function findWithRelations(int $id): ?LeaseContract;

    /**
     * Create contract from quote
     */
    public function create(array $data): LeaseContract;
}
