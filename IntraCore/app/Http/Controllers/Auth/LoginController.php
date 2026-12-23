<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
        ]);

        $username = strtolower(trim($credentials['username']));
        $key = 'login:'.$username.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'username' => 'Demasiados intentos. Intente nuevamente más tarde.',
            ]);
        }

        $user = User::whereRaw('LOWER(username) = ?', [$username])->first();

        $passwordValid = false;
        if ($user) {
            try {
                $passwordValid = str_starts_with($user->password, '$argon')
                    ? Hash::driver('argon')->check($credentials['password'], $user->password)
                    : Hash::check($credentials['password'], $user->password);
            } catch (RuntimeException) {
                $passwordValid = false;
            }
        }

        if (! $user
            || ! $user->estado
            || ($user->locked_until && $user->locked_until->isFuture())
            || ! $passwordValid) {
            RateLimiter::hit($key, 900);
            if ($user) {
                $user->increment('failed_attempts');
                if ($user->failed_attempts >= 5) {
                    $user->forceFill(['locked_until' => now()->addMinutes(15)])->save();
                }
            }

            throw ValidationException::withMessages([
                'username' => 'Las credenciales no son válidas o la cuenta no está habilitada.',
            ]);
        }

        RateLimiter::clear($key);
        $user->forceFill(['failed_attempts' => 0, 'locked_until' => null])->save();
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
