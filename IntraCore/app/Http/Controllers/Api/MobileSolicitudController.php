<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SolicitudEmpleado;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MobileSolicitudController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $solicitudes = SolicitudEmpleado::where('empleado_id', $request->user()->getKey())
            ->latest('solicitud_creada_at')
            ->get()
            ->map(fn (SolicitudEmpleado $solicitud) => [
                'id' => $solicitud->id,
                'tipo_solicitud' => $solicitud->tipo_solicitud,
                'fecha_inicio' => $solicitud->fecha_inicio?->toDateString(),
                'fecha_fin' => $solicitud->fecha_fin?->toDateString(),
                'motivo' => $solicitud->motivo,
                'origen' => $solicitud->origen,
                'estado' => $solicitud->estado,
                'datos_adicionales' => $solicitud->datos_adicionales,
                'creada_at' => $solicitud->solicitud_creada_at?->toIso8601String(),
            ]);

        return response()->json(['solicitudes' => $solicitudes]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tipo_solicitud' => ['required', Rule::in(['vacaciones', 'permiso', 'incapacidad', 'cesantias'])],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_fin' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'motivo' => ['nullable', 'string', 'max:3000'],
            'origen' => ['nullable', Rule::in(['enfermedad', 'accidente_trabajo', 'licencia_parental'])],
            'horas' => ['nullable', 'integer', 'min:1', 'max:8'],
            'motivo_retiro' => ['nullable', 'string', 'max:500'],
            'valor_retiro' => ['nullable', 'numeric', 'min:1'],
            'fondo_cesantias' => ['nullable', 'string', 'max:100'],
            'soportes' => ['nullable', 'array', 'max:5'],
            'soportes.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $type = $validated['tipo_solicitud'];
        $files = $request->file('soportes', []);
        $dateErrors = [];
        if (in_array($type, ['vacaciones', 'incapacidad'], true)) {
            foreach (['fecha_inicio', 'fecha_fin'] as $field) {
                if (empty($validated[$field])) {
                    $dateErrors[$field] = 'Este campo es obligatorio para este tipo de solicitud.';
                }
            }
        }
        if ($type === 'permiso' && empty($validated['fecha_inicio'])) {
            $dateErrors['fecha_inicio'] = 'La fecha es obligatoria para un permiso.';
        }
        if ($type === 'incapacidad' && empty($validated['origen'])) {
            $dateErrors['origen'] = 'El origen es obligatorio para una incapacidad.';
        }
        if ($type === 'incapacidad' && count($files) < 1) {
            $dateErrors['soportes'] = 'Adjunta al menos un soporte de incapacidad.';
        }
        if ($type === 'cesantias') {
            foreach (['motivo_retiro', 'valor_retiro', 'fondo_cesantias'] as $field) {
                if (empty($validated[$field])) {
                    $dateErrors[$field] = 'Este campo es obligatorio para cesantías.';
                }
            }
            if (count($files) < 3) {
                $dateErrors['soportes'] = 'Adjunta los tres documentos requeridos para cesantías.';
            }
        }
        if ($dateErrors !== []) {
            throw \Illuminate\Validation\ValidationException::withMessages($dateErrors);
        }

        $storedFiles = [];
        try {
            foreach ($files as $file) {
                $storedFiles[] = $file->store(
                    'solicitudes-empleados/'.$request->user()->getKey(),
                    'public',
                );
            }

            $additional = array_filter([
                'horas' => $validated['horas'] ?? null,
                'motivo_retiro' => $validated['motivo_retiro'] ?? null,
                'valor_retiro' => $validated['valor_retiro'] ?? null,
                'fondo_cesantias' => $validated['fondo_cesantias'] ?? null,
            ], fn ($value) => $value !== null && $value !== '');

            $motivo = trim((string) ($validated['motivo'] ?? ''));
            if ($motivo === '') {
                $motivo = $type === 'cesantias'
                    ? (string) $validated['motivo_retiro']
                    : 'Sin observaciones';
            }

            $solicitud = SolicitudEmpleado::create([
                'empleado_id' => $request->user()->getKey(),
                'tipo_solicitud' => $type,
                'fecha_inicio' => $validated['fecha_inicio'] ?? null,
                'fecha_fin' => $validated['fecha_fin'] ?? (
                    $type === 'permiso' ? ($validated['fecha_inicio'] ?? null) : null
                ),
                'motivo' => $motivo,
                'soporte' => $storedFiles[0] ?? null,
                'soportes' => $storedFiles ?: null,
                'origen' => $validated['origen'] ?? null,
                'datos_adicionales' => $additional ?: null,
                'estado' => 'solicitud_creada',
                'solicitud_creada_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($storedFiles);
            throw $exception;
        }

        return response()->json([
            'message' => 'Solicitud enviada correctamente.',
            'id' => $solicitud->getKey(),
            'estado' => $solicitud->estado,
        ], 201);
    }
}
