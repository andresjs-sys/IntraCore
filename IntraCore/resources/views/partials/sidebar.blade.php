@php
    $sidebarDisplayName = auth()->user()?->nombre_etiqueta ?: auth()->user()?->username;
    $sidebarInitial = mb_strtoupper(mb_substr($sidebarDisplayName ?: 'U', 0, 1));
    $sidebarUser = auth()->user();
    $sidebarMenus = collect();
    if ($sidebarUser) {
        $sidebarMenus = \DB::table('menus')
            ->where('estado', true)
            ->orderBy('id')
            ->get()
            ->filter(fn ($menu) => $sidebarUser->isAdministrator() || $sidebarUser->canViewMenu((string) $menu->ruta))
            ->map(function ($menu) use ($sidebarUser) {
                $submenus = \DB::table('submenus')
                    ->where('menu_id', $menu->id)
                    ->where('estado', true)
                    ->orderBy('id')
                    ->get()
                    ->filter(fn ($submenu) => $sidebarUser->isAdministrator() || $sidebarUser->canViewSubmenu((string) $submenu->ruta));

                $menu->submenus = $submenus;
                return $menu;
            });
    }
@endphp

<style>
    #intracoreSidebar {
        background: #343d40 !important;
        color: #ffffff;
    }

    #intracoreSidebar nav a,
    #intracoreSidebar nav button {
        color: #edf5f5 !important;
    }

    #intracoreSidebar nav a.text-white,
    #intracoreSidebar nav button.text-white {
        color: #ffffff !important;
    }

    #intracoreSidebar .sidebar-section-title {
        color: #93babb;
    }

    @media (min-width: 1024px) {
        #intracoreSidebar {
            transform: translateX(0) !important;
        }
    }
</style>

