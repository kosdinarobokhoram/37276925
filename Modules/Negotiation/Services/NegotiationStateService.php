<?php

namespace Modules\Negotiation\Services;

use Modules\Negotiation\Enums\NegotiationState;
use Modules\Negotiation\Models\Negotiation;

class NegotiationStateService
{
    public function transition(Negotiation $negotiation, NegotiationState $state): Negotiation
    {
        $allowed = match ($negotiation->status) {
            NegotiationState::Draft => [NegotiationState::Pending, NegotiationState::Cancelled],
            NegotiationState::Pending => [NegotiationState::Active, NegotiationState::Cancelled, NegotiationState::Expired],
            NegotiationState::Active => [NegotiationState::WaitingBuyer, NegotiationState::WaitingSeller, NegotiationState::Cancelled, NegotiationState::Accepted],
            NegotiationState::WaitingBuyer => [NegotiationState::WaitingSeller, NegotiationState::Cancelled, NegotiationState::Accepted],
            NegotiationState::WaitingSeller => [NegotiationState::WaitingBuyer, NegotiationState::Cancelled, NegotiationState::Accepted],
            NegotiationState::Accepted => [NegotiationState::ConvertedToOrder, NegotiationState::Closed],
            default => []
        };

        if (! in_array($state, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid negotiation state transition.');
        }

        $negotiation->fill(['status' => $state]);
        $negotiation->save();

        return $negotiation;
    }
}
