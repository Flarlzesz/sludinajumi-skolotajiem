<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

final class Booking
{
    public const STATUS = [
        'pending' => ['Gaida apstiprinājumu', 'tag-mustard'],
        'confirmed' => ['Apstiprināta', 'tag-sage'],
        'declined' => ['Noraidīta', 'tag-coral'],
        'cancelled' => ['Atcelta', 'tag-sand'],
    ];

    /**
     * Brīvie laiki nākamajām $days dienām: ['2026-12-01' => ['14:00', '14:30', ...], ...]
     */
    public static function freeSlots(int $tutorId, int $duration = 60, int $days = 14): array
    {
        $windows = [];
        foreach (Tutor::availability($tutorId) as $a) {
            $windows[(int) $a['weekday']][] = [$a['start_time'], $a['end_time']];
        }
        if (!$windows) {
            return [];
        }
        $busy = DB::all(
            "SELECT starts_at, starts_at + make_interval(mins => duration_min) AS ends_at FROM bookings
             WHERE tutor_id = ? AND status IN ('pending', 'confirmed') AND starts_at >= CURRENT_DATE
               AND starts_at < CURRENT_DATE + make_interval(days => ?)",
            [$tutorId, $days + 1]
        );
        $busy = array_map(fn ($b) => [strtotime($b['starts_at']), strtotime($b['ends_at'])], $busy);
        $earliest = time() + 3 * 3600; // vismaz 3 h iepriekš

        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $date = date('Y-m-d', strtotime("+$i day"));
            $dow = (int) date('N', strtotime($date));
            foreach ($windows[$dow] ?? [] as [$from, $to]) {
                $t = strtotime("$date $from");
                $end = strtotime("$date $to");
                for (; $t + $duration * 60 <= $end; $t += 30 * 60) {
                    if ($t < $earliest) {
                        continue;
                    }
                    $slotEnd = $t + $duration * 60;
                    foreach ($busy as [$bs, $be]) {
                        if ($t < $be && $slotEnd > $bs) {
                            continue 2;
                        }
                    }
                    $out[$date][] = date('H:i', $t);
                }
            }
        }
        return $out;
    }

    public static function isSlotFree(int $tutorId, string $startsAt, int $duration): bool
    {
        $slots = self::freeSlots($tutorId, $duration);
        $date = date('Y-m-d', strtotime($startsAt));
        return in_array(date('H:i', strtotime($startsAt)), $slots[$date] ?? [], true);
    }

    private const SELECT = "
        b.*, l.subject_id, s.name AS subject,
        st.name AS student_name, st.avatar AS student_avatar,
        tu.name AS tutor_name, tu.avatar AS tutor_avatar, tp.slug AS tutor_slug,
        (SELECT r.id FROM reviews r WHERE r.booking_id = b.id) AS review_id,
        (b.starts_at + make_interval(mins => b.duration_min)) < now() AS is_past";

    private const JOINS = "
        FROM bookings b
        LEFT JOIN listings l ON l.id = b.listing_id
        LEFT JOIN subjects s ON s.id = l.subject_id
        JOIN users st ON st.id = b.student_id
        JOIN users tu ON tu.id = b.tutor_id
        LEFT JOIN tutor_profiles tp ON tp.user_id = b.tutor_id";

    /** $scope: upcoming | pending | past | all */
    public static function forUser(int $userId, string $role, string $scope = 'upcoming', int $limit = 50): array
    {
        $col = $role === 'tutor' ? 'b.tutor_id' : 'b.student_id';
        $cond = match ($scope) {
            'upcoming' => "b.status = 'confirmed' AND b.starts_at + make_interval(mins => b.duration_min) >= now()",
            'pending' => "b.status = 'pending' AND b.starts_at >= now()",
            'past' => "(b.starts_at < now() OR b.status IN ('declined', 'cancelled'))",
            default => 'TRUE',
        };
        $order = $scope === 'past' ? 'b.starts_at DESC' : 'b.starts_at ASC';
        return DB::all("SELECT " . self::SELECT . self::JOINS . " WHERE $col = ? AND $cond ORDER BY $order LIMIT $limit", [$userId]);
    }

    public static function find(int $id): ?array
    {
        return DB::one("SELECT " . self::SELECT . self::JOINS . " WHERE b.id = ?", [$id]);
    }

    public static function create(array $data): int
    {
        return (int) DB::insert('bookings', $data);
    }

    public static function setStatus(int $id, string $status): void
    {
        DB::query('UPDATE bookings SET status = ? WHERE id = ?', [$status, $id]);
    }

    /** Pagājušas apstiprinātas nodarbības, par kurām skolēns vēl nav atstājis atsauksmi */
    public static function awaitingReview(int $studentId): array
    {
        return DB::all("SELECT " . self::SELECT . self::JOINS . "
            WHERE b.student_id = ? AND b.status = 'confirmed'
              AND b.starts_at + make_interval(mins => b.duration_min) < now()
              AND NOT EXISTS (SELECT 1 FROM reviews r WHERE r.booking_id = b.id)
              AND NOT EXISTS (SELECT 1 FROM reviews r WHERE r.tutor_id = b.tutor_id AND r.student_id = b.student_id AND r.created_at > b.starts_at)
            ORDER BY b.starts_at DESC LIMIT 5", [$studentId]);
    }

    /** .ics fails vienai nodarbībai */
    public static function ics(array $b): string
    {
        $start = gmdate('Ymd\THis\Z', strtotime($b['starts_at']));
        $end = gmdate('Ymd\THis\Z', strtotime($b['starts_at']) + $b['duration_min'] * 60);
        $title = 'Nodarbība: ' . ($b['subject'] ?? 'Mācītava') . ' (' . $b['tutor_name'] . ' — ' . $b['student_name'] . ')';
        $esc = fn ($s) => str_replace(["\\", ";", ",", "\n"], ["\\\\", "\\;", "\\,", "\\n"], $s);
        return "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//Macitava//LV\r\nBEGIN:VEVENT\r\n"
            . "UID:booking-{$b['id']}@macitava\r\nDTSTAMP:" . gmdate('Ymd\THis\Z') . "\r\n"
            . "DTSTART:$start\r\nDTEND:$end\r\nSUMMARY:" . $esc($title) . "\r\n"
            . "DESCRIPTION:" . $esc(format_label($b['format']) . ($b['note'] ? "\n" . $b['note'] : '')) . "\r\n"
            . "END:VEVENT\r\nEND:VCALENDAR\r\n";
    }
}
