<?php
declare(strict_types=1);

/**
 * CSRF token helpers.
 * A token is stored in the session and required on state-changing POSTs.
 */

// 1. Give the form a secret token (we keep a copy in the session)
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // If the session has no token yet, make a new random one
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// 2. Check the token sent by the form matches the one in the session
function csrf_validate(?string $token): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    // No token sent, or no token in the session => reject
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }

    // hash_equals: safe way to compare two secret strings
    return hash_equals($_SESSION['csrf_token'], $token);
}