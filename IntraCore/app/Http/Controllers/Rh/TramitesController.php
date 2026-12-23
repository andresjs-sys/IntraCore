<?php

namespace App\Http\Controllers\Rh;

use App\Http\Controllers\Controller;
use App\Models\SolicitudEmpleado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TramitesController extends Controller
{
    public function index(): View
    {
        $pendingValidation = SolicitudEmpleado::with('empleado')
            ->where('estado', 'visto_bueno_jefe')
            ->latest('visto_bueno_jefe_at')
            ->get();

        $counts = [
            'pending_validation' => $pendingValidation->count(),
            'open_consultations' => 0,
            'with_managers' => SolicitudEmpleado::where('estado', 'solicitud_creada')->count(),
            'resolved' => SolicitudEmpleado::whereIn('estado', ['autorizado', 'rechazado'])->count(),
        ];

        return view('rh.tramites', compact('pendingValidation', 'counts'));
    }

    public function approve(Request $request, SolicitudEmpleado $solicitud): RedirectResponse
    {
        if ($solicitud->estado !== 'visto_bueno_jefe') {
            return back()->with('status', 'Esta solicitud ya fue procesada por Talento Humano.');
        }

        $solicitud->update([
            'estado' => 'autorizado',
            'talento_humano_id' => $request->user()->id,
            'autorizacion_talento_humano_at' => $solicitud->autorizacion_talento_humano_at ?: now(),
            'autorizado_at' => now(),
        ]);

        return back()->with('status', 'Solicitud validada y registrada.');
    }

    public function reject(Request $request, SolicitudEmpleado $solicitud): RedirectResponse
    {
        $solicitud->update([
            'estado' => 'rechazado',
            'rechazado_at' => now(),
            'rechazado_por_id' => $request->user()->id,
        ]);

        return back()->with('status', 'Solicitud devuelta.');
    }
}
