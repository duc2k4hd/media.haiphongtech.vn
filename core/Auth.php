<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Xác thực session cho /admin, phân quyền admin/editor, giới hạn đăng nhập sai. */
final class Auth
{
    public const MAX_ATTEMPTS = 5;
    public const WINDOW_MINUTES = 15;
    private const IDLE_SECONDS = 7200;

    /** @var array<string, mixed>|null */
    private static ?array $user = null;

    public static function hash(string $password): string
    {
        return password_hash($password, self::algorithm());
    }

    private static function algorithm(): string
    {
        return defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    }

    public static function tooManyAttempts(string $email): bool
    {
        $count = (int) Database::instance()->value(
            'SELECT COUNT(*) FROM login_attempts
             WHERE (ip_address = :ip OR email = :email)
               AND attempted_at > (NOW() - INTERVAL ' . self::WINDOW_MINUTES . ' MINUTE)',
            ['ip' => Request::ip(), 'email' => mb_strtolower($email)]
        );
        return $count >= self::MAX_ATTEMPTS;
    }

    public static function attempt(string $email, string $password): bool
    {
        $db = Database::instance();
        $email = mb_strtolower(trim($email));
        $user = $db->fetch('SELECT * FROM users WHERE email = :email AND is_active = 1 LIMIT 1', ['email' => $email]);

        // Email không tồn tại vẫn băm một lần để thời gian phản hồi không lộ tài khoản.
        $valid = $user !== null
            ? password_verify($password, (string) $user['password_hash'])
            : self::hash($password) === '';
        if (!$valid) {
            $db->insert('login_attempts', ['email' => mb_substr($email, 0, 190), 'ip_address' => Request::ip()]);
            return false;
        }

        if (password_needs_rehash((string) $user['password_hash'], self::algorithm())) {
            $db->update('users', ['password_hash' => self::hash($password)], 'id', (int) $user['id']);
        }
        $db->run('DELETE FROM login_attempts WHERE email = :email OR attempted_at < (NOW() - INTERVAL 1 DAY)', ['email' => $email]);
        $db->run('UPDATE users SET last_login_at = NOW() WHERE id = :id', ['id' => (int) $user['id']]);

        Session::start();
        session_regenerate_id(true);
        Csrf::rotate();
        Session::put('user_id', (int) $user['id']);
        Session::put('last_seen', time());
        self::$user = null;
        return true;
    }

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        if (self::$user !== null) {
            return self::$user;
        }
        $id = Session::get('user_id');
        if (!is_int($id)) {
            return null;
        }
        if (time() - (int) Session::get('last_seen', 0) > self::IDLE_SECONDS) {
            self::logout();
            return null;
        }
        $user = Database::instance()->fetch(
            'SELECT id, full_name, email, role, avatar, is_active, must_change_password FROM users WHERE id = :id AND is_active = 1',
            ['id' => $id]
        );
        if ($user === null) {
            self::logout();
            return null;
        }
        Session::put('last_seen', time());
        return self::$user = $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user === null ? null : (int) $user['id'];
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    public static function logout(): void
    {
        Session::start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 3600,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?: 'Lax',
            ]);
        }
        session_destroy();
        self::$user = null;
    }
}
