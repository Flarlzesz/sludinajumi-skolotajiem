<?php
declare(strict_types=1);

namespace App\Core;

final class ErrorHandler
{
    public static function handle(\Throwable $e): void
    {
        $status = $e instanceof HttpException ? $e->status : 500;
        if ($status >= 500) {
            error_log(sprintf("[%s] %s in %s:%d\n%s", date('c'), $e->getMessage(), $e->getFile(), $e->getLine(), $e->getTraceAsString()));
        }
        while (ob_get_level() > 0) {
            ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code($status);
        }

        $messages = [
            401 => 'Lūdzu, ienāc savā kontā.',
            403 => 'Tev nav piekļuves šai lapai.',
            404 => 'Šāda lapa netika atrasta.',
            405 => 'Šī darbība nav atļauta.',
            419 => 'Sesija ir beigusies. Lūdzu, atjauno lapu un mēģini vēlreiz.',
            429 => 'Pārāk daudz mēģinājumu. Lūdzu, uzgaidi brīdi.',
            500 => 'Radās neparedzēta kļūda. Mēs jau par to zinām.',
        ];
        $message = ($e instanceof HttpException && $e->getMessage() !== '') ? $e->getMessage() : ($messages[$status] ?? 'Kļūda');

        $request = Request::current();
        if ($request->isAjax()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => $message], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            echo View::make('errors/error', [
                'status' => $status,
                'message' => $message,
                'debug' => config('app.debug') && $status >= 500 ? $e : null,
            ]);
        } catch (\Throwable $inner) {
            echo '<h1>' . $status . '</h1><p>' . htmlspecialchars($message) . '</p>';
            if (config('app.debug')) {
                echo '<pre>' . htmlspecialchars((string) $e) . "\n\n" . htmlspecialchars((string) $inner) . '</pre>';
            }
        }
    }
}
