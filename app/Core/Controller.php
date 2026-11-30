<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    public function __construct(protected Request $request)
    {
    }

    protected function view(string $view, array $data = [], ?string $layout = null, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=utf-8');
        echo View::make($view, $data, $layout);
        exit;
    }

    protected function json(mixed $data, int $status = 200): never
    {
        json($data, $status);
    }

    protected function redirect(string $to): never
    {
        redirect($to);
    }

    protected function back(): never
    {
        back();
    }

    /** Validē; kļūdas gadījumā atgriež lietotāju atpakaļ ar kļūdām un ievadi (vai JSON 422). */
    protected function validate(array $rules, ?array $data = null): array
    {
        $v = new Validator($data ?? $this->request->all(), $rules);
        if ($v->fails()) {
            if ($this->request->isAjax()) {
                json(['errors' => $v->errors(), 'message' => 'Lūdzu, pārbaudi ievadītos datus.'], 422);
            }
            with_errors($v->errors(), $this->request->all());
            back();
        }
        return $v->validated();
    }

    protected function user(): array
    {
        $u = Auth::user();
        if (!$u) {
            throw new HttpException(401);
        }
        return $u;
    }

    protected function abortUnless(bool $condition, int $status = 403, string $message = ''): void
    {
        if (!$condition) {
            throw new HttpException($status, $message);
        }
    }
}
