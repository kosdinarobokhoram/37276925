<?php

namespace Modules\Negotiation\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Advertisements\Models\Advertisement;
use Modules\Negotiation\Enums\NegotiationStatus;

class Negotiation extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'negotiations';

    protected $fillable = [
        'uuid',
        'advertisement_id',
        'buyer_id',
        'seller_id',
        'conversation_id',
        'status',
        'started_at',
        'accepted_at',
        'cancelled_at',
        'expired_at',
        'closed_at',
        'selected_offer_id',
        'order_id',
    ];

    protected $casts = [
        'status' => NegotiationStatus::class,
        'started_at' => 'datetime',
        'accepted_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'expired_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function advertisement(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Advertisement::class, 'advertisement_id');
    }

    public function buyer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function offers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(NegotiationOffer::class, 'negotiation_id');
    }

    public function histories(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(NegotiationHistory::class, 'negotiation_id');
    }
}
