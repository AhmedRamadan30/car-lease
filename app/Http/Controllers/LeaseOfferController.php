<?php

namespace App\Http\Controllers;

use App\Http\Requests\Api\LeaseOffer\StoreLeaseOfferRequest;
use App\Http\Resources\LeaseOfferResource;
use App\Repositories\Interfaces\LeaseOfferRepositoryInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class LeaseOfferController extends Controller
{
    use ApiResponse;

    protected LeaseOfferRepositoryInterface $leaseOfferRepository;

    public function __construct(LeaseOfferRepositoryInterface $leaseOfferRepository)
    {
        $this->leaseOfferRepository = $leaseOfferRepository;
    }

    /**
     * Display a listing of lease offers.
     * Accessible by all authenticated users.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $page = $request->input('page', 1);

        // Check if user is customer to filter out unavailable offers
        $isCustomer = auth()->user()->role === 'customer';

        $cacheKey = 'lease_offers_list_'.$perPage.'_page_'.$page.'_customer_'.$isCustomer;

        $offers = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($perPage, $isCustomer) {
            return $this->leaseOfferRepository->getAll($perPage, $isCustomer);
        });

        return $this->returnDataWithPaginate($offers, 'Lease offers retrieved successfully', LeaseOfferResource::class);
    }

    /**
     * Store a newly created lease offer.
     * Only accessible by admin and sales users.
     */
    public function store(StoreLeaseOfferRequest $request): JsonResponse
    {
        $leaseOffer = $this->leaseOfferRepository->create($request->validated());

        // Clear lease offers list cache
        Cache::flush();

        return $this->successWithData(
            new LeaseOfferResource($leaseOffer),
            'Lease offer created successfully',
            201
        );
    }

    /**
     * Display the specified lease offer.
     * Accessible by all authenticated users.
     */
    public function show(int $id): JsonResponse
    {
        $cacheKey = 'lease_offer_'.$id;

        $leaseOffer = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($id) {
            return $this->leaseOfferRepository->findById($id);
        });

        if (! $leaseOffer) {
            return $this->error('Lease offer not found', 404);
        }

        // Check if user is customer and offer is unavailable
        if (auth()->user()->role === 'customer' && $leaseOffer->status === 'unavailable') {
            return $this->error('Lease offer not found', 404);
        }

        return $this->successWithData(
            new LeaseOfferResource($leaseOffer),
            'Lease offer retrieved successfully'
        );
    }
}
