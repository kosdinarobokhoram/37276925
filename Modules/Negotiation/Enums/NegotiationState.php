<?php

namespace Modules\Negotiation\Enums;

enum NegotiationState: string
{
    case Draft = 'Draft';
    case Pending = 'Pending';
    case Active = 'Active';
    case WaitingBuyer = 'WaitingBuyer';
    case WaitingSeller = 'WaitingSeller';
    case Accepted = 'Accepted';
    case Rejected = 'Rejected';
    case Cancelled = 'Cancelled';
    case Expired = 'Expired';
    case ConvertedToOrder = 'ConvertedToOrder';
    case Closed = 'Closed';
}
