<?php

namespace Modules\Advertisements\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Advertisements\Repositories\Interfaces\AdvertisementRepositoryInterface;
use Modules\Advertisements\Models\Advertisement;

class AdvertisementRecommendationService
{
    public function __construct(protected AdvertisementRepositoryInterface $repo)
    {
    }

    /**
     * Recommend advertisements for a user based on weighted scoring and cache the results.
     */
    public function recommendForUser(int $userId, array $params = []): Collection
    {
        $config = config('advertisements.recommendation');
        $ttl = $config['ttl_minutes'] ?? 60;
        $weights = $config['weights'] ?? [];
        $max = $config['max_scan'] ?? 1000;
        $limit = $config['limit'] ?? 50;

        $globalVersion = Cache::get('advertisements:recommendations:version', 1);
        $userVersion = Cache::get("advertisements:recommendations:user_version:{$userId}", 1);
        $cacheKey = "advertisements:recommendations:version:{$globalVersion}:user_version:{$userVersion}:user:{$userId}";

        return Cache::remember($cacheKey, now()->addMinutes($ttl), function () use ($weights, $max, $limit) {
            $query = Advertisement::query()->where('status', 'Published')->whereNull('deleted_at')->where('visibility', 'Public')->limit($max);
            $ads = $query->with('user')->get();

            $scored = $ads->map(function ($a) use ($weights) {
                $views = $a->views_count ?? (Schema::hasTable('advertisement_views') ? DB::table('advertisement_views')->where('advertisement_id', $a->id)->count() : 0);
                $favorites = $a->favorites_count ?? (Schema::hasTable('advertisement_favorites') ? DB::table('advertisement_favorites')->where('advertisement_uuid', $a->uuid)->count() : 0);
                $negotiations = Schema::hasTable('negotiations') ? DB::table('negotiations')->where('advertisement_id', $a->id)->count() : 0;
                $orders = Schema::hasTable('orders') ? DB::table('orders')->where('advertisement_id', $a->id)->count() : 0;
                $ageDays = $a->created_at ? now()->diffInDays($a->created_at) : 0;
                $sellerRating = $a->user && isset($a->user->rating) ? (float) $a->user->rating : (Schema::hasTable('users') ? (float) DB::table('users')->where('id', $a->user_id)->value('rating') : 0.0);

                // scoring formula: weighted sum with log for views
                $score = 0.0;
                $score += ($weights['views'] ?? 0.0) * log(1 + $views);
                $score += ($weights['favorites'] ?? 0.0) * $favorites;
                $score += ($weights['negotiations'] ?? 0.0) * $negotiations;
                $score += ($weights['orders'] ?? 0.0) * $orders;
                $score += ($weights['age'] ?? 0.0) * (1 / (1 + $ageDays));
                $score += ($weights['seller_rating'] ?? 0.0) * $sellerRating;

                $a->score = $score;
                return $a;
            });

            return $scored->sortByDesc('score')->values()->take($limit);
        });
    }

    public function invalidateUserCache(int $userId): void
    {
        $userKey = "advertisements:recommendations:user_version:{$userId}";
        if (! Cache::has($userKey)) {
            Cache::forever($userKey, 1);
        }
        Cache::increment($userKey);
    }

    /**
     * Recommend advertisements similar to a given advertisement id/uuid
     */
    public function recommendSimilar(Advertisement|int|string $ad, int $limit = 20): Collection
    {
        $base = $ad instanceof Advertisement ? $ad : Advertisement::query()->where('uuid', $ad)->firstOrFail();

        $query = Advertisement::query()->where('status', 'Published')
            ->where('id', '!=', $base->id)
            ->where(function ($q) use ($base) {
                $q->where('bank_id', $base->bank_id)
                  ->orWhere('loan_plan_id', $base->loan_plan_id)
                  ->orWhere('province_id', $base->province_id)
                  ->orWhere('city_id', $base->city_id);
            })
            ->orderByRaw('priority desc, created_at desc')
            ->limit($limit);

        return $query->get();
    }
}
