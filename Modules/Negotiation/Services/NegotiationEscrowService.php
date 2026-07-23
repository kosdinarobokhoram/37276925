<?php

namespace Modules\Negotiation\Services;

use Modules\Negotiation\Models\Negotiation;

class NegotiationEscrowService
{
    public function startEscrowForNegotiation(Negotiation $negotiation): array
    {
        return [
            'negotiation_id' => $negotiation->id,
            'status' => 'pending_funding',
        ];
    }
}
