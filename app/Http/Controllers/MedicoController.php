<?php

namespace App\Http\Controllers;

use App\Models\Historial;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class MedicoController extends Controller
{
    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $paciente = $this->obtenerPaciente($id);

            if (! $paciente) {
                return $this->error('Paciente no encontrado', null, 404);
            }

            $paciente->load(['historiales.medico']);
            $historial = $paciente->historiales->map(fn ($entrada) => $this->formatearHistorial($entrada));
            $paciente->unsetRelation('historiales');

            return $this->success('Ficha del paciente obtenida correctamente', [
                'usuario' => $paciente,
                'historial' => $historial,
            ]);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    public function storeHistorial(Request $request, int $id): JsonResponse
    {
        try {
            $paciente = $this->obtenerPaciente($id);

            if (! $paciente) {
                return $this->error('Paciente no encontrado', null, 404);
            }

            $datos = $request->validate([
                'fecha' => 'required|date',
                'diagnostico' => 'required|string|max:255',
                'tratamiento' => 'required|string',
                'observaciones' => 'nullable|string',
            ]);

            $entrada = Historial::create([
                'paciente_id' => $paciente->id,
                'medico_id' => $request->user()->id,
                'fecha' => $datos['fecha'],
                'diagnostico' => $datos['diagnostico'],
                'tratamiento' => $datos['tratamiento'],
                'observaciones' => $datos['observaciones'] ?? null,
            ]);

            $entrada->load('medico');

            return $this->success('Entrada de historial creada correctamente', [
                'historial' => $this->formatearHistorial($entrada),
            ], 201);
        } catch (ValidationException $e) {
            return $this->error('Error de validación', $e->errors(), 422);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    public function alergias(Request $request, int $id): JsonResponse
    {
        try {
            $paciente = $this->obtenerPaciente($id);

            if (! $paciente) {
                return $this->error('Paciente no encontrado', null, 404);
            }

            $datos = $request->validate([
                'alergias' => 'nullable|string',
            ]);

            $paciente->alergias = $datos['alergias'] ?? null;
            $paciente->save();

            return $this->success('Alergias actualizadas correctamente', [
                'usuario' => $paciente->fresh(),
            ]);
        } catch (ValidationException $e) {
            return $this->error('Error de validación', $e->errors(), 422);
        } catch (Throwable $e) {
            return $this->error('Error interno del servidor', null, 500);
        }
    }

    private function obtenerPaciente(int $id): ?User
    {
        return User::where('id', $id)->where('rol', 'paciente')->first();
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
