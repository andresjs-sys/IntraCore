<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conciliacion_dian_siesa_lotes', function (Blueprint $table) {
            $table->id();
            $table->string('origen', 20);
            $table->string('nombre_archivo');
            $table->string('usuario')->nullable();
            $table->unsignedInteger('registros')->default(0);
            $table->unsignedInteger('ignorados')->default(0);
            $table->timestampTz('procesado_en')->useCurrent();
            $table->timestampsTz();
        });

        Schema::create('conciliacion_dian_siesa_dian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('conciliacion_dian_siesa_lotes')->cascadeOnDelete();
            $table->string('cufe', 100);
            $table->string('numero_documento')->nullable();
            $table->date('fecha_emision')->nullable();
            $table->string('emisor')->nullable();
            $table->string('nombre_archivo')->nullable();
            $table->timestampsTz();
            $table->index('cufe');
        });

        Schema::create('conciliacion_dian_siesa_siesa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lote_id')->constrained('conciliacion_dian_siesa_lotes')->cascadeOnDelete();
            $table->string('cufe', 100);
            $table->string('numero_factura')->nullable();
            $table->string('estado_documento')->nullable();
            $table->boolean('acuse_recibido')->default(false);
            $table->boolean('recibo_bien_servicio')->default(false);
            $table->boolean('aceptacion_expresa')->default(false);
            $table->boolean('aceptacion_tacita')->default(false);
            $table->boolean('reclamo')->default(false);
            $table->timestampsTz();
            $table->index('cufe');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conciliacion_dian_siesa_siesa');
        Schema::dropIfExists('conciliacion_dian_siesa_dian');
        Schema::dropIfExists('conciliacion_dian_siesa_lotes');
    }
};
