<?php
declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private static ?array $user = null;
    private static bool $loaded = false;

    public static function user(): ?array
    {
        if (!self::$loaded) {
            self::$loaded = true;
            $id = Session::get('user_id');
            if ($id) {
                self::$user = Database::one('SELECT id, role, name, email, avatar, phone, city_id, created_at FROM users WHERE id = ?', [(int) $id]);
                if (!self::$user) {
                    Session::forget('user_id');
                }
            }
        }
        return self::$user;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function is(string $role): bool
    {
        return (self::user()['role'] ?? null) === $role;
    }

    public static function attempt(string $email, string $password): ?array
    {
        $user = Database::one('SELECT * FROM users WHERE lower(email) = lower(?)', [$email]);
        if (!$user || !password_verify($password, $user['password_hash'])) {
            // vienāds laiks neatkarīgi no tā, vai e-pasts eksistē
            password_verify($password, '$2y$10$xrL6UwRYcdghzEZXhsQWgeZZNnC4QhcBpBL3ZVLi1KkVyms353MZK');
            return null;
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Database::update('users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = :uid', ['uid' => $user['id']]);
        }
        return $user;
    }

    public static function login(array $user): void
    {
        Session::regenerate();
        Session::put('user_id', (int) $user['id']);
        self::$loaded = false;
        Database::query('UPDATE users SET last_seen_at = now() WHERE id = ?', [(int) $user['id']]);
    }

    public static function logout(): void
    {
        Session::invalidate();
        self::$user = null;
        self::$loaded = true;
    }

    public static function refresh(): void
    {
        self::$loaded = false;
    }
}
