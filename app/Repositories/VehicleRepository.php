<?php

namespace App\Repositories;

use App\Models\Vehicle;
use App\Repositories\Interfaces\VehicleRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class VehicleRepository implements VehicleRepositoryInterface
{
    /**
     * Get all vehicles with filtering and sorting
     */
    public function getAllWithFilters(array $filters = [], string $sortBy = 'id', string $sortOrder = 'asc', int $perPage = 15): LengthAwarePaginator
    {
        $query = Vehicle::query();

        // Filter by VIN
        if (isset($filters['vin']) && ! empty($filters['vin'])) {
            $query->where('vin', 'like', '%'.$filters['vin'].'%');
        }

        // Filter by make
        if (isset($filters['make']) && ! empty($filters['make'])) {
            $query->where('make', 'like', '%'.$filters['make'].'%');
        }

        // Filter by model
        if (isset($filters['model']) && ! empty($filters['model'])) {
            $query->where('model', 'like', '%'.$filters['model'].'%');
        }

        // Filter by year
        if (isset($filters['year']) && ! empty($filters['year'])) {
            $query->where('year', $filters['year']);
        }

        // Filter by year range
        if (isset($filters['year_from']) && ! empty($filters['year_from'])) {
            $query->where('year', '>=', $filters['year_from']);
        }

        if (isset($filters['year_to']) && ! empty($filters['year_to'])) {
            $query->where('year', '<=', $filters['year_to']);
        }

        // Filter by MSRP range
        if (isset($filters['msrp_min']) && ! empty($filters['msrp_min'])) {
            $query->where('msrp', '>=', $filters['msrp_min']);
        }

        if (isset($filters['msrp_max']) && ! empty($filters['msrp_max'])) {
            $query->where('msrp', '<=', $filters['msrp_max']);
        }

        // Filter by mileage range
        if (isset($filters['mileage_min']) && ! empty($filters['mileage_min'])) {
            $query->where('mileage', '>=', $filters['mileage_min']);
        }

        if (isset($filters['mileage_max']) && ! empty($filters['mileage_max'])) {
            $query->where('mileage', '<=', $filters['mileage_max']);
        }

        // Filter by availability
        if (isset($filters['available'])) {
            $query->where('available', filter_var($filters['available'], FILTER_VALIDATE_BOOLEAN));
        }

        // Sorting - validate sortBy to prevent SQL injection
        $allowedSortColumns = ['id', 'vin', 'make', 'model', 'year', 'msrp', 'mileage', 'available', 'created_at', 'updated_at'];

        if (in_array($sortBy, $allowedSortColumns)) {
            $sortOrder = strtolower($sortOrder) === 'desc' ? 'desc' : 'asc';
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('id', 'asc');
        }

        return $query->paginate($perPage);
    }

    /**
     * Get a vehicle by ID
     */
    public function findById(int $id): ?Vehicle
    {
        return Vehicle::find($id);
    }

    /**
     * Create a new vehicle
     */
    public function create(array $data): Vehicle
    {
        return Vehicle::create($data);
    }

    /**
     * Update a vehicle
     */
    public function update(int $id, array $data): ?Vehicle
    {
        $vehicle = $this->findById($id);

        if ($vehicle) {
            $vehicle->update($data);

            return $vehicle;
        }

        return null;
    }

    /**
     * Delete a vehicle
     */
    public function delete(int $id): bool
    {
        $vehicle = $this->findById($id);

        if ($vehicle) {
            return $vehicle->delete();
        }

        return false;
    }

    /**
     * Update vehicle availability
     */
    public function updateAvailability(int $id, bool $available): bool
    {
        $vehicle = $this->findById($id);

        if (! $vehicle) {
            return false;
        }

        return $vehicle->update(['available' => $available]);
    }
}
