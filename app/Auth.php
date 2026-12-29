<?php
/**
 * Admin authentication with brute-force throttling.
 */

declare(strict_types=1);

final class Auth
{
    private const MAX_ATTEMPTS = 5;
    private const LOCK_SECONDS = 600;

    public static function attempt(string $email, string $password): bool
    {
        if (self::lockedFor() > 0) {
            return false;
        }

        $admin = Database::one('SELECT * FROM admins WHERE email = ? LIMIT 1', [strtolower(trim($email))]);

        if (!$admin || !password_verify($password, $admin['password'])) {
            $_SESSION['_login_fails'] = ($_SESSION['_login_fails'] ?? 0) + 1;
            if ($_SESSION['_login_fails'] >= self::MAX_ATTEMPTS) {
                $_SESSION['_login_lock'] = time() + self::LOCK_SECONDS;
            }
            return false;
        }

        if (password_needs_rehash($admin['password'], PASSWORD_DEFAULT)) {
            Database::update('admins', ['password' => password_hash($password, PASSWORD_DEFAULT)], (int) $admin['id']);
        }

        unset($_SESSION['_login_fails'], $_SESSION['_login_lock']);
        session_regenerate_id(true);

        $_SESSION['admin'] = [
            'id'    => (int) $admin['id'],
            'name'  => $admin['name'],
            'email' => $admin['email'],
            'role'  => $admin['role'],
        ];

        Database::run('UPDATE admins SET last_login = NOW() WHERE id = ?', [(int) $admin['id']]);
        return true;
    }

    /** Seconds remaining on the lockout, or 0. */
    public static function lockedFor(): int
    {
        $until = (int) ($_SESSION['_login_lock'] ?? 0);
        return $until > time() ? $until - time() : 0;
    }

    public static function user(): ?array
    {
        return $_SESSION['admin'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['admin']);
    }

    public static function isSuper(): bool
    {
        return (self::user()['role'] ?? '') === 'super';
    }

    public static function require(): void
    {
        if (!self::check()) {
            $_SESSION['_intended'] = $_SERVER['REQUEST_URI'] ?? '';
            redirect('admin/login');
        }
    }

    public static function requireSuper(): void
    {
        self::require();
        if (!self::isSuper()) {
            http_response_code(403);
            exit('Only a super administrator can do this.');
        }
    }

    public static function logout(): void
    {
        unset($_SESSION['admin']);
        session_regenerate_id(true);
    }
}
