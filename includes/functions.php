<?php

declare(strict_types=1);

/**
 * CampusPulse Shared Helper Functions
 */

require_once __DIR__ . '/init.php';

/**
 * Safely escape output before displaying it in HTML.
 */
function campuspulse_escape(
    string|int|float|null $value
): string {
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Generate an application URL.
 */
function campuspulse_url(string $path = ''): string
{
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * Redirect to another application page.
 */
function campuspulse_redirect(string $path): never
{
    header('Location: ' . campuspulse_url($path));
    exit;
}

/**
 * Check whether the current request uses POST.
 */
function campuspulse_is_post(): bool
{
    return strtoupper(
        $_SERVER['REQUEST_METHOD'] ?? 'GET'
    ) === 'POST';
}

/**
 * Retrieve the current request method.
 */
function campuspulse_request_method(): string
{
    return strtoupper(
        $_SERVER['REQUEST_METHOD'] ?? 'GET'
    );
}

/**
 * Check whether the current application environment
 * is development.
 */
function campuspulse_is_development(): bool
{
    return APP_ENV === 'development';
}