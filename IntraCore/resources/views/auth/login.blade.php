<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.pwa')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Intraplas | Acceso</title>
</head>
<body class="min-h-screen bg-[#3C474B] font-sans">
<main class="grid min-h-screen lg:grid-cols-[1.15fr_.85fr]">
    <section class="relative hidden place-items-center overflow-hidden lg:grid">
        <div class="">
            <img class="object-cover" src="{{ asset('home-pvc-1024x541.jpg') }}" alt="Intraplas" style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    </section>
    <section class="grid place-items-center bg-[#F3F6F6] p-5 sm:p-10">
        <form method="POST" action="{{ url('/login') }}" class="w-full max-w-[380px] rounded-2xl border-t-[5px] border-[#A6D8D8] bg-white p-7 shadow-[0_18px_50px_rgba(60,71,75,.18)] sm:p-9">
            <img class="w-full max-w-[310px] mb-4" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas">
            @csrf
            <h1 class="mb-2 text-2xl font-bold text-[#3C474B]">Portal Intraplas</h1>
            <p class="mb-5 text-sm text-slate-500">Acceso al portal empresarial</p>

            <label for="username" class="mb-1.5 block font-bold text-[#3C474B]">Usuario</label>
            <input id="username" name="username" value="{{ old('username') }}" autocomplete="username" maxlength="100" required autofocus
                class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-[#88BCBD] focus:ring-2 focus:ring-[#A6D8D8]/50">
            @error('username') <div class="mt-2 text-sm text-red-700">{{ $message }}</div> @enderror

            <label for="password" class="mb-1.5 mt-5 block font-bold text-[#3C474B]">Contraseña</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-[#88BCBD] focus:ring-2 focus:ring-[#A6D8D8]/50">

            <label class="mt-5 flex items-center gap-2 text-sm text-[#3C474B]">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4"> Mantener sesión iniciada
            </label>
            <button type="submit" class="mt-6 w-full rounded-lg bg-[#3C474B] px-4 py-3 font-bold text-white hover:bg-[#30383B]">Ingresar</button>
        </form>
    </section>
</main>
</body>
</html>
