<?php

namespace App\Http\Controllers\Sistemas;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
        $this->ensureCatalog();

        $users = User::query()
            ->orderBy('nombre_etiqueta')
            ->orderBy('username')
            ->get(['id', 'username', 'nombre_etiqueta', 'estado', 'rol']);

        return view('sistemas.usuarios', compact('users'));
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()?->isAdministrator(), 403);
        $this->ensureCatalog();

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_.-]+$/', 'unique:usuarios,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.regex' => 'El usuario solo puede contener letras, números, puntos, guiones y guiones bajos.',
        ]);

        User::create([
            'nombre_etiqueta' => trim($validated['nombre']),
            'username' => strtolower(trim($validated['username'])),
            'password' => Hash::make($validated['password']),
            'estado' => true,
            'rol' => 'usuario',
            'failed_attempts' => 0,
        ]);

        return back()->with('status', 'Usuario creado correctamente.');
    }

    private function ensureCatalog(): void
    {
        $sistemas = DB::table('menus')->where('ruta', '/sistemas')->first();
        if (! $sistemas) {
            $sistemasId = DB::table('menus')->insertGetId([
                'nombre' => 'Sistemas',
                'ruta' => '/sistemas',
                'estado' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $sistemasId = $sistemas->id;
        }

        foreach ([
            '/sistemas/permisos' => 'Gestión de permisos',
            '/sistemas/usuarios' => 'Creación de usuarios',
        ] as $ruta => $nombre) {
            if (! DB::table('submenus')->where('menu_id', $sistemasId)->where('ruta', $ruta)->exists()) {
                DB::table('submenus')->insert([
                    'menu_id' => $sistemasId,
                    'nombre' => $nombre,
                    'ruta' => $ruta,
                    'estado' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
