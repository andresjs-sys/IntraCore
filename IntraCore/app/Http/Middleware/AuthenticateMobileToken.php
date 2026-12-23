<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMobileToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $plainToken = $request->bearerToken();

        if (! $plainToken) {
            return response()->json(['message' => 'Se requiere un token de acceso.'], 401);
        }

        $token = DB::table('mobile_access_tokens')
            ->where('token_hash', hash('sha256', $plainToken))
            ->where('expires_at', '>', now())
            ->first();
        $user = $token ? User::find($token->user_id) : null;

        if (! $token || ! $user?->estado) {
            return response()->json(['message' => 'La sesión no es válida o expiró.'], 401);
        }

        DB::table('mobile_access_tokens')
            ->where('id', $token->id)
            ->update(['last_used_at' => now()]);

        $request->setUserResolver(fn () => $user);
        $request->attributes->set('mobile_token_id', $token->id);

        return $next($request);
    }
}