<aside id="intracoreSidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-[260px] -translate-x-full flex-col shadow-2xl transition-transform duration-200 lg:translate-x-0">
    <div class="flex h-[78px] shrink-0 items-center border-b border-white/10 px-5">
        <img class="h-12 w-full rounded-lg bg-white object-contain p-1" src="{{ asset('intraplas-logo.png') }}" alt="Intraplas">
    </div>

    <nav class="sidebar-nav min-h-0 flex-1 overflow-y-auto px-3 py-4">
        <p class="sidebar-section-title px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-[.16em]">Navegación</p>
        <a href="{{ route('dashboard') }}" class="group flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-[#EDF5F5] no-underline transition-colors hover:bg-white/10 {{ request()->routeIs('dashboard') ? 'bg-[#A6D8D8]/20 text-white shadow-[inset_3px_0_#A6D8D8]' : '' }}">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md {{ request()->routeIs('dashboard') ? 'bg-[#A6D8D8]/25 text-[#D9EEEE]' : 'bg-white/5 text-[#C8D8DA]' }}">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/><path d="M9 21v-6h6v6"/></svg>
            </span>
            <span class="font-medium">Inicio</span>
        </a>

        <p class="sidebar-section-title px-3 pb-2 pt-5 text-[10px] font-bold uppercase tracking-[.16em]">Módulos</p>

        @foreach($sidebarMenus as $menu)
            @php
                $menuRoute = '/'.ltrim((string) $menu->ruta, '/');
                $menuKey = 'menu-'.$menu->id;
                $menuActive = request()->is(ltrim($menuRoute, '/').'*');
            @endphp
            @if($menu->submenus->isNotEmpty())
                <button type="button" data-module-toggle="{{ $menuKey }}" aria-controls="{{ $menuKey }}-submodules" aria-expanded="{{ $menuActive ? 'true' : 'false' }}"
                    class="mt-1 flex min-h-11 w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm text-[#EDF5F5] transition-colors hover:bg-white/10 {{ $menuActive ? 'bg-white/10' : '' }}">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md {{ $menuActive ? 'bg-[#A6D8D8]/25 text-[#D9EEEE]' : 'bg-white/5 text-[#C8D8DA]' }}">
                        @if(str_contains(strtolower($menuRoute.' '.$menu->nombre), 'rh') || str_contains(strtolower($menu->nombre), 'humano'))
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M16 11h6"/></svg>
                        @elseif(str_contains(strtolower($menu->nombre), 'produ'))
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M4 21V10l8-6 8 6v11"/><path d="M8 21v-7h8v7M9 10h6"/></svg>
                        @elseif(str_contains(strtolower($menu->nombre), 'sistema'))
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 21v-1M16 21v-1"/></svg>
                        @else
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        @endif
                    </span>
                    <span class="flex-1 font-medium">{{ $menu->nombre }}</span>
                    <svg viewBox="0 0 20 20" class="transition-transform h-4 w-4 text-[#AFC5C7] {{ $menuActive ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 7.5 5 5 5-5"/></svg>
                </button>
                <div id="{{ $menuKey }}-submodules" class="{{ $menuActive ? '' : 'hidden' }} mb-1 ml-[31px] border-l border-white/15 pl-3">
                    @foreach($menu->submenus as $submenu)
                        @php
                            $submenuRoute = '/'.ltrim((string) $submenu->ruta, '/');
                            $submenuActive = request()->is(ltrim($submenuRoute, '/'));
                        @endphp
                        <a href="{{ url($submenuRoute) }}" class="relative my-0.5 flex min-h-9 items-center rounded-md px-3 py-2 text-[13px] no-underline transition-colors {{ $submenuActive ? 'bg-[#A6D8D8]/20 font-semibold text-white' : 'text-[#CFE0E1] hover:bg-white/10 hover:text-white' }}">
                            <span class="mr-2 h-1.5 w-1.5 rounded-full {{ $submenuActive ? 'bg-[#A6D8D8]' : 'bg-[#71888A]' }}"></span>
                            {{ $submenu->nombre }}
                        </a>
                    @endforeach
                </div>
            @else
                <a href="{{ url($menuRoute) }}" class="mt-1 flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-[#EDF5F5] no-underline transition-colors hover:bg-white/10 {{ $menuActive ? 'bg-white/10' : '' }}">
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-md {{ $menuActive ? 'bg-[#A6D8D8]/25' : 'bg-white/5' }}">▥</span>
                    <span class="font-medium">{{ $menu->nombre }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/10 px-5 py-4">
        <div class="mb-3 flex items-center gap-3">
            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#A6D8D8] font-bold text-[#3C474B]">{{ $sidebarInitial }}</div>
            <div class="min-w-0"><div class="truncate text-[13px] font-bold">{{ $sidebarDisplayName }}</div><div class="text-xs text-[#CFE8E8]">{{ auth()->user()?->rol }}</div></div>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button type="submit" class="w-full rounded-lg border border-white/30 bg-transparent px-3 py-2 text-sm text-white">Cerrar sesión</button>
        </form>
    </div>
</aside>
<div id="intracoreOverlay" class="fixed inset-0 z-40 hidden bg-[#3C474B]/45 lg:hidden"></div>

<script>
    (() => {
        const sidebar = document.getElementById('intracoreSidebar');
        const overlay = document.getElementById('intracoreOverlay');
        const setMenu = open => {
            sidebar?.classList.toggle('-translate-x-full', !open);
            overlay?.classList.toggle('hidden', !open);
        };
        overlay?.addEventListener('click', () => setMenu(false));
        document.addEventListener('click', event => {
            if (event.target.closest('[data-intracore-menu]')) setMenu(sidebar?.classList.contains('-translate-x-full'));
            const toggle = event.target.closest('[data-module-toggle]');
            if (!toggle) return;
            const submodules = document.getElementById(toggle.getAttribute('aria-controls'));
            if (!submodules) return;
            const open = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!open));
            submodules.classList.toggle('hidden', open);
            toggle.querySelector('svg.transition-transform')?.classList.toggle('rotate-180', !open);
        });
    })();
</script>
