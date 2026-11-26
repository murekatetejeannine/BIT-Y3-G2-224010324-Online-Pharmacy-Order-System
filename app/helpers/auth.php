<?php
/**
 * app/helpers/auth.php
 * Purpose: session-based authentication helpers and role checks.
 */

/** Return the logged-in user as ['id','username','role'] or null. */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function current_role(): ?string
{
    $user = current_user();
    return $user['role'] ?? null;
}

function current_user_id(): int
{
    return (int) (current_user()['id'] ?? 0);
}

/** Send a guest to the login page. */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

/** Server-side role check: hiding a button is not enough. */
function require_role(string $role): void
{
    require_login();
    if (current_role() !== $role) {
        http_response_code(403);
        require_once __DIR__ . '/../bootstrap.php';
        $pageTitle = 'Access denied';
        require __DIR__ . '/../../views/layouts/header.php';
        echo '<section class="content-section"><div class="container">'
           . '<div class="alert alert-error">You do not have permission to view this page.</div>'
           . '<a class="btn btn-primary" href="' . e(url('index.php')) . '">Back to home</a>'
           . '</div></section>';
        require __DIR__ . '/../../views/layouts/footer.php';
        exit;
    }
}

/** Check credentials with password_verify() and return the user row or null. */
function attempt_login(string $email, string $password): ?array
{
    $stmt = db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }
    return null;
}

/** Fix session fixation by changing the session ID after a successful login. */
function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'       => (int) $user['user_id'],
        'username' => $user['username'],
        'role'     => $user['role'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'],
                  $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
