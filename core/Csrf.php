<?php

declare(strict_types=1);

namespace Core;

defined('HPT_APP') or exit;

/** Sinh và xác thực CSRF token theo session. */
final class Csrf
{
    private const KEY = '_csrf';

    public static function token(): string
    {
        $token = Session::get(self::KEY);
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::put(self::KEY, $token);
        }
        return $token;
    }

    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $token): bool
    {
        $expected = Session::get(self::KEY);
        return is_string($expected) && is_string($token) && $token !== '' && hash_equals($expected, $token);
    }

    public static function fromRequest(): ?string
    {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? (Request::all()['_token'] ?? null);
        return is_string($token) ? $token : null;
    }

    public static function rotate(): void
    {
        Session::forget(self::KEY);
    }
}
