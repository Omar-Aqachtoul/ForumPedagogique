<?php

namespace App\Support;

use Illuminate\Support\Facades\RateLimiter;

class PostThrottle
{
    public const MAX_PER_MINUTE = 10;

    /**
     * Renvoie le nombre de secondes à attendre si la limite est atteinte, sinon null.
     */
    public static function hit(int $userId): ?int
    {
        $key = "forum-post:{$userId}";

        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_MINUTE)) {
            return RateLimiter::availableIn($key);
        }

        RateLimiter::hit($key, 60);

        return null;
    }
}
