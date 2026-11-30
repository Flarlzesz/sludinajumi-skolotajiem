<?php
declare(strict_types=1);

/**
 * Izpilda jaunās SQL migrācijas no database/migrations secībā.
 *   php bin/migrate.php          — palaiž neizpildītās
 *   php bin/migrate.php --fresh  — IZDZĒŠ shēmu "app" un izveido no jauna (tikai lokāli!)
 */

require dirname(__DIR__) . '/app/bootstrap.php';
restore_exception_handler();

use App\Core\Database;

$pdo = Database::pdo();

if (in_array('--fresh', $argv, true)) {
    if (config('app.env') === 'production') {
        fwrite(STDERR, "--fresh nav atļauts produkcijā.\n");
        exit(1);
    }
    $pdo->exec('DROP SCHEMA IF EXISTS app CASCADE');
    echo "Shēma app izdzēsta.\n";
}

$pdo->exec('CREATE SCHEMA IF NOT EXISTS app');
$pdo->exec('SET search_path TO app, public');
$pdo->exec('CREATE TABLE IF NOT EXISTS migrations (name TEXT PRIMARY KEY, ran_at TIMESTAMPTZ NOT NULL DEFAULT now())');

$done = array_flip(Database::all('SELECT name FROM migrations') ? array_column(Database::all('SELECT name FROM migrations'), 'name') : []);
$files = glob(BASE_PATH . '/database/migrations/*.sql');
sort($files);

$ran = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (isset($done[$name])) {
        continue;
    }
    echo "→ $name ... ";
    $pdo->beginTransaction();
    try {
        $pdo->exec(file_get_contents($file));
        Database::query('INSERT INTO migrations (name) VALUES (?)', [$name]);
        $pdo->commit();
        echo "OK\n";
        $ran++;
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo "KĻŪDA\n" . $e->getMessage() . "\n";
        exit(1);
    }
}
echo $ran ? "Izpildītas $ran migrācijas.\n" : "Nav jaunu migrāciju.\n";
