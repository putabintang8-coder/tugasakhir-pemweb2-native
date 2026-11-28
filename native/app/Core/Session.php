<?php
namespace Arsip\Core;

final class Session
{
    public static function start(): void
    {
        ini_set('session.use_strict_mode', '1');
        ini_set('session.use_only_cookies', '1');
        session_name('arsip_native');
        session_set_cookie_params(['path' => '/', 'httponly' => true, 'samesite' => 'Lax',
            'secure' => getenv('SESSION_SECURE') !== 'false' || ($_SERVER['HTTPS'] ?? '') === 'on']);
        session_start();
    }

    public static function login(int $id): void
    {
        session_regenerate_id(true);
        $_SESSION = ['user_id' => $id];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        unset($cookie['lifetime']);
        setcookie(session_name(), '', $cookie + ['expires' => time() - 3600]);
        session_destroy();
    }
}
