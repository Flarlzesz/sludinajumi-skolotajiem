<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOStatement;

/** PDO savienojums ar PostgreSQL (lokāli vai Supabase). */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo) {
            return self::$pdo;
        }
        $c = config('app.database');

        if (!empty($c['url'])) {
            $p = parse_url($c['url']);
            parse_str($p['query'] ?? '', $q);
            $dsn = sprintf(
                'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
                $p['host'],
                $p['port'] ?? 5432,
                ltrim($p['path'] ?? '/postgres', '/'),
                $q['sslmode'] ?? 'require'
            );
            $user = urldecode($p['user'] ?? '');
            $pass = urldecode($p['pass'] ?? '');
        } else {
            $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s;sslmode=%s', $c['host'], $c['port'], $c['name'], $c['sslmode']);
            $user = $c['user'];
            $pass = $c['pass'];
        }

        self::$pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => true, // drošs arī ar Supabase pooler
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]);
        self::$pdo->exec("SET search_path TO {$c['schema']}, public");
        self::$pdo->exec("SET TIME ZONE 'Europe/Riga'");
        return self::$pdo;
    }

    public static function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        foreach ($params as $key => $value) {
            $name = is_int($key) ? $key + 1 : (str_starts_with($key, ':') ? $key : ":$key");
            $type = match (true) {
                is_int($value) => PDO::PARAM_INT,
                is_bool($value) => PDO::PARAM_BOOL,
                $value === null => PDO::PARAM_NULL,
                default => PDO::PARAM_STR,
            };
            $stmt->bindValue($name, $value, $type);
        }
        $stmt->execute();
        return $stmt;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::query($sql, $params)->fetchAll();
    }

    public static function one(string $sql, array $params = []): ?array
    {
        $row = self::query($sql, $params)->fetch();
        return $row === false ? null : $row;
    }

    public static function value(string $sql, array $params = []): mixed
    {
        $v = self::query($sql, $params)->fetchColumn();
        return $v === false ? null : $v;
    }

    public static function insert(string $table, array $data, string $returning = 'id'): mixed
    {
        $cols = array_keys($data);
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES (%s)%s',
            $table,
            implode(', ', $cols),
            implode(', ', array_map(fn ($c) => ":$c", $cols)),
            $returning ? " RETURNING $returning" : ''
        );
        $stmt = self::query($sql, $data);
        return $returning ? $stmt->fetchColumn() : null;
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $set = implode(', ', array_map(fn ($c) => "$c = :$c", array_keys($data)));
        return self::query("UPDATE $table SET $set WHERE $where", $data + $whereParams)->rowCount();
    }

    public static function transaction(callable $fn): mixed
    {
        $pdo = self::pdo();
        $pdo->beginTransaction();
        try {
            $result = $fn();
            $pdo->commit();
            return $result;
        } catch (\Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** PHP masīvs → PostgreSQL TEXT[] literālis */
    public static function pgArray(array $values): string
    {
        return '{' . implode(',', array_map(fn ($v) => '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], (string) $v) . '"', $values)) . '}';
    }

    public static function fromPgArray(?string $value): array
    {
        if ($value === null || $value === '{}' || $value === '') {
            return [];
        }
        return array_map(fn ($v) => trim($v, '"'), str_getcsv(trim($value, '{}')));
    }
}
