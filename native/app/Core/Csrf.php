<?php
namespace Arsip\Core;

final class Csrf
{
    public static function token(): string
    {
        return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    }

    public static function accepts(Request $request): bool
    {
        return isset($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $request->text('_token'));
    }
}
