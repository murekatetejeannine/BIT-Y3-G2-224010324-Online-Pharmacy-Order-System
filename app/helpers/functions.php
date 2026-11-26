<?php
/**
 * app/helpers/functions.php
 * Purpose: small reusable functions used by controllers and views.
 */

/** Escape output before placing it into HTML (XSS protection). */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/** Build a URL inside this application. */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Send the browser to another application page. */
function redirect(string $path): void
{
    header('Location: ' . url($path));
    exit;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

/** State-changing pages must be reached with POST. */
function require_post(): void
{
    if (!is_post()) {
        http_response_code(405);
        exit('Method Not Allowed');
    }
}

/** Store a one-time message for the next page (Post-Redirect-Get pattern). */
function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/** Read and remove all waiting flash messages. */
function take_flashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

/** Remember submitted form values when validation fails. */
function set_old(array $values): void
{
    $_SESSION['old'] = $values;
}

function take_old(): array
{
    $old = $_SESSION['old'] ?? [];
    unset($_SESSION['old']);
    return $old;
}

/** Return an escaped old input value for a form field. */
function old_value(string $key, string $default = ''): string
{
    return e($_SESSION['old'][$key] ?? $default);
}

function money($amount): string
{
    return number_format((float) $amount, 2);
}

/** All order statuses, in workflow order. */
function order_statuses(): array
{
    return ['pending', 'awaiting_prescription', 'under_verification', 'approved',
            'rejected', 'processing', 'dispatched', 'delivered', 'cancelled'];
}

function status_label(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}

function status_class(string $status): string
{
    return 'badge badge-' . str_replace('_', '-', $status);
}

/**
 * Valid status transitions. Business rule: nothing may move to dispatched
 * until every required prescription has been approved (checked in Order model).
 */
function allowed_transitions(string $status): array
{
    $map = [
        'pending'              => ['approved', 'rejected', 'awaiting_prescription', 'cancelled'],
        'awaiting_prescription'=> ['under_verification', 'rejected', 'cancelled'],
        'under_verification'   => ['approved', 'rejected', 'cancelled'],
        'approved'             => ['processing', 'rejected', 'cancelled'],
        'rejected'             => ['cancelled'],
        'processing'           => ['dispatched', 'cancelled'],
        'dispatched'           => ['delivered'],
        'delivered'            => [],
        'cancelled'            => [],
    ];
    return $map[$status] ?? [];
}

/** A medicine is low on stock when stock is above 0 but at or below this value. */
function low_stock_threshold(): int
{
    return 10;
}

/** Render a flash message box (called from the layout header). */
function render_flashes(): void
{
    foreach (take_flashes() as $flash) {
        echo '<div class="alert alert-' . e($flash['type']) . '">' . e($flash['message']) . '</div>';
    }
}
