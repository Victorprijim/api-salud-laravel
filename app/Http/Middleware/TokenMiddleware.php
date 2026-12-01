<?php

namespace App\Http\Middleware;

use App\Models\Token;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TokenMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $valor = $request->bearerToken() ?: $request->input('token');

        if (! is_string($valor) || $valor === '') {
            return response()->json([
                'success' => false,
                'message' => 'Token no válido o no proporcionado',
                'data' => null,
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        $token = Token::with('user')->where('token', $valor)->first();

        if (! $token || ! $token->user) {
            return response()->json([
                'success' => false,
                'message' => 'Token no válido o no proporcionado',
                'data' => null,
            ], 401, [], JSON_UNESCAPED_UNICODE);
        }

        $request->attributes->set('api_token', $token);
        $request->setUserResolver(fn () => $token->user);

        return $next($request);
    }
}
