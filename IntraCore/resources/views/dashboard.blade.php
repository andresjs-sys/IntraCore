<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.pwa')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Intraplas | IntraCore</title>
</head>
@php
    $displayName = auth()->user()->nombre_etiqueta ?: auth()->user()->username;
    $dashboardUser = auth()->user();
    $canCopacabana = $dashboardUser?->isAdministrator() || $dashboardUser?->canViewMenu('/copacabana');
    $canSistemas = $dashboardUser?->isAdministrator() || $dashboardUser?->canViewMenu('/sistemas');
    $canProduccion = $dashboardUser?->isAdministrator() || $dashboardUser?->canViewMenu('/produccion');
@endphp
<body class="min-h-screen bg-[#F3F6F6] font-sans text-[#3C474B]">
@include('partials.sidebar')
<main class="min-h-screen lg:pl-[260px]">
    <header class="flex h-[78px] items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-7">
        <button type="button" data-intracore-menu class="grid h-10 w-10 place-items-center text-2xl lg:hidden" aria-label="Abrir navegación">☰</button>
        <div class="min-w-0">
            <h1 class="text-xl font-bold">Inicio</h1>
            <p class="truncate text-xs text-slate-500">Portal empresarial IntraCore</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>

    <div class="p-4 sm:p-7 lg:p-8">
        <section class="mb-7 rounded-2xl border-l-[6px] border-[#A6D8D8] bg-gradient-to-r from-[#3C474B] to-[#56686B] p-6 text-white sm:p-7">
            <h2 class="text-2xl font-bold">Bienvenido, {{ $displayName }}</h2>
            <p class="mt-2 text-sm text-[#D8EEEE]">Accede a los módulos disponibles y continúa tu gestión empresarial.</p>
        </section>

        <div class="mb-4 flex items-end justify-between gap-3">
            <h2 class="text-lg font-bold">Áreas y módulos</h2>
            <span class="text-xs text-slate-500">Accesos del portal</span>
        </div>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
            @if($canCopacabana)
                <a href="{{ route('copacabana.cierres') }}" class="relative min-h-40 rounded-2xl border border-slate-200 bg-white p-5 no-underline transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute right-4 top-4 rounded-full bg-emerald-100 px-2 py-1 text-[10px] font-bold text-emerald-700">Disponible</span>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-[#EAF4F4] text-xl text-[#527F82]">▥</div>
                    <h3 class="mt-4 text-base font-bold">Copacabana</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">Registro diario de cierres magnéticos In-house Haceb.</p>
                </a>
            @endif

            @foreach([
        
            ] as [$icon, $name, $description])
                <div class="relative min-h-40 rounded-2xl border border-slate-200 bg-white p-5 opacity-70">
                    <span class="absolute right-4 top-4 rounded-full bg-slate-100 px-2 py-1 text-[10px] font-bold text-slate-500">Próximamente</span>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-[#EAF4F4] text-xl text-[#527F82]">{{ $icon }}</div>
                    <h3 class="mt-4 text-base font-bold">{{ $name }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $description }}</p>
                </div>
            @endforeach

            @if($canSistemas)
                <a href="{{ route('sistemas.permisos') }}" class="relative min-h-40 rounded-2xl border border-slate-200 bg-white p-5 no-underline transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute right-4 top-4 rounded-full bg-emerald-100 px-2 py-1 text-[10px] font-bold text-emerald-700">Disponible</span>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-[#EAF4F4] text-xl text-[#527F82]">⌁</div>
                    <h3 class="mt-4 text-base font-bold">Sistemas</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">Administración técnica y herramientas internas.</p>
                </a>
            @endif

            @if($canProduccion)
                <a href="{{ route('produccion') }}" class="relative min-h-40 rounded-2xl border border-slate-200 bg-white p-5 no-underline transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="absolute right-4 top-4 rounded-full bg-emerald-100 px-2 py-1 text-[10px] font-bold text-emerald-700">Disponible</span>
                    <div class="grid h-12 w-12 place-items-center rounded-xl bg-[#EAF4F4] text-xl text-[#527F82]">⚙</div>
                    <h3 class="mt-4 text-base font-bold">Producción</h3>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">Módulo de área de Producción.</p>
                </a>
            @endif
        </section>
    </div>
</main>
</body>
</html>
