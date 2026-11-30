<?php
declare(strict_types=1);

namespace App\Core;

final class RateLimiter
{
    /** Atgriež true, ja limits pārsniegts. */
    public static function tooMany(string $key, int $max, int $decaySeconds): bool
    {
        $row = Database::one('SELECT hits, reset_at FROM rate_limits WHERE key = ? AND reset_at > now()', [$key]);
        return $row && (int) $row['hits'] >= $max;
    }

    public static function hit(string $key, int $decaySeconds): void
    {
        Database::query(
            "INSERT INTO rate_limits (key, hits, reset_at) VALUES (?, 1, now() + make_interval(secs => ?))
             ON CONFLICT (key) DO UPDATE SET
               hits = CASE WHEN rate_limits.reset_at < now() THEN 1 ELSE rate_limits.hits + 1 END,
               reset_at = CASE WHEN rate_limits.reset_at < now() THEN EXCLUDED.reset_at ELSE rate_limits.reset_at END",
            [$key, $decaySeconds]
        );
    }

    public static function clear(string $key): void
    {
        Database::query('DELETE FROM rate_limits WHERE key = ?', [$key]);
    }
}
