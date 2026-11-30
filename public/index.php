<?php
declare(strict_types=1);

// Statiskie faili PHP iebūvētajam serverim (php -S) — Apache tos apkalpo pats
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/app/bootstrap.php';

use App\Core\Request;
use App\Core\Router;
use App\Core\Session;

$request = Request::capture();

// Drošības galvenes
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; "
    . "script-src 'self' https://unpkg.com; "
    . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://unpkg.com; "
    . "font-src 'self' https://fonts.gstatic.com; "
    . "img-src 'self' data: blob: https://*.supabase.co https://*.tile.openstreetmap.org https://unpkg.com; "
    . "media-src 'self'; "
    . "frame-src https://www.youtube-nocookie.com https://player.vimeo.com; "
    . "connect-src 'self'; "
    . "base-uri 'self'; form-action 'self'; frame-ancestors 'self'");
if ($request->isSecure()) {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// Health check (Render) — bez sesijas
if ($request->path === '/healthz') {
    try {
        App\Core\Database::value('SELECT 1');
        json(['status' => 'ok']);
    } catch (Throwable) {
        json(['status' => 'db_error'], 503);
    }
}

Session::start($request->isSecure());

$router = new Router();
require BASE_PATH . '/config/routes.php';
$router->dispatch($request);
