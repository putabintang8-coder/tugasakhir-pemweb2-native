<?php
namespace Arsip\Core;

final class Validator
{
    public static function login(Request $request): array
    {
        $errors = [];
        $email = trim($request->text('email'));
        if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Masukkan alamat email yang valid.';
        }
        $password = $request->text('password');
        if ($password === '' || strlen($password) > 1024 || str_contains($password, "\0")) {
            $errors['password'] = 'Masukkan kata sandi yang valid.';
        }
        return $errors;
    }
}
