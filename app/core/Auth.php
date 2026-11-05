<?php
/** Autentikasi admin sederhana (dummy) berbasis session. */
class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['admin']);
    }

    public static function attempt(string $username, string $password): bool
    {
        $admin = config('admin');
        if (hash_equals($admin['username'], $username) && hash_equals($admin['password'], $password)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            return true;
        }
        return false;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: ' . url('/admin/login'));
            exit;
        }
    }
}
