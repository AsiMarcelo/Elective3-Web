<?php

require_once __DIR__ . '/bootstrap.php';
$envFile = __DIR__ . '/../../envi.env';

$envLoaded = false;
if (file_exists($envFile)) {
    $env = parse_ini_file($envFile);
    foreach ($env as $key => $value) {
        // trim whitespace so trailing spaces in envi.env don't break passwords/URLs
        $value = is_string($value) ? trim($value) : $value;
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
    $envLoaded = true;
}

function getDbConnection(): PDO
{
    $host = trim((string) ($_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: ''));
    $port = trim((string) ($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: '5432'));
    $dbname = trim((string) ($_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'postgres'));
    $user = trim((string) ($_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: ''));
    $password = trim((string) ($_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: ''));

    if ($host === '' || $user === '' || $password === '') {
        throw new RuntimeException('Database configuration is incomplete. Check envi.env for DB_HOST, DB_USERNAME, and DB_PASSWORD.');
    }

    $dsn = "pgsql:host={$host};port={$port};dbname={$dbname};sslmode=require";

    try {
        return new PDO($dsn, $user, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $e) {
        $hostPort = "{$host}:{$port}";
        throw new RuntimeException(
            "Database connection failed to {$hostPort}/{$dbname} as user {$user}. "
            . "Original PDO error: " . $e->getMessage(),
            (int) $e->getCode(),
            $e
        );
    }
}

function envIsLoaded(): bool
{
    global $envLoaded;
    return $envLoaded;
}
