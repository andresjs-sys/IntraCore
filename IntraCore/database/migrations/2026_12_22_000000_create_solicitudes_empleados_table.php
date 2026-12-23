<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empleado_id')->constrained('usuarios')->restrictOnDelete();
            $table->string('tipo_solicitud', 50);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_fin')->nullable();
            $table->text('motivo');
            $table->string('soporte')->nullable();
            $table->string('origen', 30)->nullable();
            $table->string('estado', 40)->default('solicitud_creada');
            $table->foreignId('jefe_area_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->foreignId('talento_humano_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestampTz('solicitud_creada_at')->useCurrent();
            $table->timestampTz('visto_bueno_jefe_at')->nullable();
            $table->timestampTz('autorizacion_talento_humano_at')->nullable();
            $table->timestampTz('autorizado_at')->nullable();
            $table->timestampsTz();

            $table->index(['estado', 'solicitud_creada_at']);
            $table->index(['empleado_id', 'estado']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement("
                ALTER TABLE solicitudes_empleados
                ADD CONSTRAINT solicitudes_empleados_estado_check
                CHECK (estado IN (
                    'autorizado',
                    'solicitud_creada',
                    'visto_bueno_jefe',
                    'autorizacion_talento_humano'
                ))
            ");

            DB::statement("
                ALTER TABLE solicitudes_empleados
                ADD CONSTRAINT solicitudes_empleados_origen_check
                CHECK (
                    origen IS NULL
                    OR origen IN ('enfermedad', 'accidente_trabajo')
                )
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_empleados');
    }
};
