<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\LeaseContractResource;
use App\Services\LeaseContractService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AdminLeaseContractController extends Controller
{
    use ApiResponse;

    protected LeaseContractService $contractService;

    public function __construct(LeaseContractService $contractService)
    {
        $this->contractService = $contractService;
    }

    /**
     * Display all contracts
     */
    public function index(): JsonResponse
    {
        try {
            $contracts = $this->contractService->getAllContracts();

            return $this->successWithData(
                LeaseContractResource::collection($contracts),
                'Contracts retrieved successfully.'
            );
        } catch (\Exception $e) {
            return $this->error(
                'Failed to retrieve contracts: '.$e->getMessage(),
                500
            );
        }
    }

    /**
     * Display the specified contract
     */
    public function show(int $id): JsonResponse
    {
        try {
            $contract = $this->contractService->getContractById($id);

            if (! $contract) {
                return $this->error('Contract not found.', 404);
            }

            return $this->successWithData(
                new LeaseContractResource($contract),
                'Contract retrieved successfully.'
            );
        } catch (\Exception $e) {
            return $this->error(
                'Failed to retrieve contract: '.$e->getMessage(),
                500
            );
        }
    }
}
