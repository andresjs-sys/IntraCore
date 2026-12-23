<?php

namespace App\Http\Controllers\Produccion;

use App\Http\Controllers\Controller;
use App\Models\SolicitudEmpleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SolicitudAprobacionController extends Controller
{
    public function index(): View
    {
        $pendingRequests = SolicitudEmpleado::with('empleado')
            ->where('estado', 'solicitud_creada')
            ->latest('solicitud_creada_at')
            ->get();

        $recentRequests = collect();
        if (Schema::hasTable('solicitudes_empleados')) {
            $recentRequests = SolicitudEmpleado::with('empleado')
                ->whereIn('estado', ['autorizado', 'rechazado'])
                ->orderByRaw("COALESCE(autorizado_at, rechazado_at) DESC")
                ->limit(5)
                ->get();
        }

        return view('produccion.aprobaciones', compact('pendingRequests', 'recentRequests'));
    }

    public function approve(Request $request, SolicitudEmpleado $solicitud): RedirectResponse
    {
        if ($solicitud->estado !== 'solicitud_creada') {
            return back()->with('status', 'Esta solicitud ya fue procesada por el jefe de área.');
        }

        $solicitud->update([
            'estado' => 'visto_bueno_jefe',
            'jefe_area_id' => $request->user()->id,
            'visto_bueno_jefe_at' => now(),
        ]);

        return back()->with('status', 'Solicitud actualizada correctamente.');
    }

    public function reject(Request $request, SolicitudEmpleado $solicitud): RedirectResponse
    {
        $solicitud->update([
            'estado' => 'rechazado',
            'rechazado_at' => now(),
            'rechazado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Solicitud rechazada.');
    }
}
