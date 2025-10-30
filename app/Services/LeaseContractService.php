<?php

namespace App\Services;

use App\Repositories\Interfaces\LeaseContractRepositoryInterface;
use App\Repositories\Interfaces\LeaseOfferRepositoryInterface;
use App\Repositories\Interfaces\LeaseQuoteRepositoryInterface;
use App\Repositories\Interfaces\VehicleRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LeaseContractService
{
    protected LeaseContractRepositoryInterface $contractRepository;

    protected LeaseQuoteRepositoryInterface $quoteRepository;

    protected LeaseOfferRepositoryInterface $offerRepository;

    protected VehicleRepositoryInterface $vehicleRepository;

    public function __construct(
        LeaseContractRepositoryInterface $contractRepository,
        LeaseQuoteRepositoryInterface $quoteRepository,
        LeaseOfferRepositoryInterface $offerRepository,
        VehicleRepositoryInterface $vehicleRepository
    ) {
        $this->contractRepository = $contractRepository;
        $this->quoteRepository = $quoteRepository;
        $this->offerRepository = $offerRepository;
        $this->vehicleRepository = $vehicleRepository;
    }

    /**
     * Create contract from accepted quote
     *
     * @param  int  $userId  (admin/sales user who is creating the contract)
     */
    public function createFromQuote(int $quoteId, int $userId): array
    {
        $quote = $this->quoteRepository->findWithRelations($quoteId);

        if (! $quote) {
            return ['status' => false, 'message' => 'Quote not found.'];
        }

        // Check if quote is already accepted
        if ($quote->status !== 'pending') {
            return ['status' => false, 'message' => 'Quote must be in pending status to create a contract.'];
        }

        // Get term months from the offer
        $termMonths = $quote->leaseOffer->term_months;

        // Calculate start and end dates
        $startDate = Carbon::now();
        $endDate = Carbon::now()->addMonths($termMonths);

        // Calculate total amount
        $totalAmount = $quote->monthly_payment * $termMonths;

        DB::beginTransaction();
        // Create the contract
        $contract = $this->contractRepository->create([
            'lease_quote_id' => $quote->id,
            'user_id' => $userId,
            'customer_id' => $quote->customer_id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_amount' => $totalAmount,
        ]);

        // Update Offer status to 'unavailable'
        $this->offerRepository->updateStatus($quote->leaseOffer->id, 'unavailable');

        // Update vehicle availability to false
        $this->vehicleRepository->updateAvailability($quote->leaseOffer->vehicle->id, 0);

        // Update quote status to accepted
        $this->quoteRepository->updateStatus($quoteId, 'accepted');
        DB::commit();

        return [
            'status' => true,
            'contract' => $contract,
            'quote' => $quote->fresh(['leaseOffer.vehicle', 'customer']),
        ];
    }

    /**
     * Get all contracts
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllContracts()
    {
        return $this->contractRepository->getAllWithRelations();
    }

    /**
     * Get contract by ID
     *
     * @return \App\Models\LeaseContract|null
     */
    public function getContractById(int $id)
    {
        return $this->contractRepository->findWithRelations($id);
    }
}
