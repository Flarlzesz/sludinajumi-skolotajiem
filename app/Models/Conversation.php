<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database as DB;

final class Conversation
{
    /** Atrod vai izveido sarunu starp skolotāju un skolēnu */
    public static function between(int $tutorId, int $studentId): int
    {
        $id = DB::value('SELECT id FROM conversations WHERE tutor_id = ? AND student_id = ?', [$tutorId, $studentId]);
        if ($id) {
            return (int) $id;
        }
        return (int) DB::value(
            'INSERT INTO conversations (tutor_id, student_id) VALUES (?, ?)
             ON CONFLICT (tutor_id, student_id) DO UPDATE SET tutor_id = EXCLUDED.tutor_id RETURNING id',
            [$tutorId, $studentId]
        );
    }

    public static function forUser(int $userId, string $filter = 'all'): array
    {
        $extra = $filter === 'unread' ? 'HAVING count(m.id) FILTER (WHERE m.read_at IS NULL AND m.sender_id <> :u) > 0' : '';
        return DB::all(
            "SELECT c.id, c.last_message_at,
                    o.id AS other_id, o.name AS other_name, o.avatar AS other_avatar, o.role AS other_role, o.last_seen_at AS other_seen,
                    (SELECT body FROM messages WHERE conversation_id = c.id ORDER BY id DESC LIMIT 1) AS last_body,
                    (SELECT sender_id FROM messages WHERE conversation_id = c.id ORDER BY id DESC LIMIT 1) AS last_sender,
                    count(m.id) FILTER (WHERE m.read_at IS NULL AND m.sender_id <> :u) AS unread
             FROM conversations c
             JOIN users o ON o.id = CASE WHEN c.tutor_id = :u THEN c.student_id ELSE c.tutor_id END
             LEFT JOIN messages m ON m.conversation_id = c.id
             WHERE c.tutor_id = :u OR c.student_id = :u
             GROUP BY c.id, o.id $extra
             ORDER BY c.last_message_at DESC",
            ['u' => $userId]
        );
    }

    /** Saruna ar piekļuves pārbaudi */
    public static function findFor(int $id, int $userId): ?array
    {
        return DB::one(
            "SELECT c.*, o.id AS other_id, o.name AS other_name, o.avatar AS other_avatar, o.role AS other_role, o.last_seen_at AS other_seen,
                    tp.slug AS tutor_slug
             FROM conversations c
             JOIN users o ON o.id = CASE WHEN c.tutor_id = :u THEN c.student_id ELSE c.tutor_id END
             LEFT JOIN tutor_profiles tp ON tp.user_id = c.tutor_id
             WHERE c.id = :id AND (c.tutor_id = :u OR c.student_id = :u)",
            ['id' => $id, 'u' => $userId]
        );
    }

    public static function messages(int $conversationId, int $afterId = 0, int $limit = 200): array
    {
        return DB::all(
            "SELECT id, sender_id, body, kind, read_at, created_at FROM messages
             WHERE conversation_id = ? AND id > ? ORDER BY id ASC LIMIT $limit",
            [$conversationId, $afterId]
        );
    }

    public static function send(int $conversationId, ?int $senderId, string $body, string $kind = 'text'): array
    {
        $row = DB::one(
            'INSERT INTO messages (conversation_id, sender_id, body, kind) VALUES (?, ?, ?, ?) RETURNING id, sender_id, body, kind, read_at, created_at',
            [$conversationId, $senderId, $body, $kind]
        );
        DB::query('UPDATE conversations SET last_message_at = now() WHERE id = ?', [$conversationId]);
        return $row;
    }

    public static function markRead(int $conversationId, int $userId): void
    {
        DB::query('UPDATE messages SET read_at = now() WHERE conversation_id = ? AND sender_id <> ? AND read_at IS NULL', [$conversationId, $userId]);
    }

    public static function unreadCount(int $userId): int
    {
        return (int) DB::value(
            'SELECT count(*) FROM messages m JOIN conversations c ON c.id = m.conversation_id
             WHERE (c.tutor_id = :u OR c.student_id = :u) AND m.sender_id <> :u AND m.read_at IS NULL',
            ['u' => $userId]
        );
    }
}
