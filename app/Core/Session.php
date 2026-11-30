<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Sesijas glabājas datubāzē (tabula app.sessions), lai lietotāji netiktu izlogoti,
 * kad Render konteiners tiek restartēts vai "aizmieg".
 */
final class Session implements \SessionHandlerInterface
{
    private const LIFETIME = 60 * 60 * 24 * 14; // 14 dienas

    public static function start(bool $secure): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_set_save_handler(new self(), true);
        session_name('macitava_sid');
        session_set_cookie_params([
            'lifetime' => self::LIFETIME,
            'path' => '/',
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        ini_set('session.gc_maxlifetime', (string) self::LIFETIME);
        ini_set('session.use_strict_mode', '1');
        session_start();

        // Flash ziņas: iepriekšējā pieprasījuma "new" kļūst par "old"
        $_SESSION['_flash_old'] = $_SESSION['_flash_new'] ?? [];
        $_SESSION['_flash_new'] = [];
        $_SESSION['_old_input'] = $_SESSION['_old_input_next'] ?? [];
        $_SESSION['_errors'] = $_SESSION['_errors_next'] ?? [];
        unset($_SESSION['_old_input_next'], $_SESSION['_errors_next']);
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function put(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function forget(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function pull(string $key, mixed $default = null): mixed
    {
        $v = $_SESSION[$key] ?? $default;
        unset($_SESSION[$key]);
        return $v;
    }

    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash_new'][] = ['type' => $type, 'message' => $message];
    }

    public static function flashes(): array
    {
        $all = array_merge($_SESSION['_flash_old'] ?? [], $_SESSION['_flash_now'] ?? []);
        $_SESSION['_flash_old'] = $_SESSION['_flash_now'] = [];
        return $all;
    }

    public static function regenerate(): void
    {
        session_regenerate_id(true);
    }

    public static function invalidate(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    // --- SessionHandlerInterface ---

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        try {
            return (string) (Database::value(
                'SELECT data FROM sessions WHERE id = ? AND last_activity > ?',
                [$id, time() - self::LIFETIME]
            ) ?? '');
        } catch (\Throwable) {
            return '';
        }
    }

    public function write(string $id, string $data): bool
    {
        try {
            Database::query(
                'INSERT INTO sessions (id, data, last_activity) VALUES (?, ?, ?)
                 ON CONFLICT (id) DO UPDATE SET data = EXCLUDED.data, last_activity = EXCLUDED.last_activity',
                [$id, $data, time()]
            );
            return true;
        } catch (\Throwable) {
            return false;
        }
    }

    public function destroy(string $id): bool
    {
        Database::query('DELETE FROM sessions WHERE id = ?', [$id]);
        return true;
    }

    public function gc(int $max_lifetime): int|false
    {
        return Database::query('DELETE FROM sessions WHERE last_activity < ?', [time() - self::LIFETIME])->rowCount();
    }
}
