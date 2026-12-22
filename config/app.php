<?php

declare(strict_types=1);

/**
 * CampusPulse Application Configuration
 */

$rootDirectory = dirname(__DIR__);
$envFile = $rootDirectory . '/.env';

if (!file_exists($envFile)) {
    throw new RuntimeException(
        'Application environment file was not found.'
    );
}

$env = parse_ini_file(
    $envFile,
    false,
    INI_SCANNER_RAW
);

if ($env === false) {
    throw new RuntimeException(
        'Unable to read application configuration.'
    );
}

// Application settings
define(
    'APP_NAME',
    $env['APP_NAME'] ?? 'CampusPulse'
);

define(
    'APP_ENV',
    $env['APP_ENV'] ?? 'development'
);

define(
    'APP_DEBUG',
    filter_var(
        $env['APP_DEBUG'] ?? false,
        FILTER_VALIDATE_BOOLEAN
    )
);

define(
    'APP_URL',
    rtrim(
        $env['APP_URL'] ?? 'http://localhost/CampusPulse',
        '/'
    )
);

define(
    'APP_TIMEZONE',
    $env['APP_TIMEZONE'] ?? 'Africa/Lagos'
);

// Set application timezone
date_default_timezone_set(APP_TIMEZONE);

// Application paths
define('ROOT_PATH', $rootDirectory);
define('CONFIG_PATH', ROOT_PATH . '/config');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Session settings
define(
    'SESSION_LIFETIME',
    (int) ($env['SESSION_LIFETIME'] ?? 120)
);