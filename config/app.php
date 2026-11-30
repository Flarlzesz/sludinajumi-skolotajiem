<?php
use App\Core\Env;

return [
    'name' => 'Mācītava',
    'env' => Env::get('APP_ENV', 'local'),
    'debug' => (bool) Env::get('APP_DEBUG', false),
    'url' => rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/'),
    'key' => (string) Env::get('APP_KEY', 'dev-key-change-me'),
    'per_page' => 12,

    'database' => [
        // Produkcijā: DATABASE_URL (Supabase Session pooler). Lokāli: DB_* mainīgie.
        'url' => Env::get('DATABASE_URL'),
        'host' => Env::get('DB_HOST', '127.0.0.1'),
        'port' => (int) Env::get('DB_PORT', 5432),
        'name' => Env::get('DB_NAME', 'macitava'),
        'user' => Env::get('DB_USER', 'macitava'),
        'pass' => Env::get('DB_PASS', ''),
        'sslmode' => Env::get('DB_SSLMODE', 'prefer'),
        'schema' => 'app',
    ],

    'storage' => [
        // Ja ir SUPABASE_URL + SUPABASE_SERVICE_KEY → augšupielāde uz Supabase Storage, citādi public/uploads
        'supabase_url' => rtrim((string) Env::get('SUPABASE_URL', ''), '/'),
        'supabase_key' => (string) Env::get('SUPABASE_SERVICE_KEY', ''),
        'bucket' => Env::get('SUPABASE_BUCKET', 'avatars'),
    ],

    'mail' => [
        'host' => Env::get('SMTP_HOST'),
        'port' => (int) Env::get('SMTP_PORT', 587),
        'user' => Env::get('SMTP_USER'),
        'pass' => Env::get('SMTP_PASS'),
        'from' => Env::get('MAIL_FROM', 'noreply@macitava.lv'),
    ],
];
