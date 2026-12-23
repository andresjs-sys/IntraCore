<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestión de permisos · IntraCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F6F6] font-sans text-[#27343A]">
@include('partials.sidebar')

<main class="min-h-screen lg:pl-[260px]">
    <header class="flex h-[78px] items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-7">
        <button type="button" data-intracore-menu class="grid h-10 w-10 place-items-center text-2xl lg:hidden" aria-label="Abrir navegación">☰</button>
        <div class="min-w-0">
            <h1 class="text-xl font-bold">Subida de turnos</h1>
            <p class="truncate text-xs text-slate-500">Modulo para ingresar los turnos del personal.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>
</main>

</body>
</html>