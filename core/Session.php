<?php
namespace core;
class Session {
    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }

    public static function set($key, $values) {
        $_SESSION[$key] = $values;
    }

    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }

    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    public static function regenerate() {
        session_regenerate_id(true);
    }

    public static function destroy() {
        $_SESSION = [];
        session_destroy();
    }
}