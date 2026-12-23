<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Services\ConciliacionDianSiesaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConciliacionDianSiesaController extends Controller
{
    public function index(Request $request): View
    {
        $page = max(1, (int) $request->integer('pagina', 1));
        $perPage = 20;

        $latestLots = DB::table('conciliacion_dian_siesa_lotes')
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('conciliacion_dian_siesa_lotes')
                    ->groupBy('origen');
            })
            ->orderBy('origen')
            ->get();

        $cross = $this->crossRows();
        $summary = collect($cross)->countBy('estado_cruce');
        $total = count($cross);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page = min($page, $lastPage);
        $rows = array_slice($cross, ($page - 1) * $perPage, $perPage);

        return view('contabilidad.cruce_fac_dian', [
            'latestLots' => $latestLots,
            'summary' => $summary,
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'lastPage' => $lastPage,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'origen' => ['required', 'in:DIAN,SIESA'],
        ]);

        $origin = $request->input('origen');
        $field = $origin === 'DIAN' ? 'archivo_dian' : 'archivo_siesa';
        $request->validate([
            $field => ['required', 'file', 'max:102400'],
        ]);

        $file = $request->file($field);
        $extension = strtolower($file->getClientOriginalExtension());
        if ($origin === 'DIAN' && $extension !== 'zip') {
            return back()->withErrors(['archivo_dian' => 'Para DIAN debe seleccionar un archivo ZIP.']);
        }
        if ($origin === 'SIESA' && !in_array($extension, ['xlsx', 'xls'], true)) {
            return back()->withErrors(['archivo_siesa' => 'Para Siesa debe seleccionar un archivo XLS o XLSX.']);
        }

        $import = $origin === 'DIAN'
            ? ConciliacionDianSiesaService::readDianZip($file->getRealPath())
            : ConciliacionDianSiesaService::readSiesaWorkbook($file->getRealPath());

        DB::transaction(function () use ($origin, $file, $import, $request) {
            $lotId = DB::table('conciliacion_dian_siesa_lotes')->insertGetId([
                'origen' => $origin,
                'nombre_archivo' => $file->getClientOriginalName(),
                'usuario' => $request->user()?->username,
                'registros' => count($import['records']),
                'ignorados' => (int) ($import['invalid_xml'] ?? $import['ignored_rows'] ?? 0),
                'procesado_en' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($origin === 'DIAN') {
                foreach ($import['records'] as $record) {
                    DB::table('conciliacion_dian_siesa_dian')->insert([
                        'lote_id' => $lotId,
                        'cufe' => $record['cufe'],
                        'numero_documento' => $record['numero_documento'] ?: null,
                        'fecha_emision' => $record['fecha_emision'] ?: null,
                        'emisor' => $record['emisor'] ?: null,
                        'nombre_archivo' => $record['nombre_archivo'] ?: null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            } else {
                foreach ($import['records'] as $record) {
                    DB::table('conciliacion_dian_siesa_siesa')->insert([
                        'lote_id' => $lotId,
                        'cufe' => $record['cufe'],
                        'numero_factura' => $record['numero_factura'] ?: null,
                        'estado_documento' => $record['estado_documento'] ?: null,
                        'acuse_recibido' => $record['acuse_recibido'],
                        'recibo_bien_servicio' => $record['recibo_bien_servicio'],
                        'aceptacion_expresa' => $record['aceptacion_expresa'],
                        'aceptacion_tacita' => $record['aceptacion_tacita'],
                        'reclamo' => $record['reclamo'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return back()->with('status', count($import['records']) . ' CUFE guardados para ' . $origin . '.');
    }

    private function crossRows(): array
    {
        $dianLot = DB::table('conciliacion_dian_siesa_lotes')->where('origen', 'DIAN')->latest('id')->value('id');
        $siesaLot = DB::table('conciliacion_dian_siesa_lotes')->where('origen', 'SIESA')->latest('id')->value('id');
        if (!$dianLot && !$siesaLot) {
            return [];
        }

        $dian = $dianLot ? DB::table('conciliacion_dian_siesa_dian')->where('lote_id', $dianLot)->get()->keyBy('cufe') : collect();
        $siesa = $siesaLot ? DB::table('conciliacion_dian_siesa_siesa')->where('lote_id', $siesaLot)->get()->keyBy('cufe') : collect();
        $rows = [];

        foreach ($dian->merge($siesa) as $cufe => $unused) {
            $d = $dian->get($cufe);
            $s = $siesa->get($cufe);
            if (!$d && $s) {
                $state = 'Solo en Siesa';
            } elseif ($d && !$s) {
                $state = 'Falta en Siesa';
            } elseif ($s->reclamo) {
                $state = 'Reclamo';
            } elseif ($s->acuse_recibido && $s->recibo_bien_servicio && ($s->aceptacion_expresa || $s->aceptacion_tacita)) {
                $state = 'Completa';
            } else {
                $state = 'Acuses pendientes';
            }

            $rows[] = [
                'cufe' => $cufe,
                'estado_cruce' => $state,
                'numero_documento' => $d?->numero_documento ?: $s?->numero_factura,
                'emisor' => $d?->emisor,
                'estado_documento' => $s?->estado_documento,
                'en_dian' => (bool) $d,
                'en_siesa' => (bool) $s,
                'acuse_recibido' => (bool) ($s?->acuse_recibido),
                'recibo_bien_servicio' => (bool) ($s?->recibo_bien_servicio),
                'aceptacion_expresa' => (bool) ($s?->aceptacion_expresa),
                'aceptacion_tacita' => (bool) ($s?->aceptacion_tacita),
                'reclamo' => (bool) ($s?->reclamo),
            ];
        }

        return $rows;
    }
}
