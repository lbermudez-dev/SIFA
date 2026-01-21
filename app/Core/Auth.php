<?php
namespace App\Core;

class Auth
{
    public static function user(): ?array
    {
        return Session::get('user');
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function can(string $permission): bool
    {
        $user = self::user();
        if (!$user) return false;

        $perms = $user['permissions'] ?? [];
        return in_array($permission, $perms, true);
    }
}
