<?php

namespace Modules\Negotiation\Events;

use Modules\Negotiation\Models\NegotiationOffer;

class OfferAccepted
{
    public function __construct(public NegotiationOffer $offer)
    {
    }
}
