<?php

namespace Modules\Negotiation\Services;

use Modules\Negotiation\Enums\NegotiationState;
use Modules\Negotiation\Models\Negotiation;
use Modules\Negotiation\Models\NegotiationOffer;
use Modules\Negotiation\Repositories\Interfaces\NegotiationHistoryRepositoryInterface;
use Modules\Negotiation\Repositories\Interfaces\NegotiationOfferRepositoryInterface;
use Modules\Negotiation\Repositories\Interfaces\NegotiationRepositoryInterface;
use Modules\Negotiation\Services\NegotiationStateService;

class NegotiationWorkflowService
{
    public function __construct(
        protected NegotiationRepositoryInterface $negotiationRepository,
        protected NegotiationOfferRepositoryInterface $offerRepository,
        protected NegotiationHistoryRepositoryInterface $historyRepository,
        protected NegotiationStateService $stateService,
    ) {
    }

    public function convertToOrder(Negotiation $negotiation, NegotiationOffer $offer, int $actorId): void
    {
        $this->stateService->transition($negotiation, NegotiationState::ConvertedToOrder);
        $negotiation->fill([
            'accepted_at' => now(),
            'selected_offer_id' => $offer->id,
            'order_id' => 0,
        ]);
        $negotiation->save();

        $this->historyRepository->log($negotiation->id, $actorId, 'negotiation_converted_to_order', ['offer_id' => $offer->id]);
    }
}
