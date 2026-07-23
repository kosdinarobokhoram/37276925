<?php

namespace Modules\Negotiation\Events;

use Modules\Negotiation\Models\Negotiation;

class NegotiationConvertedToOrder
{
    public function __construct(public Negotiation $negotiation)
    {
    }
}
