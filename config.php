<?php
// Laad environment variabelen
function loadEnv($path) {
    if (!file_exists($path)) {
        die("Error: .env file not found. Please copy .env.example to .env");
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        
        list($name, $value) = explode('=', $line, 2);
        putenv(sprintf('%s=%s', trim($name), trim($value)));
    }
}

loadEnv(__DIR__ . '/.env');

function connect_database(): PDO {
    try {
        $db = new PDO(
            'mysql:host=' . getenv('FOX_DB_HOSTNAME') . ';dbname=' . getenv('FOX_DB_NAME') . ';charset=utf8mb4',
            getenv('FOX_DB_USERNAME'),
            getenv('FOX_DB_PASSWORD'),
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        return $db;
    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
}
?>