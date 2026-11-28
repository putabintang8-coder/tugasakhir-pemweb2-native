<?php

namespace App\Http\Controllers;

use App\Http\Requests\{EmailRequest, ResetRequest};
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class PasswordController
{
    public function send(EmailRequest $request)
    {
        Password::sendResetLink($request->validated() + ['is_active' => true]);
        return back()->with('status', 'Jika email terdaftar dan aktif, tautan pemulihan akan dikirim.');
    }

    public function reset(ResetRequest $request)
    {
        $status = Password::reset($request->validated() + ['is_active' => true], function (User $user, string $password) {
            $user->password_hash = $password;
            $user->setRememberToken(Str::random(60));
            $user->save();
            event(new PasswordReset($user));
        });
        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', 'Kata sandi telah diperbarui. Silakan masuk.')
            : back()->withErrors(['email' => 'Tautan pemulihan tidak berlaku atau sudah kedaluwarsa.']);
    }
}
