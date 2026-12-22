<?php

declare(strict_types=1);

/**
 * CampusPulse Authentication Helpers
 */

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';

/**
 * Retrieve the authenticated user's session data.
 */
function campuspulse_current_user(): ?array
{
    campuspulse_start_session();

    $user = $_SESSION['auth'] ?? null;

    return is_array($user) ? $user : null;
}

/**
 * Check whether a user is authenticated.
 */
function campuspulse_is_authenticated(): bool
{
    $user = campuspulse_current_user();

    return $user !== null
        && isset($user['user_id'])
        && filter_var(
            $user['user_id'],
            FILTER_VALIDATE_INT
        ) !== false;
}

/**
 * Require authentication before accessing a page.
 */
function campuspulse_require_auth(): void
{
    if (!campuspulse_is_authenticated()) {
        campuspulse_redirect('pages/login.php');
    }
}

/**
 * Require the user to be logged out.
 *
 * Useful for login and registration pages.
 */
function campuspulse_require_guest(): void
{
    if (campuspulse_is_authenticated()) {
        campuspulse_redirect('index.php');
    }
}

/**
 * Retrieve the authenticated user's ID.
 */
function campuspulse_user_id(): ?int
{
    if (!campuspulse_is_authenticated()) {
        return null;
    }

    return (int) campuspulse_current_user()['user_id'];
}

/**
 * Clear the authenticated session.
 */
function campuspulse_logout(): void
{
    campuspulse_start_session();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }

    session_destroy();
}