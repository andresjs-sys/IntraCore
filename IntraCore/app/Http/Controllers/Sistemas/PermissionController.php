<?php

namespace App\Http\Controllers\Sistemas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PermissionController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
        $this->ensureCatalog();

        $users = User::query()->orderBy('nombre_etiqueta')->orderBy('username')->get();
        $menus = DB::table('menus')->where('estado', true)->orderBy('id')->get();
        $submenus = DB::table('submenus')->where('estado', true)->orderBy('id')->get()->groupBy('menu_id');

        $assignments = DB::table('relacion_usuario_menu')
            ->get()
            ->groupBy('id_usuario');

        return view('sistemas.permisos', compact('users', 'menus', 'submenus', 'assignments'));
    }

    public function update(Request $request, User $usuario)
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
        $validated = $request->validate([
            'menus' => ['nullable', 'array'],
            'menus.*' => ['integer'],
            'submenus' => ['nullable', 'array'],
            'submenus.*' => ['integer'],
        ]);

        if ($usuario->isAdministrator()) {
            return back()->with('status', 'Los permisos del administrador están habilitados de forma global.');
        }

        $this->ensureCatalog();
        DB::transaction(function () use ($usuario, $validated) {
            DB::table('relacion_usuario_menu')->where('id_usuario', $usuario->getKey())->delete();

            $menuIds = collect($validated['menus'] ?? [])
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => DB::table('menus')->where('id', $id)->where('estado', true)->exists())
                ->unique()
                ->values();

            $submenuIds = collect($validated['submenus'] ?? [])
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => DB::table('submenus')->where('id', $id)->where('estado', true)->exists())
                ->unique()
                ->values();

            foreach ($menuIds as $menuId) {
                DB::table('relacion_usuario_menu')->insert([
                    'id_usuario' => $usuario->getKey(),
                    'id_menu' => $menuId,
                    'id_submenu' => null,
                    'estado' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($submenuIds as $submenuId) {
                $submenu = DB::table('submenus')->where('id', $submenuId)->first();
                if (! $submenu) {
                    continue;
                }

                if (! $menuIds->contains((int) $submenu->menu_id)) {
                    $menuIds->push((int) $submenu->menu_id);
                }

                DB::table('relacion_usuario_menu')->insert([
                    'id_usuario' => $usuario->getKey(),
                    'id_menu' => $submenu->menu_id,
                    'id_submenu' => $submenuId,
                    'estado' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($menuIds as $menuId) {
                $alreadyAssigned = DB::table('relacion_usuario_menu')
                    ->where('id_usuario', $usuario->getKey())
                    ->where('id_menu', $menuId)
                    ->whereNull('id_submenu')
                    ->exists();

                if (! $alreadyAssigned) {
                    DB::table('relacion_usuario_menu')->insert([
                        'id_usuario' => $usuario->getKey(),
                        'id_menu' => $menuId,
                        'id_submenu' => null,
                        'estado' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });

        return back()->with('status', 'Permisos actualizados.');
    }

    private function ensureCatalog(): void
    {
        $copacabana = DB::table('menus')->where('ruta', '/copacabana')->first();
        if (! $copacabana) {
            $copacabanaId = DB::table('menus')->insertGetId([
                'nombre' => 'Copacabana', 'ruta' => '/copacabana', 'estado' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        } else {
            $copacabanaId = $copacabana->id;
        }

        $cierres = DB::table('submenus')->where('menu_id', $copacabanaId)->where('ruta', '/copacabana/cierres-in-house')->first();
        if (! $cierres) {
            DB::table('submenus')->insert([
                'menu_id' => $copacabanaId, 'nombre' => 'Formato de cierres', 'ruta' => '/copacabana/cierres-in-house',
                'estado' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        $sistemas = DB::table('menus')->where('ruta', '/sistemas')->first();
        if (! $sistemas) {
            $sistemasId = DB::table('menus')->insertGetId([
                'nombre' => 'Sistemas', 'ruta' => '/sistemas', 'estado' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        } else {
            $sistemasId = $sistemas->id;
        }

        if (! DB::table('submenus')->where('menu_id', $sistemasId)->where('ruta', '/sistemas/permisos')->exists()) {
            DB::table('submenus')->insert([
                'menu_id' => $sistemasId, 'nombre' => 'Gestión de permisos', 'ruta' => '/sistemas/permisos',
                'estado' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        if (! DB::table('submenus')->where('menu_id', $sistemasId)->where('ruta', '/sistemas/usuarios')->exists()) {
            DB::table('submenus')->insert([
                'menu_id' => $sistemasId, 'nombre' => 'Creación de usuarios', 'ruta' => '/sistemas/usuarios',
                'estado' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }
}
