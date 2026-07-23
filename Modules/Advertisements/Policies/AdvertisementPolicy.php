<?php

namespace Modules\Advertisements\Policies;

use App\Models\User;
use Modules\Advertisements\Models\Advertisement;

class AdvertisementPolicy
{
    public function view(User $user, Advertisement $advertisement): bool
    {
        if ($user->hasRole('Admin') || $user->hasRole('Super Admin')) {
            return true;
        }

        return $advertisement->user_id === $user->id;
    }

    public function submit(User $user, Advertisement $advertisement): bool
    {
        $status = $advertisement->state ?? $advertisement->status;
        if ($status instanceof \BackedEnum) {
            $status = $status->value;
        }

        return $advertisement->user_id === $user->id && $status === 'Draft';
    }

    public function approve(User $user, Advertisement $advertisement): bool
    {
        return $user->hasRole('Operator') || $user->hasRole('Senior Operator') || $user->hasRole('Admin');
    }

    public function reject(User $user, Advertisement $advertisement): bool
    {
        return $this->approve($user, $advertisement);
    }
}
