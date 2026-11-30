<?php
declare(strict_types=1);

namespace App\Core;

final class Middleware
{
    public static function run(string $name, Request $request): void
    {
        match ($name) {
            'auth' => self::auth($request),
            'guest' => Auth::check() ? redirect('/panelis') : null,
            'tutor' => self::role('tutor', $request),
            'student' => self::role('student', $request),
            'admin' => self::role('admin', $request),
            default => throw new \LogicException("Nezināms middleware: $name"),
        };
    }

    private static function auth(Request $request): void
    {
        if (Auth::check()) {
            return;
        }
        if ($request->isAjax()) {
            json(['error' => 'Lūdzu, ienāc savā kontā.', 'login' => url('/ienakt')], 401);
        }
        Session::put('intended', $request->method === 'GET' ? $request->fullUrl() : (parse_url($request->header('Referer') ?? '', PHP_URL_PATH) ?: '/'));
        flash('info', 'Lūdzu, ienāc savā kontā, lai turpinātu.');
        redirect('/ienakt');
    }

    private static function role(string $role, Request $request): void
    {
        self::auth($request);
        if (Auth::user()['role'] !== $role && Auth::user()['role'] !== 'admin') {
            throw new HttpException(403, match ($role) {
                'tutor' => 'Šī sadaļa pieejama tikai skolotājiem.',
                'student' => 'Šī darbība pieejama skolēnu un vecāku kontiem.',
                default => 'Piekļuve liegta.',
            });
        }
    }
}
