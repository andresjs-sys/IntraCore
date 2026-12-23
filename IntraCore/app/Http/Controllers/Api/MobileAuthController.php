<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class MobileAuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'usuario' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string'],
            'portal' => ['nullable', 'string', 'in:colaborador,jefe'],
        ]);

        $username = strtolower(trim($credentials['usuario']));
        $key = 'mobile-login:'.$username.'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'usuario' => 'Demasiados intentos. Intente nuevamente en 15 minutos.',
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

            return response()->json([
                'message' => 'Las credenciales no son válidas o la cuenta no está habilitada.',
            ], 401);
        }

        RateLimiter::clear($key);
        $user->forceFill(['failed_attempts' => 0, 'locked_until' => null])->save();

        $plainToken = Str::random(64);
        DB::table('mobile_access_tokens')->insert([
            'user_id' => $user->getKey(),
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(30),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'token' => $plainToken,
            'user' => [
                'id' => (string) $user->getKey(),
                'nombre' => $user->nombre_etiqueta ?: $user->username,
                'cargo' => $user->rol,
                'area' => $user->area,
                'portal' => $credentials['portal'] ?? 'colaborador',
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        DB::table('mobile_access_tokens')
            ->where('id', $request->attributes->get('mobile_token_id'))
            ->delete();

        return response()->json(['message' => 'Sesión cerrada correctamente.']);
    }
}
