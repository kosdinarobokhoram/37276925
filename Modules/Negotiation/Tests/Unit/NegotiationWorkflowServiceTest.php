<?php

namespace Modules\Negotiation\Tests\Unit;

use Modules\Negotiation\Enums\NegotiationStatus;
use Modules\Negotiation\Models\Negotiation;
use Modules\Negotiation\Models\NegotiationOffer;
use Modules\Negotiation\Services\NegotiationWorkflowService;
use Tests\TestCase;

class NegotiationWorkflowServiceTest extends TestCase
{
    public function test_convert_to_order_sets_negotiation_to_converted_state(): void
    {
        $negotiation = new Negotiation();
        $negotiation->forceFill(['id' => 1, 'status' => NegotiationStatus::Active]);
        $offer = new NegotiationOffer();
        $offer->forceFill(['id' => 5]);

        $service = new NegotiationWorkflowService(
            app(\Modules\Negotiation\Repositories\Interfaces\NegotiationRepositoryInterface::class),
            app(\Modules\Negotiation\Repositories\Interfaces\NegotiationOfferRepositoryInterface::class),
            app(\Modules\Negotiation\Repositories\Interfaces\NegotiationHistoryRepositoryInterface::class),
        );

        $service->convertToOrder($negotiation, $offer, 1);

        $this->assertSame(NegotiationStatus::ConvertedToOrder, $negotiation->status);
    }
}
