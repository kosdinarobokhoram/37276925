<?php

namespace Modules\Advertisements\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Modules\Advertisements\Models\Advertisement;

class AdvertisementLimit
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $limit = Config::get('advertisements.limit', 10);

        $count = Advertisement::query()->where('user_id', $user->id)->whereNull('archived_at')->count();

        if ($count >= $limit) {
            return response()->json(['success' => false, 'message' => 'Advertisement limit reached.'], 403);
        }

        return $next($request);
    }
}
