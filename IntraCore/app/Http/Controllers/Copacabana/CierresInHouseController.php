<?php

namespace App\Http\Controllers\Copacabana;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CierresInHouseController extends Controller
{
    public function index(): View
    {
        abort_unless(auth()->user()?->isAdministrator() || auth()->user()?->canViewSubmenu('/copacabana/cierres-in-house'), 403);
        $records = DB::table('copacabana.cierres_inhouse_haceb')
            ->orderBy('fecha')
            ->get();

        $personas = [];
        $responsable = '';
        $reportes = [];

        foreach ($records as $record) {
            $cabecera = json_decode((string) $record->cabecera, true) ?: [];
            $filas = json_decode((string) $record->filas, true) ?: [];
            $personas = $cabecera['personas'] ?? $personas;
            $responsable = $cabecera['responsable'] ?? $responsable;
            $reportes[(string) $record->fecha] = [
                'filas' => $filas,
                'responsable' => $cabecera['responsable'] ?? '',
                'entregados' => $cabecera['entregados'] ?? '',
                'cerrado' => (bool) $record->cerrado,
            ];
        }

        return view('copacabana.cierres', [
            'state' => [
                'personas' => $personas,
                'reportes' => $reportes,
                'responsable' => $responsable,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless(auth()->user()?->isAdministrator() || auth()->user()?->canViewSubmenu('/copacabana/cierres-in-house'), 403);
        $validated = $request->validate([
            'fecha' => ['required', 'date_format:Y-m-d'],
            'cerrado' => ['sometimes', 'boolean'],
            'cabecera' => ['required', 'array'],
            'filas' => ['present', 'array'],
        ]);

        $cabecera = $validated['cabecera'];
        $filas = $validated['filas'];

        DB::table('copacabana.cierres_inhouse_haceb')->updateOrInsert(
            ['fecha' => $validated['fecha']],
            [
                'cerrado' => $validated['cerrado'] ?? false,
                'cabecera' => json_encode($cabecera, JSON_UNESCAPED_UNICODE),
                'filas' => json_encode($filas, JSON_UNESCAPED_UNICODE),
                'created_by' => $request->user()->id,
                'updated_at' => now(),
            ]
        );

        return response()->json(['ok' => true]);
    }
}
