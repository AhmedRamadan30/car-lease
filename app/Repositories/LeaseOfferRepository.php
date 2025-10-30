<?php

namespace App\Repositories;

use App\Models\LeaseOffer;
use App\Repositories\Interfaces\LeaseOfferRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class LeaseOfferRepository implements LeaseOfferRepositoryInterface
{
    /**
     * Get all lease offers with pagination
     */
    public function getAll(int $perPage = 15, bool $onlyAvailable = false): LengthAwarePaginator
    {
        $query = LeaseOffer::with(['vehicle:id,make,model,year,msrp', 'user:id,name,email', 'quotes'])
            ->latest();

        if ($onlyAvailable) {
            $query->where('status', '!=', 'unavailable');
        }

        return $query->paginate($perPage);
    }

    /**
     * Get a lease offer by ID
     */
    public function findById(int $id): ?LeaseOffer
    {
        return LeaseOffer::with(['vehicle:id,make,model,year,msrp', 'user:id,name,email', 'quotes'])
            ->find($id);
    }

    /**
     * Create a new lease offer
     */
    public function create(array $data): LeaseOffer
    {
        $data['user_id'] = auth()->id();
        $leaseOffer = LeaseOffer::create($data);

        // Load relationships
        $leaseOffer->load(['vehicle:id,make,model,year,msrp', 'user:id,name,email']);

        return $leaseOffer;
    }

    /**
     * Update a lease offer
     */
    public function update(int $id, array $data): ?LeaseOffer
    {
        $leaseOffer = LeaseOffer::find($id);

        if (! $leaseOffer) {
            return null;
        }

        $leaseOffer->update($data);
        $leaseOffer->load(['vehicle:id,make,model,year,msrp', 'user:id,name,email']);

        return $leaseOffer;
    }

    /**
     * Delete a lease offer
     */
    public function delete(int $id): bool
    {
        $leaseOffer = LeaseOffer::find($id);

        if (! $leaseOffer) {
            return false;
        }

        return $leaseOffer->delete();
    }

    /**
     * Update lease offer status
     */
    public function updateStatus(int $id, string $status): bool
    {
        $leaseOffer = LeaseOffer::find($id);

        if (! $leaseOffer) {
            return false;
        }

        $leaseOffer->status = $status;

        return $leaseOffer->save();
    }
}
