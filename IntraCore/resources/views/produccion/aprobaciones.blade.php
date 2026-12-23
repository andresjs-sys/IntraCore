<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aprobaciones de solicitudes | IntraCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .reject-request-button {
            border: 1px solid #f87171;
            border-radius: 0.5rem;
            background: #ffffff;
            color: #dc2626;
            padding: 0.625rem 1rem;
            font-size: 0.875rem;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease;
        }

        .reject-request-button:hover {
            border: 2px solid #000000;
            background: #dc2626;
            color: #ffffff;
            padding: calc(0.625rem - 1px) calc(1rem - 1px);
        }

        .pending-requests-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        @media (max-width: 767px) {
            .pending-requests-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>
</head>
<body class="min-h-screen bg-[#F3F6F6] font-sans text-[#27343A]">
@include('partials.sidebar')
<main class="min-h-screen lg:pl-[260px]">
    <header class="flex h-[78px] items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-7">
        <button type="button" data-intracore-menu class="grid h-10 w-10 place-items-center text-2xl lg:hidden" aria-label="Abrir navegación">☰</button>
        <div class="min-w-0">
            <h1 class="text-xl font-bold">Aprobaciones de Solicitudes</h1>
            <p class="truncate text-xs text-slate-500">Gestión de aprobaciones de solicitudes relacionadas con el área de Recursos Humanos.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>

    <div class="p-4 sm:p-7 lg:p-8">
        @if(session('status'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
        @endif

        <section aria-label="Solicitudes pendientes">
            <div class="mb-4">
                <h2 class="text-lg font-bold">Solicitudes pendientes</h2>
                <p class="mt-1 text-xs text-slate-500">{{ $pendingRequests->count() }} solicitudes requieren revisión</p>
            </div>

            @if($pendingRequests->isEmpty())
                <div class="rounded-xl border border-slate-200 bg-white px-6 py-10 text-center shadow-sm">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-emerald-50 text-xl text-emerald-600">✓</div>
                    <h3 class="mt-3 font-bold">No hay solicitudes pendientes por aprobar</h3>
                    <p class="mt-1 text-sm text-slate-500">Las nuevas solicitudes aparecerán aquí cuando estén listas para revisión.</p>
                </div>
            @else
                <div class="pending-requests-grid">
                    @foreach($pendingRequests as $solicitud)
                        @php
                            $employee = $solicitud->empleado;
                            $duration = null;
                            if ($solicitud->fecha_inicio && $solicitud->fecha_fin) {
                                $duration = $solicitud->fecha_inicio->diffInDays($solicitud->fecha_fin) + 1;
                            }
                            $stageNotice = match ($solicitud->estado) {
                                'solicitud_creada' => 'Pendiente de visto bueno del jefe de área.',
                                'visto_bueno_jefe' => 'Pendiente de revisión por Talento Humano.',
                                'autorizacion_talento_humano' => 'Pendiente de autorización final por Talento Humano.',
                                default => 'Solicitud pendiente de revisión.',
                            };
                        @endphp
                        <article class="rounded-xl border border-slate-300 bg-white p-5 shadow-[0_1px_3px_rgba(15,23,42,.12)]">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-sm font-bold">{{ str_replace('_', ' ', ucfirst($solicitud->tipo_solicitud)) }}</h3>
                                <span class="whitespace-nowrap text-xs text-slate-500">#{{ $solicitud->id }} · {{ $solicitud->solicitud_creada_at?->format('d/m/Y') }}</span>
                            </div>

                            <div class="mt-3 text-sm">
                                <p class="font-bold">{{ $employee?->nombre_etiqueta ?: $employee?->username ?: 'Empleado no disponible' }} <span class="font-normal text-slate-500">· {{ $employee?->area ?: 'Área no registrada' }}</span></p>
                                @if($solicitud->fecha_inicio || $solicitud->fecha_fin)
                                    <p class="mt-1 text-slate-600">
                                        {{ $solicitud->fecha_inicio?->format('d/m/Y') ?: 'Sin inicio' }} - {{ $solicitud->fecha_fin?->format('d/m/Y') ?: 'Sin fin' }}
                                        @if($duration) · {{ $duration }} {{ $duration === 1 ? 'día' : 'días' }} @endif
                                    </p>
                                @endif
                                <p class="mt-1 text-slate-600">Motivo: {{ $solicitud->motivo }}</p>
                                @if($solicitud->tipo_solicitud === 'incapacidad' && $solicitud->origen)
                                    <p class="mt-1 text-slate-600">Origen: {{ str_replace('_', ' ', ucfirst($solicitud->origen)) }}</p>
                                @endif
                                @if($solicitud->soporte)
                                    <a href="{{ Storage::url($solicitud->soporte) }}" target="_blank" class="mt-2 inline-block text-sm font-semibold text-sky-700 underline">Ver soporte adjunto</a>
                                @endif
                            </div>

                            <div class="mt-4 flex items-center rounded-lg border-l-4 border-sky-300 bg-sky-50 px-3 py-2 text-xs text-slate-700">
                                <span class="mr-2">●</span>{{ $stageNotice }}
                            </div>

                            <div class="mt-4 flex gap-3">
                                <form method="POST" action="{{ route('produccion.aprobaciones.approve', $solicitud) }}">@csrf @method('PATCH')
                                    <button type="submit" style="border: 0; border-radius: 0.5rem; background: #059669; color: #fff; padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 700;">Aprobar</button>
                                </form>
                                <form method="POST" action="{{ route('produccion.aprobaciones.reject', $solicitud) }}">@csrf @method('PATCH')
                                    <button type="submit" class="reject-request-button">Rechazar</button>
                                </form>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="mt-8 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h2 class="text-lg font-bold">Aprobaciones recientes</h2>
                <p class="mt-0.5 text-xs text-slate-500">Últimas 5 solicitudes procesadas</p>
            </div>

            @if($recentRequests->isEmpty())
                <p class="px-5 py-8 text-center text-sm text-slate-500">No hay aprobaciones recientes.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left">
                        <thead>
                            <tr class="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wide text-slate-500">
                                <th class="px-5 py-3 font-semibold sm:px-6">Empleado</th>
                                <th class="px-5 py-3 font-semibold">Tipo de solicitud</th>
                                <th class="px-5 py-3 font-semibold">Fecha</th>
                                <th class="px-5 py-3 font-semibold">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentRequests as $request)
                                @php
                                    $processedAt = $request->estado === 'rechazado' ? $request->rechazado_at : $request->autorizado_at;
                                @endphp
                                <tr class="text-sm hover:bg-slate-50/60">
                                    <td class="px-5 py-4 font-semibold sm:px-6">{{ $request->empleado?->nombre_etiqueta ?: $request->empleado?->username }}</td>
                                    <td class="px-5 py-4 text-slate-600">{{ str_replace('_', ' ', ucfirst($request->tipo_solicitud)) }}</td>
                                    <td class="px-5 py-4 text-slate-500">{{ $processedAt?->format('d/m/Y H:i') }}</td>
                                    <td class="px-5 py-4">
                                        <span class="rounded-full px-2.5 py-1 text-xs font-bold {{ $request->estado === 'autorizado' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">{{ $request->estado === 'autorizado' ? 'Autorizada' : 'Rechazada' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</main>
</body>
</html>
