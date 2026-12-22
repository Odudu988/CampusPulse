<?php

declare(strict_types=1);

require_once __DIR__ . '/env.php';

/**
 * CampusPulse Application Configuration
 */

define(
    'APP_NAME',
    campuspulse_config('APP_NAME', 'CampusPulse')
);

define(
    'APP_ENV',
    campuspulse_config('APP_ENV', 'development')
);

define(
    'APP_DEBUG',
    filter_var(
        campuspulse_config('APP_DEBUG', false),
        FILTER_VALIDATE_BOOLEAN
    )
);

define(
    'APP_URL',
    rtrim(
        campuspulse_config(
            'APP_URL',
            'http://localhost/CampusPulse'
        ),
        '/'
    )
);

define(
    'APP_TIMEZONE',
    campuspulse_config(
        'APP_TIMEZONE',
        'Africa/Lagos'
    )
);

date_default_timezone_set(APP_TIMEZONE);

// Application directories
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', __DIR__);
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('ASSETS_PATH', ROOT_PATH . '/assets');

// Session configuration
define(
    'SESSION_LIFETIME',
    max(1, (int) campuspulse_config(
        'SESSION_LIFETIME',
        120
    ))
);