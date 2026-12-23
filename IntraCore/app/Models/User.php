<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'usuarios';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'password',
        'estado',
        'rol',
        'documento_id',
        'area',
        'nombre_etiqueta',
        'codigo_usuario',
        'id_turno',
        'failed_attempts',
        'locked_until',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'locked_until' => 'datetime',
            'estado' => 'boolean',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user');
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }

        if ($this->permissions()->where('slug', $slug)->exists()) {
            return true;
        }

        return $this->roles()
            ->whereHas('permissions', fn ($query) => $query->where('slug', $slug))
            ->exists();
    }

    public function isAdministrator(): bool
    {
        $role = mb_strtolower(trim((string) $this->rol));
        $username = mb_strtolower(trim((string) $this->username));

        return in_array($role, ['admin', 'administrador', 'administrator'], true)
            || $username === 'admin';
    }

    public function canViewMenu(string $routePrefix): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }

        return \Illuminate\Support\Facades\DB::table('relacion_usuario_menu')
            ->join('menus', 'menus.id', '=', 'relacion_usuario_menu.id_menu')
            ->where('relacion_usuario_menu.id_usuario', $this->getKey())
            ->where('relacion_usuario_menu.estado', true)
            ->where('menus.ruta', 'like', $routePrefix.'%')
            ->exists();
    }

    public function canViewSubmenu(string $route): bool
    {
        if ($this->isAdministrator()) {
            return true;
        }

        return \Illuminate\Support\Facades\DB::table('relacion_usuario_menu')
            ->join('submenus', 'submenus.id', '=', 'relacion_usuario_menu.id_submenu')
            ->where('relacion_usuario_menu.id_usuario', $this->getKey())
            ->where('relacion_usuario_menu.estado', true)
            ->where('submenus.ruta', $route)
            ->exists();
    }
}
