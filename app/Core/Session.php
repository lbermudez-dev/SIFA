<?php
namespace App\Core;

class Session
{
   /* public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }*/

    public static function start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'path' => '/',     // importante: que sirva también bajo /SIFA
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}



    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function destroy(): void
    {
        if (session_status() !== PHP_SESSION_NONE) {
            session_destroy();
        }
        $_SESSION = [];
    }
}
