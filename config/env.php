<?php

declare(strict_types=1);

/**
 * CampusPulse Environment Loader
 */

function campuspulse_env(): array
{
    static $config = null;

    if ($config !== null) {
        return $config;
    }

    $envFile = dirname(__DIR__) . '/.env';

    if (!is_file($envFile)) {
        throw new RuntimeException(
            'CampusPulse .env file was not found.'
        );
    }

    $config = parse_ini_file(
        $envFile,
        false,
        INI_SCANNER_RAW
    );

    if ($config === false) {
        throw new RuntimeException(
            'Unable to load environment settings.'
        );
    }

    return $config;
}

/**
 * Retrieve an environment setting.
 */
function campuspulse_config(
    string $key,
    mixed $default = null
): mixed {
    $value = getenv($key);

    if ($value !== false) {
        return $value;
    }

    $config = campuspulse_env();

    return $config[$key] ?? $default;
}