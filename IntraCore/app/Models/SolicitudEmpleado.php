<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SolicitudEmpleado extends Model
{
    protected $table = 'solicitudes_empleados';

    protected $fillable = [
        'empleado_id',
        'tipo_solicitud',
        'fecha_inicio',
        'fecha_fin',
        'motivo',
        'soporte',
        'origen',
        'estado',
        'jefe_area_id',
        'talento_humano_id',
        'solicitud_creada_at',
        'visto_bueno_jefe_at',
        'autorizacion_talento_humano_at',
        'autorizado_at',
        'rechazado_at',
        'rechazado_por_id',
        'soportes',
        'datos_adicionales',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'date',
            'fecha_fin' => 'date',
            'solicitud_creada_at' => 'datetime',
            'visto_bueno_jefe_at' => 'datetime',
            'autorizacion_talento_humano_at' => 'datetime',
            'autorizado_at' => 'datetime',
            'rechazado_at' => 'datetime',
            'soportes' => 'array',
            'datos_adicionales' => 'array',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'empleado_id');
    }

    public function jefeArea(): BelongsTo
    {
        return $this->belongsTo(User::class, 'jefe_area_id');
    }

    public function talentoHumano(): BelongsTo
    {
        return $this->belongsTo(User::class, 'talento_humano_id');
    }
}
