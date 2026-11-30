<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

final class Tutor
{
    public const SORTS = [
        'atbilstosakie' => 'Atbilstošākie',
        'cena' => 'Zemākā cena',
        'vertejums' => 'Augstākais vērtējums',
        'atsauksmes' => 'Visvairāk atsauksmju',
        'jaunakie' => 'Jaunākie',
    ];

    public const TIME_BLOCKS = [
        'rits' => ['Rīts', '06:00', '12:00'],
        'diena' => ['Diena', '12:00', '17:00'],
        'vakars' => ['Vakars', '17:00', '23:00'],
    ];

    private const BASE_SELECT = "
        u.id, u.name, u.avatar, c.name AS city, c.slug AS city_slug, c.lat, c.lng,
        p.slug, p.headline, p.bio, p.area_label, p.languages, p.teaches_online, p.teaches_in_person, p.teaches_at_student,
        p.offers_trial, p.is_verified, p.is_featured, p.avg_rating, p.reviews_count, p.lessons_count,
        p.response_minutes, p.experience_years, p.created_at";

    /**
     * Meklēšana ar filtriem. Atgriež ['items' => [...], 'total' => N].
     * $f: subject_id, level_id, city_id, online_only, formats[], price_min, price_max, rating,
     *     languages[], days[], times[], verified, trial, q, sort, limit, offset
     */
    public static function search(array $f): array
    {
        $params = [];
        $listingWhere = ["l.tutor_id = p.user_id", "l.status = 'active'"];
        $where = ["p.status = 'active'"];

        if (!empty($f['subject_id'])) {
            $listingWhere[] = 'l.subject_id = :subject_id';
            $params['subject_id'] = (int) $f['subject_id'];
        }
        if (!empty($f['level_id'])) {
            $listingWhere[] = 'EXISTS (SELECT 1 FROM listing_levels ll WHERE ll.listing_id = l.id AND ll.level_id = :level_id)';
            $params['level_id'] = (int) $f['level_id'];
        }
        if (!empty($f['city_id'])) {
            $where[] = 'u.city_id = :city_id';
            $params['city_id'] = (int) $f['city_id'];
        }
        if (!empty($f['online_only'])) {
            $where[] = 'p.teaches_online';
        }
        $formatCols = ['online' => 'p.teaches_online', 'in_person' => 'p.teaches_in_person', 'at_student' => 'p.teaches_at_student'];
        $formats = array_values(array_intersect_key($formatCols, array_flip($f['formats'] ?? [])));
        if ($formats) {
            $where[] = '(' . implode(' OR ', $formats) . ')';
        }
        if (isset($f['price_min']) && $f['price_min'] !== null) {
            $where[] = 'm.min_price >= :price_min';
            $params['price_min'] = (float) $f['price_min'];
        }
        if (isset($f['price_max']) && $f['price_max'] !== null) {
            $where[] = 'm.min_price <= :price_max';
            $params['price_max'] = (float) $f['price_max'];
        }
        if (!empty($f['rating'])) {
            $where[] = 'p.avg_rating >= :rating';
            $params['rating'] = (float) $f['rating'];
        }
        if (!empty($f['languages'])) {
            $ph = [];
            foreach (array_values($f['languages']) as $i => $lang) {
                $ph[] = ":lang$i";
                $params["lang$i"] = (string) $lang;
            }
            $where[] = 'p.languages && ARRAY[' . implode(',', $ph) . ']::text[]';
        }
        if (!empty($f['days']) || !empty($f['times'])) {
            $cond = ['a.tutor_id = p.user_id'];
            if (!empty($f['days'])) {
                $days = array_map('intval', $f['days']);
                $cond[] = 'a.weekday IN (' . implode(',', $days) . ')';
            }
            if (!empty($f['times'])) {
                $tc = [];
                foreach ($f['times'] as $t) {
                    if (isset(self::TIME_BLOCKS[$t])) {
                        [, $from, $to] = self::TIME_BLOCKS[$t];
                        $tc[] = "(a.start_time < '$to' AND a.end_time > '$from')";
                    }
                }
                if ($tc) {
                    $cond[] = '(' . implode(' OR ', $tc) . ')';
                }
            }
            $where[] = 'EXISTS (SELECT 1 FROM availability a WHERE ' . implode(' AND ', $cond) . ')';
        }
        if (!empty($f['verified'])) {
            $where[] = 'p.is_verified';
        }
        if (!empty($f['trial'])) {
            $where[] = 'p.offers_trial';
        }
        if (!empty($f['q'])) {
            $where[] = "(u.name ILIKE :q OR p.headline ILIKE :q OR EXISTS (
                SELECT 1 FROM listings lq JOIN subjects sq ON sq.id = lq.subject_id
                WHERE lq.tutor_id = p.user_id AND lq.status = 'active' AND sq.name ILIKE :q))";
            $params['q'] = '%' . str_replace(['%', '_'], ['\%', '\_'], (string) $f['q']) . '%';
        }

        $from = "
            FROM tutor_profiles p
            JOIN users u ON u.id = p.user_id
            LEFT JOIN cities c ON c.id = u.city_id
            JOIN LATERAL (
                SELECT min(l.price_60) AS min_price, count(*) AS matched
                FROM listings l WHERE " . implode(' AND ', $listingWhere) . "
            ) m ON m.matched > 0
            WHERE " . implode(' AND ', $where);

        $total = (int) DB::value("SELECT count(*) $from", $params);

        $order = match ($f['sort'] ?? 'atbilstosakie') {
            'cena' => 'm.min_price ASC, p.avg_rating DESC',
            'vertejums' => 'p.avg_rating DESC, p.reviews_count DESC',
            'atsauksmes' => 'p.reviews_count DESC',
            'jaunakie' => 'p.created_at DESC',
            default => 'p.is_featured DESC, (p.avg_rating * ln(p.reviews_count + 2) + CASE WHEN p.is_verified THEN 1 ELSE 0 END) DESC',
        };

        $limit = (int) ($f['limit'] ?? 12);
        $offset = (int) ($f['offset'] ?? 0);
        $items = DB::all("SELECT " . self::BASE_SELECT . ", m.min_price $from ORDER BY $order, u.id LIMIT $limit OFFSET $offset", $params);

        return ['items' => self::hydrate($items), 'total' => $total];
    }

    /** Pievieno priekšmetus un līmeņus sarakstam (viens vaicājums visiem). */
    public static function hydrate(array $items): array
    {
        if (!$items) {
            return [];
        }
        $ids = implode(',', array_map(fn ($t) => (int) $t['id'], $items));
        $rows = DB::all(
            "SELECT l.tutor_id, s.name, s.slug, l.price_60, l.sort,
                    (SELECT string_agg(lv.name, ', ' ORDER BY lv.sort) FROM listing_levels ll JOIN levels lv ON lv.id = ll.level_id WHERE ll.listing_id = l.id) AS levels
             FROM listings l JOIN subjects s ON s.id = l.subject_id
             WHERE l.status = 'active' AND l.tutor_id IN ($ids) ORDER BY l.sort"
        );
        $by = [];
        foreach ($rows as $r) {
            $by[$r['tutor_id']][] = $r;
        }
        foreach ($items as &$t) {
            $t['subjects'] = $by[$t['id']] ?? [];
            $t['languages'] = DB::fromPgArray($t['languages'] ?? null);
            $t['min_price'] ??= $t['subjects'] ? min(array_column($t['subjects'], 'price_60')) : null;
            $lv = [];
            foreach ($t['subjects'] as $s) {
                foreach (explode(', ', (string) $s['levels']) as $x) {
                    if ($x !== '') {
                        $lv[$x] = true;
                    }
                }
            }
            $t['levels'] = array_keys($lv);
        }
        return $items;
    }

    public static function featured(int $limit = 8): array
    {
        $rows = DB::all("SELECT " . self::BASE_SELECT . "
            FROM tutor_profiles p JOIN users u ON u.id = p.user_id LEFT JOIN cities c ON c.id = u.city_id
            WHERE p.status = 'active' AND u.avatar IS NOT NULL
            ORDER BY p.is_featured DESC, p.avg_rating * ln(p.reviews_count + 2) DESC LIMIT $limit");
        return self::hydrate($rows);
    }

    public static function findBySlug(string $slug): ?array
    {
        $row = DB::one("SELECT " . self::BASE_SELECT . ", p.status, p.video_url, p.package_discount, p.travel_radius_km, u.city_id, u.created_at AS joined_at
            FROM tutor_profiles p JOIN users u ON u.id = p.user_id LEFT JOIN cities c ON c.id = u.city_id
            WHERE p.slug = ?", [$slug]);
        return $row ? self::hydrate([$row])[0] : null;
    }

    /** Pilns profils (arī melnraksts) skolotāja paša vajadzībām */
    public static function profileForUser(int $userId): ?array
    {
        $row = DB::one("SELECT p.*, u.name, u.avatar, u.city_id, u.email, u.phone, c.name AS city
            FROM tutor_profiles p JOIN users u ON u.id = p.user_id LEFT JOIN cities c ON c.id = u.city_id
            WHERE p.user_id = ?", [$userId]);
        if ($row) {
            $row['languages'] = DB::fromPgArray($row['languages']);
        }
        return $row;
    }

    /** Sludinājumi (priekšmeti) ar līmeņiem */
    public static function listings(int $tutorId, bool $activeOnly = true): array
    {
        $rows = DB::all(
            "SELECT l.*, s.name AS subject, s.slug AS subject_slug, s.icon, s.color,
                    COALESCE((SELECT array_agg(ll.level_id) FROM listing_levels ll WHERE ll.listing_id = l.id), '{}') AS level_ids,
                    (SELECT string_agg(lv.name, ', ' ORDER BY lv.sort) FROM listing_levels ll JOIN levels lv ON lv.id = ll.level_id WHERE ll.listing_id = l.id) AS levels
             FROM listings l JOIN subjects s ON s.id = l.subject_id
             WHERE l.tutor_id = ? " . ($activeOnly ? "AND l.status = 'active'" : '') . " ORDER BY l.sort, l.id",
            [$tutorId]
        );
        foreach ($rows as &$r) {
            $r['level_ids'] = array_map('intval', DB::fromPgArray($r['level_ids']));
        }
        return $rows;
    }

    public static function education(int $tutorId): array
    {
        return DB::all('SELECT * FROM education WHERE tutor_id = ? ORDER BY year_to IS NOT NULL, year_to DESC NULLS FIRST, sort', [$tutorId]);
    }

    public static function availability(int $tutorId): array
    {
        return DB::all("SELECT weekday, to_char(start_time, 'HH24:MI') AS start_time, to_char(end_time, 'HH24:MI') AS end_time
                        FROM availability WHERE tutor_id = ? ORDER BY weekday, start_time", [$tutorId]);
    }

    public static function similar(array $tutor, int $limit = 3): array
    {
        $subjectIds = DB::all("SELECT subject_id FROM listings WHERE tutor_id = ? AND status = 'active'", [$tutor['id']]);
        $ids = implode(',', array_map(fn ($r) => (int) $r['subject_id'], $subjectIds)) ?: '0';
        $rows = DB::all("SELECT " . self::BASE_SELECT . "
            FROM tutor_profiles p JOIN users u ON u.id = p.user_id LEFT JOIN cities c ON c.id = u.city_id
            WHERE p.status = 'active' AND p.user_id <> :id
              AND EXISTS (SELECT 1 FROM listings l WHERE l.tutor_id = p.user_id AND l.status = 'active' AND l.subject_id IN ($ids))
            ORDER BY (u.city_id = :city) DESC, p.avg_rating DESC, p.reviews_count DESC LIMIT $limit",
            ['id' => (int) $tutor['id'], 'city' => (int) ($tutor['city_id'] ?? 0)]);
        return self::hydrate($rows);
    }

    public static function recalcRating(int $tutorId): void
    {
        DB::query("UPDATE tutor_profiles SET
            avg_rating = COALESCE((SELECT round(avg(rating)::numeric, 1) FROM reviews WHERE tutor_id = :id AND NOT is_hidden), 0),
            reviews_count = (SELECT count(*) FROM reviews WHERE tutor_id = :id AND NOT is_hidden)
            WHERE user_id = :id", ['id' => $tutorId]);
    }

    /** Profila aizpildītība procentos un nākamais ieteikums */
    public static function completeness(array $profile, array $listings, int $availabilityCount, int $educationCount): array
    {
        $checks = [
            'photo' => [!empty($profile['avatar']), 15, 'Pievieno profila foto — skolēni biežāk izvēlas skolotājus ar foto.'],
            'headline' => [mb_strlen((string) ($profile['headline'] ?? '')) >= 20, 10, 'Uzraksti trāpīgu virsrakstu, kas pasaka, kā tu palīdzi.'],
            'subjects' => [count($listings) > 0, 20, 'Pievieno vismaz vienu priekšmetu.'],
            'prices' => [count($listings) > 0 && !in_array(null, array_column($listings, 'price_60'), true), 10, 'Norādi cenas.'],
            'availability' => [$availabilityCount > 0, 15, 'Atzīmē, kad esi pieejams — tad skolēni var uzreiz rezervēt laiku.'],
            'bio' => [mb_strlen((string) ($profile['bio'] ?? '')) >= 150, 15, 'Pastāsti par sevi vismaz dažos teikumos.'],
            'education' => [$educationCount > 0, 10, 'Pievieno izglītību vai pieredzi.'],
            'video' => [!empty($profile['video_url']), 5, 'Pievieno īsu video vizītkarti — profili ar video saņem vairāk pieprasījumu.'],
        ];
        $score = 0;
        $tip = null;
        foreach ($checks as [$ok, $weight, $hint]) {
            if ($ok) {
                $score += $weight;
            } elseif ($tip === null) {
                $tip = $hint;
            }
        }
        return ['percent' => $score, 'tip' => $tip];
    }

    public static function trackView(int $tutorId): void
    {
        $seen = $_SESSION['_viewed'] ?? [];
        if (isset($seen[$tutorId])) {
            return;
        }
        $_SESSION['_viewed'][$tutorId] = true;
        DB::query('INSERT INTO profile_views (tutor_id, day, count) VALUES (?, CURRENT_DATE, 1)
                   ON CONFLICT (tutor_id, day) DO UPDATE SET count = profile_views.count + 1', [$tutorId]);
    }

    public static function viewsSeries(int $tutorId, int $days = 30): array
    {
        return DB::all(
            "SELECT d::date AS day, COALESCE(v.count, 0) AS count
             FROM generate_series(CURRENT_DATE - (:days - 1) * interval '1 day', CURRENT_DATE, interval '1 day') d
             LEFT JOIN profile_views v ON v.tutor_id = :id AND v.day = d::date
             ORDER BY d",
            ['id' => $tutorId, 'days' => $days]
        );
    }

    public static function uniqueSlug(string $name, int $userId): string
    {
        return (slugify($name) ?: 'skolotajs') . '-' . $userId;
    }

    public static function stats(): array
    {
        return DB::one("SELECT
            (SELECT count(*) FROM tutor_profiles WHERE status = 'active') AS tutors,
            (SELECT COALESCE(sum(lessons_count), 0) FROM tutor_profiles) AS lessons,
            (SELECT count(*) FROM subjects) AS subjects,
            (SELECT round(avg(rating)::numeric, 1) FROM reviews WHERE NOT is_hidden) AS rating,
            (SELECT count(*) FROM reviews WHERE NOT is_hidden) AS reviews") ?? [];
    }
}
