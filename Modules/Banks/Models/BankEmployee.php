<?php

namespace Modules\Banks\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankEmployee extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'uuid',
        'user_id',
        'bank_id',
        'position',
        'department',
        'employee_code',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
