<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

final class StudentRequest
{
    public const FORMATS = [
        'any' => 'Tiešsaistē vai klātienē',
        'online' => 'Tiešsaistē',
        'in_person' => 'Klātienē',
        'at_student' => 'Pie skolēna mājās',
    ];

    public const TAGS = ['Steidzams', 'Eksāmens', 'Valsts CE', 'Iesācējs', 'Bizness / IT', 'Olimpiāde'];

    private const SELECT = "
        r.*, s.name AS subject, s.slug AS subject_slug, s.icon, s.color, lv.name AS level, c.name AS city,
        u.name AS student_name, u.avatar AS student_avatar,
        (SELECT count(*) FROM request_offers o WHERE o.request_id = r.id) AS offers_count
        FROM student_requests r
        JOIN subjects s ON s.id = r.subject_id
        JOIN users u ON u.id = r.student_id
        LEFT JOIN levels lv ON lv.id = r.level_id
        LEFT JOIN cities c ON c.id = r.city_id";

    public static function search(array $f): array
    {
        $where = ["r.status = 'open'"];
        $params = [];
        foreach (['subject_id', 'level_id', 'city_id'] as $k) {
            if (!empty($f[$k])) {
                $where[] = "r.$k = :$k";
                $params[$k] = (int) $f[$k];
            }
        }
        if (!empty($f['format']) && $f['format'] !== 'any') {
            $where[] = "(r.format = :format OR r.format = 'any')";
            $params['format'] = $f['format'];
        }
        if (!empty($f['budget'])) {
            $where[] = 'r.budget_max >= :budget';
            $params['budget'] = (float) $f['budget'];
        }
        $w = implode(' AND ', $where);
        $total = (int) DB::value("SELECT count(*) FROM student_requests r WHERE $w", $params);
        $limit = (int) ($f['limit'] ?? 12);
        $offset = (int) ($f['offset'] ?? 0);
        $items = DB::all("SELECT " . self::SELECT . " WHERE $w ORDER BY r.created_at DESC LIMIT $limit OFFSET $offset", $params);
        return ['items' => $items, 'total' => $total];
    }

    public static function find(int $id): ?array
    {
        return DB::one("SELECT " . self::SELECT . " WHERE r.id = ?", [$id]);
    }

    public static function forStudent(int $studentId): array
    {
        return DB::all("SELECT " . self::SELECT . " WHERE r.student_id = ? ORDER BY r.status, r.created_at DESC", [$studentId]);
    }

    public static function offers(int $requestId): array
    {
        return DB::all(
            "SELECT o.*, u.name AS tutor_name, u.avatar AS tutor_avatar, p.slug AS tutor_slug, p.avg_rating, p.reviews_count
             FROM request_offers o JOIN users u ON u.id = o.tutor_id LEFT JOIN tutor_profiles p ON p.user_id = o.tutor_id
             WHERE o.request_id = ? ORDER BY o.created_at DESC",
            [$requestId]
        );
    }

    public static function hasOffered(int $requestId, int $tutorId): bool
    {
        return (bool) DB::value('SELECT 1 FROM request_offers WHERE request_id = ? AND tutor_id = ?', [$requestId, $tutorId]);
    }

    /** Pieprasījumi, uz kuriem skolotājs jau atsaucies (id saraksts) */
    public static function offeredIds(int $tutorId): array
    {
        return array_map('intval', array_column(DB::all('SELECT request_id FROM request_offers WHERE tutor_id = ?', [$tutorId]), 'request_id'));
    }

    /** Atbilstošie atvērtie pieprasījumi skolotāja priekšmetiem */
    public static function matchingForTutor(int $tutorId, int $limit = 5): array
    {
        return DB::all("SELECT " . self::SELECT . "
            WHERE r.status = 'open' AND r.subject_id IN (SELECT subject_id FROM listings WHERE tutor_id = :t AND status = 'active')
              AND NOT EXISTS (SELECT 1 FROM request_offers o WHERE o.request_id = r.id AND o.tutor_id = :t)
            ORDER BY r.created_at DESC LIMIT $limit", ['t' => $tutorId]);
    }

    public static function stats(): array
    {
        return DB::one("SELECT count(*) AS open, round(avg(budget_max)) AS avg_budget FROM student_requests WHERE status = 'open'") ?? [];
    }
}
