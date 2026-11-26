<?php
/**
 * app/helpers/csrf.php
 * Purpose: create and verify per-session CSRF tokens (Day 10 pattern).
 */

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** Put this hidden field in every state-changing form. */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Accept the token from a normal POST field or from the X-CSRF-Token header
 * used by Fetch requests. hash_equals avoids timing attacks.
 */
function verify_csrf(): bool
{
    $token = $_POST['csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return is_string($token) && $token !== ''
        && hash_equals($_SESSION['csrf'] ?? '', $token);
}

/** Stop immediately when a mutation request has no valid token. */
function require_csrf(): void
{
    if (!verify_csrf()) {
        http_response_code(403);
        exit('Forbidden: invalid CSRF token.');
    }
}
