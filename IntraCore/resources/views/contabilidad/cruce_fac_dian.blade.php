<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Conciliación DIAN vs Siesa | IntraCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @media (min-width: 1024px) {
            body { overflow: hidden; }
            #reconciliation-main { height: 100vh; overflow: hidden; }
            #reconciliation-page {
                height: calc(100vh - 78px);
                min-height: 0;
                overflow: hidden;
                display: flex;
                flex-direction: column;
            }
            #reconciliation-result {
                min-height: 0;
                flex: 1;
                display: flex;
                flex-direction: column;
            }
            #reconciliation-table-wrap {
                min-height: 0;
                flex: 1;
                overflow: auto;
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F3F6F6] font-sans text-[#27343A]">
@include('partials.sidebar')

<main id="reconciliation-main" class="min-h-screen lg:pl-[260px]">
    <header class="flex h-[78px] shrink-0 items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-7">
        <button type="button" data-intracore-menu class="grid h-10 w-10 place-items-center text-2xl lg:hidden" aria-label="Abrir navegación">☰</button>
        <div class="min-w-0">
            <h1 class="text-xl font-bold">Conciliación DIAN vs Siesa</h1>
            <p class="truncate text-xs text-slate-500">Cruce de CUFE de facturas electrónicas y reporte de recepción Siesa.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>

    <div id="reconciliation-page" class="p-3 sm:p-4 lg:p-5">
        @if(session('status'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <section class="grid shrink-0 grid-cols-1 gap-3 md:grid-cols-2">
            <article class="rounded-xl border border-slate-200 bg-white p-3">
                <h2 class="font-bold">1. Cargar archivo ZIP de la DIAN</h2>
                <p class="mt-1 text-xs text-slate-500">Se leen XML dentro del ZIP y ZIP internos. Los PDF se ignoran.</p>
                <form class="mt-2 flex items-center gap-2" method="POST" action="{{ route('contabilidad.cruce_fac_dian.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="origen" value="DIAN">
                    <input class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white p-1.5 text-xs" type="file" name="archivo_dian" accept=".zip" required>
                    <button type="submit" class="shrink-0 rounded-lg bg-[#3C474B] px-3 py-2 text-xs font-bold text-white">Analizar y guardar CUFE</button>
                </form>
            </article>

            <article class="rounded-xl border border-slate-200 bg-white p-3">
                <h2 class="font-bold">2. Cargar reporte de recepción Siesa</h2>
                <p class="mt-1 text-xs text-slate-500">El Excel debe incluir CUFE y las columnas de acuses y aceptación.</p>
                <form class="mt-2 flex items-center gap-2" method="POST" action="{{ route('contabilidad.cruce_fac_dian.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="origen" value="SIESA">
                    <input class="min-w-0 flex-1 rounded-lg border border-slate-300 bg-white p-1.5 text-xs" type="file" name="archivo_siesa" accept=".xlsx,.xls" required>
                    <button type="submit" class="shrink-0 rounded-lg bg-[#3C474B] px-3 py-2 text-xs font-bold text-white">Importar reporte Siesa</button>
                </form>
            </article>
        </section>

        @if($latestLots->isNotEmpty())
            <section class="mt-3 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white">
                <h2 class="border-b border-slate-100 px-3 py-2 text-sm font-bold">Últimas cargas utilizadas</h2>
                <div class="max-h-[54px] overflow-auto">
                    <table class="w-full min-w-[680px] text-left text-sm">
                        <thead class="bg-slate-50 text-[10px] uppercase text-slate-500"><tr><th class="px-3 py-1.5">Origen</th><th class="px-3 py-1.5">Archivo</th><th class="px-3 py-1.5">Registros</th><th class="px-3 py-1.5">Usuario</th><th class="px-3 py-1.5">Fecha</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @foreach($latestLots as $lot)
                            <tr class="text-xs"><td class="px-3 py-1">{{ $lot->origen }}</td><td class="px-3 py-1">{{ $lot->nombre_archivo }}</td><td class="px-3 py-1">{{ $lot->registros }}@if($lot->ignorados) ({{ $lot->ignorados }} omitidos)@endif</td><td class="px-3 py-1">{{ $lot->usuario }}</td><td class="px-3 py-1">{{ $lot->procesado_en }}</td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

        @if($total > 0)
            <section id="reconciliation-result" class="mt-3">
                <h2 class="mb-2 shrink-0 text-sm font-bold">Resultado del cruce</h2>
                <div class="grid shrink-0 grid-cols-2 gap-2 md:grid-cols-5">
                    @foreach(['Falta en Siesa' => 'border-red-300 bg-red-50', 'Acuses pendientes' => 'border-amber-300 bg-amber-50', 'Reclamo' => 'border-sky-300 bg-sky-50', 'Completa' => 'border-emerald-300 bg-emerald-50', 'Solo en Siesa' => 'border-slate-300 bg-slate-50'] as $state => $classes)
                        <div class="flex items-center gap-3 rounded-lg border {{ $classes }} px-3 py-2">
                            <strong class="min-w-8 text-left text-xl leading-none">{{ $summary[$state] ?? 0 }}</strong>
                            <span class="border-l border-current/20 pl-3 text-[11px] leading-tight">{{ $state }}</span>
                        </div>
                    @endforeach
                </div>

                <div id="reconciliation-table-wrap" class="mt-2 overflow-auto rounded-xl border border-slate-200 bg-white">
                    <table class="w-full min-w-[900px] text-left text-xs">
                        <thead class="sticky top-0 bg-slate-50 text-[10px] uppercase text-slate-500"><tr><th class="px-3 py-2">Estado</th><th class="px-3 py-2">Factura</th><th class="px-3 py-2">CUFE</th><th class="px-3 py-2">Emisor DIAN</th><th class="px-3 py-2">Estado Siesa</th><th class="px-3 py-2">Acuses pendientes</th></tr></thead>
                        <tbody class="divide-y divide-slate-100">
                        @foreach($rows as $row)
                            @php
                                $pending = [];
                                if (!$row['acuse_recibido']) $pending[] = 'Acuse recibido';
                                if (!$row['recibo_bien_servicio']) $pending[] = 'Recibo de bien/servicio';
                                if (!$row['aceptacion_expresa'] && !$row['aceptacion_tacita']) $pending[] = 'Aceptación expresa o tácita';
                            @endphp
                            <tr><td class="px-3 py-1.5">{{ $row['estado_cruce'] }}</td><td class="px-3 py-1.5">{{ $row['numero_documento'] }}</td><td class="px-3 py-1.5 break-all font-mono text-[10px]">{{ $row['cufe'] }}</td><td class="px-3 py-1.5">{{ $row['emisor'] }}</td><td class="px-3 py-1.5">{{ $row['estado_documento'] }}</td><td class="px-3 py-1.5">{{ $row['reclamo'] ? 'Reclamo registrado' : (implode(', ', $pending) ?: '—') }}</td></tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                @if($lastPage > 1)
                    <div class="mt-2 shrink-0 flex gap-1">
                        @for($number = 1; $number <= $lastPage; $number++)
                            <a href="{{ url()->current() }}?pagina={{ $number }}" class="rounded border px-2 py-0.5 text-xs {{ $number === $page ? 'border-[#3C474B] bg-[#3C474B] text-white' : 'bg-white' }}">{{ $number }}</a>
                        @endfor
                    </div>
                @endif
            </section>
        @elseif($latestLots->isNotEmpty())
            <div class="mt-6 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">No hay CUFE para cruzar en las últimas cargas.</div>
        @else
            <div class="mt-6 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-700">Cargue primero el ZIP de DIAN y el reporte de Siesa para ver el cruce.</div>
        @endif
    </div>
</main>
</body>
</html>
