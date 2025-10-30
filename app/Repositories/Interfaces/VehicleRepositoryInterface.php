<?php

namespace App\Repositories\Interfaces;

use App\Models\Vehicle;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface VehicleRepositoryInterface
{
    /**
     * Get all vehicles with filtering and sorting
     */
    public function getAllWithFilters(array $filters = [], string $sortBy = 'id', string $sortOrder = 'asc', int $perPage = 15): LengthAwarePaginator;

    /**
     * Get a vehicle by ID
     */
    public function findById(int $id): ?Vehicle;

    /**
     * Create a new vehicle
     */
    public function create(array $data): Vehicle;

    /**
     * Update a vehicle
     */
    public function update(int $id, array $data): ?Vehicle;

    /**
     * Delete a vehicle
     */
    public function delete(int $id): bool;

    /**
     * Update vehicle availability
     */
    public function updateAvailability(int $id, bool $available): bool;
}
