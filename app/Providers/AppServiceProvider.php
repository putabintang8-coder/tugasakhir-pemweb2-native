<?php

namespace App\Providers;

use App\Models\{AuditLog, User};
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\{DB, Event, Gate, RateLimiter};
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('processLoans', fn (User $user) => $user->is_active && $user->role->name === 'arsiparis');
        Gate::define('dashboard', fn (User $user) => $user->is_active);
        foreach (config('archive.sections') as $key => $section) {
            Gate::define($key, fn (User $user) => $user->is_active && in_array($user->role->name, $section['roles'], true));
        }
        RateLimiter::for('access', function (Request $request) {
            $email = $request->input('email');
            $key = is_string($email) ? strtolower(trim($email)) : '';
            return [
                Limit::perMinute(30)->by('ip:'.$request->ip()),
                Limit::perMinute(5)->by('account:'.$key.'|'.$request->ip()),
            ];
        });
        Event::listen(Login::class, function (Login $event) {
            DB::transaction(function () use ($event) {
                $event->user->update(['last_login_at' => now()]);
                AuditLog::create(['user_id' => $event->user->id, 'action' => 'login', 'ip_address' => request()->ip()]);
            });
        });
        ResetPassword::toMailUsing(function (User $user, string $token) {
            $url = rtrim(config('app.url'), '/').route('password.reset', ['token' => $token, 'email' => $user->email], false);
            return (new MailMessage)->subject('Atur ulang kata sandi')->greeting('Halo, '.$user->name)
                ->line('Gunakan tautan ini untuk mengatur ulang kata sandi akun arsip Anda.')
                ->action('Atur ulang kata sandi', $url)->salutation('Web Arsip Digital');
        });
    }
}
