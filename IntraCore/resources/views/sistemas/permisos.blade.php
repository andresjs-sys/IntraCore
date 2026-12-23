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
            <h1 class="text-xl font-bold">Gestion de Permisos</h1>
            <p class="truncate text-xs text-slate-500">Administrador de permisos para los usuarios.</p>
        </div>
        <div class="ml-auto hidden rounded-lg bg-white p-1 sm:block"><img class="h-10 w-auto" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas"></div>
    </header>
    <div class="w-full p-4 sm:p-7 lg:p-[34px]">
        @if(session('status'))
            <div class="mb-4 rounded-lg bg-emerald-100 px-4 py-3 text-sm font-medium text-emerald-700">{{ session('status') }}</div>
        @endif

        <div class="grid gap-4 lg:grid-cols-[260px_minmax(0,1fr)]">
            <section class="h-fit rounded-2xl border border-slate-200 bg-white p-4">
                <h2 class="mb-3 text-base font-bold">Usuarios</h2>
                <div class="grid gap-2">
                    @foreach($users as $index => $user)
                        <button type="button"
                            class="user-button w-full rounded-lg border border-slate-200 bg-white p-3 text-left hover:border-[#A6D8D8] {{ $index === 0 ? 'border-[#A6D8D8] bg-[#EDF8F8]' : '' }}"
                            data-user="{{ $user->id }}">
                            <span class="block text-sm font-semibold">{{ $user->nombre_etiqueta ?: $user->username }}</span>
                            <span class="mt-0.5 block text-xs text-slate-500">{{ $user->username }} · {{ $user->rol ?: 'Sin rol' }}</span>
                        </button>
                    @endforeach
                </div>
            </section>

            <section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5">
                @foreach($users as $index => $user)
                    @php
                        $userAssignments = $assignments->get($user->id, collect());
                        $assignedMenus = $userAssignments->whereNull('id_submenu')->pluck('id_menu')->all();
                        $assignedSubmenus = $userAssignments->whereNotNull('id_submenu')->pluck('id_submenu')->all();
                    @endphp
                    <form class="permission-form {{ $index === 0 ? '' : 'hidden' }}" id="user-{{ $user->id }}" method="POST" action="{{ route('sistemas.permisos.update', $user) }}">
                        @csrf
                        @if($user->isAdministrator())
                            <div class="rounded-xl border border-[#A6D8D8] bg-[#EDF8F8] p-4 text-sm">
                                <strong>{{ $user->username }}</strong> tiene todos los permisos por ser administrador.
                            </div>
                        @else
                            <div class="grid gap-3">
                                @foreach($menus as $menu)
                                    @php $menuSubmenus = $submenus->get($menu->id, collect()); @endphp
                                    <div class="rounded-xl border border-slate-200 p-4">
                                        <label class="flex items-center gap-2 font-semibold">
                                            <input type="checkbox" name="menus[]" value="{{ $menu->id }}" {{ in_array($menu->id, $assignedMenus) ? 'checked' : '' }} class="h-4 w-4 accent-[#527F82]">
                                            {{ $menu->nombre }}
                                        </label>
                                        @if($menuSubmenus->isNotEmpty())
                                            <div class="mt-3 ml-2 grid gap-2 border-l border-slate-200 pl-5 sm:ml-5">
                                                @foreach($menuSubmenus as $submenu)
                                                    <label class="flex items-center gap-2 text-sm">
                                                        <input type="checkbox" name="submenus[]" value="{{ $submenu->id }}" {{ in_array($submenu->id, $assignedSubmenus) ? 'checked' : '' }} class="h-4 w-4 accent-[#527F82]">
                                                        {{ $submenu->nombre }}
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="submit" class="rounded-lg bg-[#3C474B] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#30383B]">Guardar permisos</button>
                            </div>
                        @endif
                    </form>
                @endforeach
            </section>
        </div>
    </div>
</main>
<script>
    document.querySelectorAll('[data-user]').forEach(button => {
        button.addEventListener('click', () => {
            document.querySelectorAll('[data-user]').forEach(item => {
                item.classList.remove('border-[#A6D8D8]', 'bg-[#EDF8F8]');
            });
            document.querySelectorAll('.permission-form').forEach(form => form.classList.add('hidden'));
            button.classList.add('border-[#A6D8D8]', 'bg-[#EDF8F8]');
            document.getElementById('user-' + button.dataset.user)?.classList.remove('hidden');
        });
    });
</script>
</body>
</html>
