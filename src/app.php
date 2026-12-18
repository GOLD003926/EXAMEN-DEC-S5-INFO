<?php

declare(strict_types=1);

$databasePath = getenv('DB_PATH') ?: dirname(__DIR__) . '/var/app.sqlite';
$databaseDirectory = dirname($databasePath);

if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0775, true) && !is_dir($databaseDirectory)) {
    throw new RuntimeException(sprintf('Impossible de créer le dossier SQLite : %s', $databaseDirectory));
}

$database = new PDO('sqlite:' . $databasePath);
$database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$database->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

Flight::set('db', $database);

Flight::route('GET /', static function (): void {
    Flight::json([
        'name' => 'EXAMEN-DEC-S5-INFO',
        'status' => 'running',
    ]);
});

Flight::route('GET /health', static function (): void {
    Flight::get('db')->query('SELECT 1');

    Flight::json([
        'status' => 'ok',
        'database' => 'ok',
    ]);
});
