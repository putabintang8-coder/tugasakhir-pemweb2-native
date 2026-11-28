<?php
namespace Arsip\Controllers;

use Arsip\Core\{Auth, Request, Response, Session, Validator, View};
use Arsip\Services\LoginService;

final readonly class SessionController
{
    public function __construct(private Auth $auth) {}

    public function form(Request $request, ?array $user): Response
    {
        return $user ? Response::redirect('/dashboard') : View::page('login', 'Masuk ke akun');
    }

    public function login(Request $request): Response
    {
        $email = trim($request->text('email'));
        $errors = Validator::login($request);
        if ($errors) {
            return View::page('login', 'Masuk ke akun', compact('email', 'errors'), 422);
        }
        [$status, $id] = (new LoginService($this->auth->db()))->attempt($email, $request->text('password'), $request->ip);
        if ($id === null) {
            $message = $status === 429 ? 'Terlalu banyak percobaan. Coba lagi dalam lima menit.' : 'Email atau kata sandi salah, atau akun tidak aktif.';
            return View::page('login', 'Masuk ke akun', compact('email', 'message'), $status);
        }
        Session::login($id);
        return Response::redirect('/dashboard');
    }

    public function logout(): Response
    {
        Session::logout();
        return Response::redirect('/masuk');
    }
}
