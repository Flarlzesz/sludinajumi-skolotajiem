<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

/** Priekšmeti, līmeņi un pilsētas (maz mainīgi, tāpēc kešoti pieprasījuma ietvaros). */
final class Taxonomy
{
    private static array $cache = [];

    public static function subjects(): array
    {
        return self::$cache['subjects'] ??= DB::all('SELECT * FROM subjects ORDER BY sort, name');
    }

    public static function levels(): array
    {
        return self::$cache['levels'] ??= DB::all('SELECT * FROM levels ORDER BY sort');
    }

    public static function cities(): array
    {
        return self::$cache['cities'] ??= DB::all('SELECT * FROM cities ORDER BY sort, name');
    }

    /** Populārie priekšmeti ar aktīvo skolotāju skaitu */
    public static function subjectsWithCounts(bool $popularOnly = false): array
    {
        return DB::all(
            "SELECT s.*, count(DISTINCT l.tutor_id) AS tutors
             FROM subjects s
             LEFT JOIN listings l ON l.subject_id = s.id AND l.status = 'active'
                 AND EXISTS (SELECT 1 FROM tutor_profiles p WHERE p.user_id = l.tutor_id AND p.status = 'active')
             " . ($popularOnly ? 'WHERE s.is_popular' : '') . "
             GROUP BY s.id ORDER BY s.sort"
        );
    }

    public static function subject(string $slugOrName): ?array
    {
        $needle = mb_strtolower(trim($slugOrName));
        if ($needle === '') {
            return null;
        }
        foreach (self::subjects() as $s) {
            if ($s['slug'] === $needle || mb_strtolower($s['name']) === $needle) {
                return $s;
            }
        }
        foreach (self::subjects() as $s) {
            if (str_starts_with(mb_strtolower($s['name']), $needle) || str_starts_with($s['slug'], slugify($needle))) {
                return $s;
            }
        }
        return null;
    }

    public static function subjectById(int $id): ?array
    {
        foreach (self::subjects() as $s) {
            if ((int) $s['id'] === $id) {
                return $s;
            }
        }
        return null;
    }

    public static function level(string $slug): ?array
    {
        foreach (self::levels() as $l) {
            if ($l['slug'] === $slug) {
                return $l;
            }
        }
        return null;
    }

    public static function city(string $slugOrName): ?array
    {
        $needle = mb_strtolower(trim($slugOrName));
        foreach (self::cities() as $c) {
            if ($c['slug'] === $needle || mb_strtolower($c['name']) === $needle || $c['slug'] === slugify($needle)) {
                return $c;
            }
        }
        return null;
    }

    public static function cityById(?int $id): ?array
    {
        foreach (self::cities() as $c) {
            if ((int) $c['id'] === $id) {
                return $c;
            }
        }
        return null;
    }

    /** Krāsu klases priekšmeta ikonai */
    public static function colorClasses(string $color): string
    {
        return match ($color) {
            'sage' => 'bg-sage-soft text-sage-dark',
            'coral' => 'bg-coral-soft text-coral-ink',
            'mustard' => 'bg-mustard-soft text-mustard-ink',
            'sand' => 'bg-sand-100 text-ink',
            default => 'bg-ink-100 text-ink',
        };
    }
}
