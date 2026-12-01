<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class PacienteController extends Controller
{
    public function historial(Request $request): JsonResponse
    {
        try {
            $usuario = $request->user();
            $usuario->load(['historiales.medico']);
            $historial = $usuario->historiales->map(fn ($entrada) => $this->formatearHistorial($entrada));
            $usuario->unsetRelation('historiales');

            return $this->success('Datos médicos obtenidos correctamente', [
                'usuario' => $usuario,
                'historial' => $historial,
            ]);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    public function biometria(Request $request): JsonResponse
    {
        try {
            $datos = $request->validate([
                'peso' => 'required_without:altura|numeric|min:1|max:400',
                'altura' => 'required_without:peso|numeric|min:0.4|max:3',
            ]);

            $usuario = $request->user();

            if (array_key_exists('peso', $datos)) {
                $usuario->peso = $datos['peso'];
            }

            if (array_key_exists('altura', $datos)) {
                $usuario->altura = $datos['altura'];
            }

            $usuario->save();

            return $this->success('Datos biométricos actualizados correctamente', [
                'usuario' => $usuario->fresh(),
            ]);
        } catch (ValidationException $e) {
            return $this->error('Error de validación', $e->errors(), 422);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    private function formatearHistorial(mixed $entrada): array
    {
        return [
            'id' => $entrada->id,
            'fecha' => $entrada->fecha?->format('Y-m-d'),
            'diagnostico' => $entrada->diagnostico,
            'tratamiento' => $entrada->tratamiento,
            'observaciones' => $entrada->observaciones,
            'medico' => $entrada->medico ? [
                'id' => $entrada->medico->id,
                'name' => $entrada->medico->name,
                'email' => $entrada->medico->email,
            ] : null,
        ];
    }
}
