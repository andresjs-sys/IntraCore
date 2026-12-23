<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Creación de usuarios · IntraCore</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F6F6] font-sans text-[#27343A]">
@include('partials.sidebar')
<main class="min-h-screen lg:pl-[260px]">
    <header class="flex h-[78px] items-center gap-3 border-b border-slate-200 bg-white px-4 sm:px-7">
        <button type="button" data-intracore-menu class="grid h-10 w-10 place-items-center text-2xl lg:hidden" aria-label="Abrir navegación">☰</button>
        <div class="min-w-0">
            <h1 class="text-xl font-bold">Creacion de usuarios</h1>
            <p class="truncate text-xs text-slate-500">Registre empleados con nombre, usuario y contraseña.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>
    <div class="w-full p-4 sm:p-7 lg:p-[34px]">

        @if(session('status'))
            <div class="mb-4 rounded-lg bg-emerald-100 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>
        @endif

        <div class="grid gap-4 xl:grid-cols-[360px_minmax(0,1fr)]">
            <section class="h-fit rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="mb-4 text-base font-bold">Nuevo usuario</h2>
                <form method="POST" action="{{ route('sistemas.usuarios.store') }}" class="grid gap-4">
                    @csrf
                    <div class="grid gap-1.5">
                        <label for="nombre" class="text-sm font-semibold">Nombre</label>
                        <input id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-[#88BCBD] focus:ring-2 focus:ring-[#A6D8D8]/50">
                        @error('nombre')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
                    </div>
                    <div class="grid gap-1.5">
                        <label for="username" class="text-sm font-semibold">Usuario</label>
                        <input id="username" name="username" value="{{ old('username') }}" maxlength="100" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-[#88BCBD] focus:ring-2 focus:ring-[#A6D8D8]/50">
                        @error('username')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
                    </div>
                    <div class="grid gap-1.5">
                        <label for="password" class="text-sm font-semibold">Contraseña</label>
                        <input id="password" name="password" type="password" minlength="8" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-[#88BCBD] focus:ring-2 focus:ring-[#A6D8D8]/50">
                        @error('password')<span class="text-xs text-red-700">{{ $message }}</span>@enderror
                    </div>
                    <div class="grid gap-1.5">
                        <label for="password_confirmation" class="text-sm font-semibold">Confirmar contraseña</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 outline-none focus:border-[#88BCBD] focus:ring-2 focus:ring-[#A6D8D8]/50">
                    </div>
                    <button type="submit" class="rounded-lg bg-[#3C474B] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#30383B]">Crear usuario</button>
                </form>
            </section>

            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-5">
                <h2 class="mb-4 text-base font-bold">Usuarios registrados</h2>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[520px] border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-left text-slate-500">
                                <th class="px-3 py-2.5">Nombre</th>
                                <th class="px-3 py-2.5">Usuario</th>
                                <th class="px-3 py-2.5">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="border-b border-slate-100 last:border-0">
                                    <td class="px-3 py-3">{{ $user->nombre_etiqueta ?: '—' }}</td>
                                    <td class="px-3 py-3">{{ $user->username }}</td>
                                    <td class="px-3 py-3">
                                        <span class="rounded-full px-2.5 py-1 text-xs {{ $user->estado ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                            {{ $user->estado ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>
