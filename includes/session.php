<?php

declare(strict_types=1);

/**
 * CampusPulse Session Manager
 *
 * Handles secure PHP session initialization.
 */

require_once __DIR__ . '/init.php';

function campuspulse_start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    if (headers_sent()) {
        throw new RuntimeException(
            'Cannot start session: response headers already sent.'
        );
    }

    $isProduction = APP_ENV === 'production';

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.cookie_httponly', '1');

    ini_set(
        'session.cookie_secure',
        $isProduction ? '1' : '0'
    );

    ini_set('session.cookie_samesite', 'Lax');

    session_name('CAMPUSPULSE_SESSION');

    session_set_cookie_params([
        'lifetime' => SESSION_LIFETIME * 60,
        'path' => '/',
        'secure' => $isProduction,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    if (!session_start()) {
        throw new RuntimeException(
            'Unable to start CampusPulse session.'
        );
    }
}
