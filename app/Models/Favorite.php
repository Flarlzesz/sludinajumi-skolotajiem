<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

final class Favorite
{
    private static ?array $ids = null;

    /** Ielogotā lietotāja izlases skolotāju id (kešots) */
    public static function ids(?int $userId): array
    {
        if (!$userId) {
            return [];
        }
        return self::$ids ??= array_map('intval', array_column(DB::all('SELECT tutor_id FROM favorites WHERE user_id = ?', [$userId]), 'tutor_id'));
    }

    public static function toggle(int $userId, int $tutorId): bool
    {
        $deleted = DB::query('DELETE FROM favorites WHERE user_id = ? AND tutor_id = ?', [$userId, $tutorId])->rowCount();
        if ($deleted) {
            return false;
        }
        DB::query('INSERT INTO favorites (user_id, tutor_id) VALUES (?, ?) ON CONFLICT DO NOTHING', [$userId, $tutorId]);
        return true;
    }

    public static function tutors(int $userId): array
    {
        $rows = DB::all(
            "SELECT u.id, u.name, u.avatar, c.name AS city, p.slug, p.headline, p.area_label, p.languages, p.teaches_online,
                    p.teaches_in_person, p.teaches_at_student, p.offers_trial, p.is_verified, p.is_featured, p.avg_rating,
                    p.reviews_count, p.lessons_count, p.response_minutes, p.experience_years, p.created_at
             FROM favorites f JOIN users u ON u.id = f.tutor_id JOIN tutor_profiles p ON p.user_id = u.id
             LEFT JOIN cities c ON c.id = u.city_id
             WHERE f.user_id = ? AND p.status = 'active' ORDER BY f.created_at DESC",
            [$userId]
        );
        return Tutor::hydrate($rows);
    }
}
