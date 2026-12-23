<?php

namespace App\Http\Controllers\Mantenimiento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RequerimientoController extends Controller
{
    public function create(): View
    {
        return view('Mantenimiento.subida_requerimientos');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero_requerimiento' => ['required', 'string', 'max:100'],
            'fecha' => ['required', 'date'],
            'hora' => ['required'],
            'centro_costo' => ['required', 'string', 'max:150'],
            'solicitante' => ['required', 'string', 'max:150'],
            'prioridad' => ['required', 'string', 'max:100'],
            'linea_produccion' => ['required', 'string', 'max:150'],
            'maquina_produccion' => ['required', 'string', 'max:150'],
            'tipo_requerimiento' => ['required', 'string', 'max:150'],
            'observaciones' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.producto' => ['required', 'string', 'max:200'],
            'items.*.caracteristicas' => ['nullable', 'string'],
            'items.*.cantidad' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $id = DB::table('mantenimiento_requerimientos')->insertGetId([
                'numero_requerimiento' => $validated['numero_requerimiento'],
                'fecha' => $validated['fecha'],
                'hora' => $validated['hora'],
                'centro_costo' => $validated['centro_costo'],
                'solicitante' => $validated['solicitante'],
                'prioridad' => $validated['prioridad'],
                'linea_produccion' => $validated['linea_produccion'],
                'maquina_produccion' => $validated['maquina_produccion'],
                'tipo_requerimiento' => $validated['tipo_requerimiento'],
                'observaciones' => $validated['observaciones'] ?? null,
                'created_by' => $request->user()?->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($validated['items'] as $item) {
                DB::table('mantenimiento_requerimiento_items')->insert([
                    'requerimiento_id' => $id,
                    'producto' => $item['producto'],
                    'caracteristicas' => $item['caracteristicas'] ?? null,
                    'cantidad' => $item['cantidad'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with('status', 'Requerimiento enviado correctamente.');
    }
}
