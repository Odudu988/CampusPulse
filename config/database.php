<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

/**
 * CampusPulse Database Connection
 *
 * Returns a reusable PDO connection.
 */

function campuspulse_database(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    if (!extension_loaded('pdo_mysql')) {
        throw new RuntimeException(
            'PDO MySQL extension is not enabled.'
        );
    }

    $host = campuspulse_config('DB_HOST', '127.0.0.1');
    $port = campuspulse_config('DB_PORT', '3306');
    $name = campuspulse_config('DB_NAME', 'campuspulse');
    $user = campuspulse_config('DB_USER', 'root');
    $password = campuspulse_config('DB_PASSWORD', '');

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
}