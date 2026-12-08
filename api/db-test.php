<?php
require __DIR__ . '/../includes/config/database.php';

// Report env-loading status first so misconfig is obvious.
$envLoaded = function_exists('envIsLoaded') ? envIsLoaded() : false;

header('Content-Type: text/plain; charset=utf-8');

echo "=== Supabase Database Connection Test ===\n";
echo "Env file loaded: " . ($envLoaded ? 'YES' : 'NO - check that envi.env exists in project root') . "\n";
echo "DB_HOST: " . ($_ENV['DB_HOST'] ?? getenv('DB_HOST') ?? '(not set)') . "\n";
echo "DB_PORT: " . ($_ENV['DB_PORT'] ?? getenv('DB_PORT') ?? '(not set)') . "\n";
echo "DB_DATABASE: " . ($_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?? '(not set)') . "\n";
echo "DB_USERNAME: " . ($_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?? '(not set)') . "\n";
echo "DB_PASSWORD: " . ((!empty($_ENV['DB_PASSWORD']) || !empty(getenv('DB_PASSWORD'))) ? '(set)' : '(not set)') . "\n";
echo "\n";

try {
    $pdo = getDbConnection();
    $count = $pdo->query('SELECT COUNT(*) FROM public.users')->fetchColumn();
    echo "Connected OK.\n";
    echo "Rows in public.users: {$count}\n";
} catch (Throwable $e) {
    echo "Connection FAILED.\n";
    echo get_class($e), ': ', $e->getMessage(), "\n";
    if ($e->getPrevious()) {
        echo "Cause: ", $e->getPrevious()->getMessage(), "\n";
    }
}