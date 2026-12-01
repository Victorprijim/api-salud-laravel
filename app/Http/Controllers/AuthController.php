<?php

namespace App\Http\Controllers;

use App\Models\Token;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        try {
            $datos = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:8',
                'peso' => 'nullable|numeric|min:1|max:400',
                'altura' => 'nullable|numeric|min:0.4|max:3',
                'alergias' => 'nullable|string',
            ]);

            $usuario = User::create([
                'name' => $datos['name'],
                'email' => $datos['email'],
                'password' => $datos['password'],
                'rol' => 'paciente',
                'peso' => $datos['peso'] ?? null,
                'altura' => $datos['altura'] ?? null,
                'alergias' => $datos['alergias'] ?? null,
            ]);

            $token = $this->crearToken($usuario);

            return $this->success('Usuario registrado correctamente', [
                'token' => $token,
                'usuario' => $usuario,
            ], 201);
        } catch (ValidationException $e) {
            return $this->error('Error de validación', $e->errors(), 422);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $datos = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);

            $usuario = User::where('email', $datos['email'])->first();

            if (! $usuario || ! password_verify($datos['password'], $usuario->getAuthPassword())) {
                return $this->error('Credenciales incorrectas', null, 401);
            }

            $token = $this->crearToken($usuario);

            return $this->success('Inicio de sesión correcto', [
                'token' => $token,
                'usuario' => $usuario,
            ]);
        } catch (ValidationException $e) {
            return $this->error('Error de validación', $e->errors(), 422);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $token = $request->attributes->get('api_token');

            if ($token instanceof Token) {
                $token->delete();
            }

            return $this->success('Sesión cerrada correctamente', null);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    private function crearToken(User $usuario): string
    {
        $valor = Str::random(64);

        while (Token::where('token', $valor)->exists()) {
            $valor = Str::random(64);
        }

        Token::create([
            'user_id' => $usuario->id,
            'token' => $valor,
        ]);

        return $valor;
    }
}
