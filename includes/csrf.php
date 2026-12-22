<?php

declare(strict_types=1);

/**
 * CampusPulse CSRF Protection
 */

require_once __DIR__ . '/session.php';
require_once __DIR__ . '/functions.php';

/**
 * Generate or retrieve the current CSRF token.
 */
function campuspulse_csrf_token(): string
{
    campuspulse_start_session();

    if (
        empty($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token'])
    ) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

/**
 * Generate a hidden CSRF form field.
 */
function campuspulse_csrf_field(): string
{
    $token = campuspulse_csrf_token();

    return '<input type="hidden" name="csrf_token" value="'
        . campuspulse_escape($token)
        . '">';
}

/**
 * Validate a submitted CSRF token.
 */
function campuspulse_verify_csrf(): bool
{
    campuspulse_start_session();

    $submittedToken = $_POST['csrf_token'] ?? '';
    $storedToken = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !is_string($storedToken) ||
        $submittedToken === '' ||
        $storedToken === ''
    ) {
        return false;
    }

    return hash_equals($storedToken, $submittedToken);
}

/**
 * Reject invalid POST requests.
 */
function campuspulse_require_valid_csrf(): void
{
    if (!campuspulse_is_post()) {
        return;
    }

    if (!campuspulse_verify_csrf()) {
        http_response_code(403);

        exit('Invalid or expired security token.');
    }
}