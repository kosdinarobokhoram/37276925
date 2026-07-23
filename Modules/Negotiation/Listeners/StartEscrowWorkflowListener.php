<?php

namespace Modules\Negotiation\Listeners;

use Modules\Negotiation\Events\OfferAccepted;
use Modules\Negotiation\Services\NegotiationEscrowService;

class StartEscrowWorkflowListener
{
    public function __construct(protected NegotiationEscrowService $escrowService)
    {
    }

    public function handle(OfferAccepted $event): void
    {
        $this->escrowService->startEscrowForNegotiation($event->offer->negotiation);
    }
}
