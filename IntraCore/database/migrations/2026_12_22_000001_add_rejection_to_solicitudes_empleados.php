<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solicitudes_empleados', function (Blueprint $table) {
            $table->timestampTz('rechazado_at')->nullable();
            $table->foreignId('rechazado_por_id')->nullable()->constrained('usuarios')->nullOnDelete();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE solicitudes_empleados DROP CONSTRAINT solicitudes_empleados_estado_check');
            DB::statement("
                ALTER TABLE solicitudes_empleados
                ADD CONSTRAINT solicitudes_empleados_estado_check
                CHECK (estado IN (
                    'autorizado',
                    'rechazado',
                    'solicitud_creada',
                    'visto_bueno_jefe',
                    'autorizacion_talento_humano'
                ))
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE solicitudes_empleados DROP CONSTRAINT solicitudes_empleados_estado_check');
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
        }

        Schema::table('solicitudes_empleados', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rechazado_por_id');
            $table->dropColumn('rechazado_at');
        });
    }
};
