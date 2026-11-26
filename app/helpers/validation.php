<?php
/**
 * app/helpers/validation.php
 * Purpose: reusable server-side validation rules (client validation is never trusted).
 */

/** Read a trimmed POST/GET field safely. */
function field(string $key, ?array $source = null): string
{
    $source = $source ?? $_POST;
    return trim((string) ($source[$key] ?? ''));
}

function valid_email(string $value): bool
{
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
}

function valid_username(string $value): bool
{
    return strlen($value) >= 3
        && strlen($value) <= 80
        && preg_match('/^[A-Za-z0-9._ -]+$/', $value) === 1;
}

function valid_price(string $value): bool
{
    return is_numeric($value) && (float) $value >= 0 && (float) $value <= 999999;
}

function valid_quantity(string $value): bool
{
    return filter_var($value, FILTER_VALIDATE_INT) !== false && (int) $value > 0;
}

function valid_phone(string $value): bool
{
    return preg_match('/^\+?[0-9 ]{7,20}$/', $value) === 1;
}

/** Add an error message to a field-keyed error array. */
function add_error(array &$errors, string $field, string $message): void
{
    if (!isset($errors[$field])) {
        $errors[$field] = $message;
    }
}
