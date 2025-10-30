<?php

namespace App\Repositories\Interfaces;

use App\Models\LeaseOffer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface LeaseOfferRepositoryInterface
{
    /**
     * Get all lease offers with pagination
     */
    public function getAll(int $perPage = 15, bool $onlyAvailable = false): LengthAwarePaginator;

    /**
     * Get a lease offer by ID
     */
    public function findById(int $id): ?LeaseOffer;

    /**
     * Create a new lease offer
     */
    public function create(array $data): LeaseOffer;

    /**
     * Update a lease offer
     */
    public function update(int $id, array $data): ?LeaseOffer;

    /**
     * Delete a lease offer
     */
    public function delete(int $id): bool;

    /**
     * Update lease offer status
     */
    public function updateStatus(int $id, string $status): bool;
}
