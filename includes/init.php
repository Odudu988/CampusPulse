<?php

declare(strict_types=1);

/**
 * CampusPulse Application Initializer
 *
 * Loads the core application configuration.
 */

if (defined('CAMPUSPULSE_INITIALIZED')) {
    return;
}

// Load application configuration.
require_once dirname(__DIR__) . '/config/app.php';

// Load database connection function.
require_once dirname(__DIR__) . '/config/database.php';

// Mark application as initialized.
define('CAMPUSPULSE_INITIALIZED', true);