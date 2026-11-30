<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

final class Review
{
    public static function forTutor(int $tutorId, int $limit = 3, int $offset = 0): array
    {
        return DB::all(
            "SELECT r.*, u.name AS student_name, u.avatar AS student_avatar
             FROM reviews r JOIN users u ON u.id = r.student_id
             WHERE r.tutor_id = ? AND NOT r.is_hidden
             ORDER BY r.created_at DESC LIMIT $limit OFFSET $offset",
            [$tutorId]
        );
    }

    /** [5 => n, 4 => n, ...] */
    public static function distribution(int $tutorId): array
    {
        $rows = DB::all('SELECT rating, count(*) AS n FROM reviews WHERE tutor_id = ? AND NOT is_hidden GROUP BY rating', [$tutorId]);
        $out = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        foreach ($rows as $r) {
            $out[(int) $r['rating']] = (int) $r['n'];
        }
        return $out;
    }

    public static function latestPublic(int $limit = 3): array
    {
        return DB::all(
            "SELECT r.*, u.name AS student_name, u.avatar AS student_avatar, t.name AS tutor_name, p.slug AS tutor_slug
             FROM reviews r JOIN users u ON u.id = r.student_id JOIN users t ON t.id = r.tutor_id
             JOIN tutor_profiles p ON p.user_id = r.tutor_id
             WHERE NOT r.is_hidden AND r.rating = 5 AND u.avatar IS NOT NULL AND length(r.body) BETWEEN 90 AND 200
             ORDER BY r.created_at DESC LIMIT $limit"
        );
    }

    public static function find(int $id): ?array
    {
        return DB::one('SELECT * FROM reviews WHERE id = ?', [$id]);
    }
}
