<?php
/**
 * app/controllers/AuthController.php
 * Purpose: registration, login, logout and profile updates.
 */
class AuthController
{
    public static function register(): void
    {
        require_post();
        require_csrf();

        $username = field('username');
        $email = field('email');
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if (!valid_username($username)) {
            add_error($errors, 'username', 'Use 3-80 letters, numbers, spaces, dots, dashes or underscores.');
        }
        if (!valid_email($email)) {
            add_error($errors, 'email', 'Enter a valid email address.');
        } elseif (User::emailExists($email)) {
            add_error($errors, 'email', 'That email is already registered.');
        }
        if (strlen($password) < 8) {
            add_error($errors, 'password', 'Password must be at least 8 characters.');
        }
        if ($password !== $confirm) {
            add_error($errors, 'confirm_password', 'The passwords do not match.');
        }

        if ($errors) {
            set_old(['username' => $username, 'email' => $email]);
            $_SESSION['errors'] = $errors;
            flash('error', 'Please correct the highlighted fields.');
            redirect('register.php');
        }

        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        User::createCustomer($username, $email, $hash);

        unset($_SESSION['errors']);
        flash('success', 'Account created. Please log in.');
        redirect('login.php');
    }

    public static function login(): void
    {
        require_post();
        require_csrf();

        $email = field('email');
        $password = (string) ($_POST['password'] ?? '');

        if (!valid_email($email) || $password === '') {
            set_old(['email' => $email]);
            flash('error', 'Enter a valid email and password.');
            redirect('login.php');
        }

        $user = attempt_login($email, $password);
        if (!$user) {
            set_old(['email' => $email]);
            flash('error', 'Invalid email or password.');
            redirect('login.php');
        }

        login_user($user);
        flash('success', 'Welcome back, ' . $user['username'] . '.');
        redirect($user['role'] === 'pharmacist'
            ? 'pharmacist/dashboard.php'
            : 'customer/dashboard.php');
    }

    public static function logout(): void
    {
        require_post();
        require_csrf();
        logout_user();
        redirect('login.php');
    }

    public static function updateProfile(): void
    {
        require_login();
        require_post();
        require_csrf();

        $userId = current_user_id();
        $account = User::findById($userId);
        if (!$account) {
            flash('error', 'Account not found.');
            redirect('profile.php');
        }

        $username = field('username');
        $email = field('email');
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
        $errors = [];

        if (!valid_username($username)) {
            add_error($errors, 'username', 'Use 3-80 letters, numbers, spaces, dots, dashes or underscores.');
        }
        if (!valid_email($email)) {
            add_error($errors, 'email', 'Enter a valid email address.');
        } elseif (User::emailExists($email, $userId)) {
            add_error($errors, 'email', 'That email belongs to another account.');
        }
        if ($newPassword !== '') {
            if (strlen($newPassword) < 8) {
                add_error($errors, 'new_password', 'New password must be at least 8 characters.');
            }
            if ($newPassword !== $confirmPassword) {
                add_error($errors, 'confirm_password', 'The new passwords do not match.');
            }
            if (!password_verify($currentPassword, $account['password_hash'])) {
                add_error($errors, 'current_password', 'Current password is incorrect.');
            }
        }

        if ($errors) {
            $_SESSION['errors'] = $errors;
            set_old(['username' => $username, 'email' => $email]);
            flash('error', 'Please correct the highlighted fields.');
            redirect('profile.php');
        }

        $hash = $newPassword !== ''
            ? password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12])
            : null;

        User::updateProfile($userId, $username, $email, $hash);
        $_SESSION['user']['username'] = $username;
        unset($_SESSION['errors']);
        flash('success', 'Profile updated.');
        redirect('profile.php');
    }

    /** Shared helper for views: read and clear per-field validation errors. */
    public static function takeErrors(): array
    {
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        return $errors;
    }
}
