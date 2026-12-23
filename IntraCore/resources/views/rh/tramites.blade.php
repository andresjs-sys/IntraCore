<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bandeja de trámites | IntraCore</title>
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

        .tramites-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1rem;
        }

        .tramites-summary-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1rem;
        }

        @media (max-width: 767px) {
            .tramites-grid {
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
            <h1 class="text-xl font-bold">Bandeja de trámites</h1>
            <p class="truncate text-xs text-slate-500">RR. HH. administra excepciones: aquí llegan las solicitudes que ya aprobó el jefe.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>

    <div class="p-4 sm:p-7 lg:p-8">
        @if(session('status'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
        @endif

        <section class="tramites-summary-grid" aria-label="Resumen de trámites">
            <article class="min-h-28 rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] uppercase tracking-wide text-slate-400">Pendientes de validar</p>
                <strong class="mt-2 block text-2xl">{{ $counts['pending_validation'] }}</strong>
            </article>
            <article class="min-h-28 rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] uppercase tracking-wide text-slate-400">Consultas abiertas</p>
                <strong class="mt-2 block text-2xl">{{ $counts['open_consultations'] }}</strong>
            </article>
            <article class="min-h-28 rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] uppercase tracking-wide text-slate-400">En manos de jefes</p>
                <strong class="mt-2 block text-2xl">{{ $counts['with_managers'] }}</strong>
            </article>
            <article class="min-h-28 rounded-xl border border-slate-200 bg-white p-5">
                <p class="text-[11px] uppercase tracking-wide text-slate-400">Resueltas sin intervención</p>
                <strong class="mt-2 block text-2xl">{{ $counts['resolved'] }}</strong>
                <span class="mt-1 block text-xs text-slate-400">Solicitudes procesadas</span>
            </article>
        </section>

        @if($pendingValidation->isEmpty())
            <section class="mt-5 rounded-xl border border-slate-200 bg-white px-6 py-10 text-center">
                <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-emerald-50 text-xl text-emerald-600">✓</div>
                <h2 class="mt-3 font-bold">No hay trámites pendientes de validar</h2>
                <p class="mt-1 text-sm text-slate-500">Las solicitudes con visto bueno aparecerán aquí.</p>
            </section>
        @else
            <section class="tramites-grid mt-5">
                @foreach($pendingValidation as $solicitud)
                    @php
                        $employee = $solicitud->empleado;
                        $duration = null;
                        if ($solicitud->fecha_inicio && $solicitud->fecha_fin) {
                            $duration = $solicitud->fecha_inicio->diffInDays($solicitud->fecha_fin) + 1;
                        }
                    @endphp
                    <article class="rounded-xl border border-slate-300 bg-white p-5">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-sm font-bold">{{ str_replace('_', ' ', ucfirst($solicitud->tipo_solicitud)) }}</h2>
                            <span class="whitespace-nowrap text-xs text-slate-500">#{{ $solicitud->id }}</span>
                        </div>

                        <p class="mt-3 text-sm">
                            <strong>{{ $employee?->nombre_etiqueta ?: $employee?->username ?: 'Empleado no disponible' }}</strong>
                            <span class="text-slate-500"> · {{ $employee?->area ?: 'Área no registrada' }}</span>
                        </p>

                        @if($solicitud->fecha_inicio || $solicitud->fecha_fin)
                            <p class="mt-1 text-sm text-slate-600">
                                {{ $solicitud->fecha_inicio?->format('d/m/Y') ?: 'Sin inicio' }}
                                @if($solicitud->fecha_fin) - {{ $solicitud->fecha_fin->format('d/m/Y') }} @endif
                                @if($duration) · {{ $duration }} {{ $duration === 1 ? 'día' : 'días' }} @endif
                            </p>
                        @endif

                        <p class="mt-1 text-sm text-slate-600">Motivo: {{ $solicitud->motivo }}</p>
                        @if($solicitud->tipo_solicitud === 'incapacidad' && $solicitud->origen)
                            <p class="mt-1 text-sm text-slate-600">Origen: {{ str_replace('_', ' ', ucfirst($solicitud->origen)) }}</p>
                        @endif
                        @if($solicitud->soporte)
                            <a href="{{ Storage::url($solicitud->soporte) }}" target="_blank" class="mt-2 block text-sm font-semibold text-sky-700 underline">Ver soporte adjunto</a>
                        @endif

                        <div class="mt-4 rounded-lg border-l-4 border-sky-300 bg-sky-50 px-3 py-2 text-xs text-slate-700">
                            Solicitud con visto bueno del jefe de área. Pendiente de validación por RR. HH.
                        </div>

                        <div class="mt-4 flex gap-3">
                            <form method="POST" action="{{ route('rh.tramites.approve', $solicitud) }}">@csrf @method('PATCH')
                                <button type="submit" style="border: 0; border-radius: 0.5rem; background: #059669; color: #ffffff; padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 700;">Validar y Registrar</button>
                            </form>
                            <form method="POST" action="{{ route('rh.tramites.reject', $solicitud) }}">@csrf @method('PATCH')
                                <button type="submit" class="reject-request-button">Devolver</button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
</main>
</body>
</html>
