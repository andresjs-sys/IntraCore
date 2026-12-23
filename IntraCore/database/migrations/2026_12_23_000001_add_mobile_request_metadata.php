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
            $table->json('soportes')->nullable();
            $table->json('datos_adicionales')->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE solicitudes_empleados DROP CONSTRAINT solicitudes_empleados_origen_check');
            DB::statement("
                ALTER TABLE solicitudes_empleados
                ADD CONSTRAINT solicitudes_empleados_origen_check
                CHECK (
                    origen IS NULL
                    OR origen IN ('enfermedad', 'accidente_trabajo', 'licencia_parental')
                )
            ");
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE solicitudes_empleados DROP CONSTRAINT solicitudes_empleados_origen_check');
            DB::statement("
                ALTER TABLE solicitudes_empleados
                ADD CONSTRAINT solicitudes_empleados_origen_check
                CHECK (
                    origen IS NULL
                    OR origen IN ('enfermedad', 'accidente_trabajo')
                )
            ");
        }

        Schema::table('solicitudes_empleados', function (Blueprint $table) {
            $table->dropColumn(['soportes', 'datos_adicionales']);
        });
    }
};
