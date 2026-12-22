<?php

declare(strict_types=1);

/**
 * CampusPulse Database Connection
 *
 * Loads database settings from the private .env file.
 * Returns a PDO connection.
 */

$rootDirectory = dirname(__DIR__);
$envFile = $rootDirectory . '/.env';

if (!file_exists($envFile)) {
    throw new RuntimeException(
        'Database configuration file (.env) was not found.'
    );
}

// Load environment configuration.
$env = parse_ini_file(
    $envFile,
    false,
    INI_SCANNER_RAW
);

if ($env === false) {
    throw new RuntimeException(
        'Unable to read database configuration.'
    );
}

// Read configuration values.
$host = getenv('DB_HOST') ?: ($env['DB_HOST'] ?? '127.0.0.1');
$port = getenv('DB_PORT') ?: ($env['DB_PORT'] ?? '3306');
$name = getenv('DB_NAME') ?: ($env['DB_NAME'] ?? 'campuspulse');
$user = getenv('DB_USER') ?: ($env['DB_USER'] ?? 'root');
$password = getenv('DB_PASSWORD') !== false
    ? getenv('DB_PASSWORD')
    : ($env['DB_PASSWORD'] ?? '');

$dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";

try {

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;

} catch (PDOException $exception) {

    error_log(
        'CampusPulse database connection failed: '
        . $exception->getMessage()
    );

    throw new RuntimeException(
        'Unable to connect to the CampusPulse database.'
    );
}