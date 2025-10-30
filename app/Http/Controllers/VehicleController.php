<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\Vehicle\StoreVehicleRequest;
use App\Http\Requests\Api\Vehicle\UpdateVehicleRequest;
use App\Http\Resources\VehicleResource;
use App\Repositories\Interfaces\VehicleRepositoryInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class VehicleController extends Controller
{
    use ApiResponse;

    protected VehicleRepositoryInterface $vehicleRepository;

    public function __construct(VehicleRepositoryInterface $vehicleRepository)
    {
        $this->vehicleRepository = $vehicleRepository;
    }

    /**
     * Display a listing of vehicles with filters and sorting
     */
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only([
            'vin',
            'make',
            'model',
            'year',
            'year_from',
            'year_to',
            'msrp_min',
            'msrp_max',
            'mileage_min',
            'mileage_max',
            'available',
        ]);

        $sortBy = $request->input('sort_by', 'id');
        $sortOrder = $request->input('sort_order', 'asc');
        $perPage = $request->input('per_page', 15);

        // Create cache key based on filters and sorting
        $cacheKey = 'vehicles_list_'.md5(json_encode([
            'filters' => $filters,
            'sort_by' => $sortBy,
            'sort_order' => $sortOrder,
            'per_page' => $perPage,
            'page' => $request->input('page', 1),
        ]));

        $vehicles = Cache::remember($cacheKey, now()->addMinutes(60), function () use ($filters, $sortBy, $sortOrder, $perPage) {
            return $this->vehicleRepository->getAllWithFilters($filters, $sortBy, $sortOrder, $perPage);
        });

        return $this->returnDataWithPaginate($vehicles, 'Vehicles retrieved successfully', VehicleResource::class);
    }

    /**
     * Store a newly created vehicle
     */
    public function store(StoreVehicleRequest $request): JsonResponse
    {
        $vehicle = $this->vehicleRepository->create($request->validated());

        // Clear all vehicles list cache
        Cache::flush();

        return $this->successWithData(new VehicleResource($vehicle), 'Vehicle created successfully', 201);
    }

    /**
     * Display the specified vehicle
     */
    public function show(int $id): JsonResponse
    {
        $cacheKey = 'vehicle_'.$id;

        $vehicle = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($id) {
            return $this->vehicleRepository->findById($id);
        });

        if (! $vehicle) {
            return $this->error('Vehicle not found', 404);
        }

        return $this->successWithData(new VehicleResource($vehicle), 'Vehicle retrieved successfully');
    }

    /**
     * Update the specified vehicle
     */
    public function update(UpdateVehicleRequest $request, int $id): JsonResponse
    {
        $vehicle = $this->vehicleRepository->update($id, $request->validated());

        if (! $vehicle) {
            return $this->error('Vehicle not found', 404);
        }

        // Clear cache for this vehicle and list cache
        Cache::forget('vehicle_'.$id);
        Cache::flush(); // Clear all vehicles list cache with different filters

        return $this->successWithData(new VehicleResource($vehicle), 'Vehicle updated successfully');
    }

    /**
     * Remove the specified vehicle
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->vehicleRepository->delete($id);

        if (! $deleted) {
            return $this->error('Vehicle not found', 404);
        }

        // Clear cache for this vehicle and list cache
        Cache::forget('vehicle_'.$id);
        Cache::flush();

        return $this->success('Vehicle deleted successfully');
    }
}
