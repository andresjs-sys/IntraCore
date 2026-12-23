<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement("
            CREATE TABLE copacabana.cierres_inhouse_haceb (
                id bigint GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
                fecha date NOT NULL,
                cerrado boolean NOT NULL DEFAULT false,
                cabecera jsonb NOT NULL DEFAULT '{}'::jsonb,
                filas jsonb NOT NULL DEFAULT '[]'::jsonb,
                created_by bigint NULL,
                created_at timestamptz NOT NULL DEFAULT now(),
                updated_at timestamptz NOT NULL DEFAULT now(),
                CONSTRAINT cierres_inhouse_haceb_fecha_key UNIQUE (fecha)
            )
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('DROP TABLE IF EXISTS copacabana.cierres_inhouse_haceb');
    }
};
