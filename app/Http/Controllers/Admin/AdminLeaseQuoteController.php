<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LeaseQuote\UpdateLeaseQuoteStatusRequest;
use App\Http\Resources\LeaseQuoteResource;
use App\Repositories\Interfaces\LeaseQuoteRepositoryInterface;
use App\Services\LeaseContractService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class AdminLeaseQuoteController extends Controller
{
    use ApiResponse;

    protected LeaseQuoteRepositoryInterface $quoteRepository;

    protected LeaseContractService $contractService;

    public function __construct(
        LeaseQuoteRepositoryInterface $quoteRepository,
        LeaseContractService $contractService
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->contractService = $contractService;
    }

    /**
     * Display all quotes
     */
    public function index(): JsonResponse
    {
        try {
            $quotes = $this->quoteRepository->getAllWithRelations();

            return $this->successWithData(
                LeaseQuoteResource::collection($quotes),
                'Quotes retrieved successfully.'
            );
        } catch (\Exception $e) {
            return $this->error(
                'Failed to retrieve quotes: '.$e->getMessage(),
                500
            );
        }
    }

    /**
     * Display the specified quote
     */
    public function show(int $id): JsonResponse
    {
        try {
            $quote = $this->quoteRepository->findWithRelations($id);

            if (! $quote) {
                return $this->error('Quote not found.', 404);
            }

            return $this->successWithData(
                new LeaseQuoteResource($quote),
                'Quote retrieved successfully.'
            );
        } catch (\Exception $e) {
            return $this->error(
                'Failed to retrieve quote: '.$e->getMessage(),
                500
            );
        }
    }

    /**
     * Update quote status and create contract if accepted
     */
    public function updateStatus(int $id, UpdateLeaseQuoteStatusRequest $request): JsonResponse
    {
        try {
            $quote = $this->quoteRepository->findWithRelations($id);

            if (! $quote) {
                return $this->error('Quote not found.', 404);
            }

            // Check if quote is still pending
            if ($quote->status !== 'pending') {
                return $this->error(
                    'Quote status is already '.$quote->status.' and cannot be changed.',
                    400
                );
            }

            $status = $request->status;

            // If accepting the quote, create a contract
            if ($status === 'accepted') {
                $result = $this->contractService->createFromQuote($id, auth()->id());

                if ($result['status']) {
                    return $this->successWithData(
                        [
                            'quote' => new LeaseQuoteResource($result['quote']),
                            'contract' => new \App\Http\Resources\LeaseContractResource($result['contract']),
                        ],
                        'Quote accepted and contract created successfully.'
                    );
                } else {
                    return $this->error($result['message']);
                }

            }

            // If rejecting, just update the status
            $updatedQuote = $this->quoteRepository->updateStatus($id, $status);

            return $this->successWithData(
                new LeaseQuoteResource($updatedQuote),
                'Quote status updated successfully.'
            );

        } catch (\Exception $e) {
            return $this->error(
                'Failed to update quote: '.$e->getMessage(),
                500
            );
        }
    }
}
