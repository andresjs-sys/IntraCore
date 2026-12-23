<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimiento_requerimientos', function (Blueprint $table) {
            $table->id();
            $table->string('numero_requerimiento', 100);
            $table->date('fecha');
            $table->time('hora');
            $table->string('centro_costo', 150);
            $table->string('solicitante', 150);
            $table->string('prioridad', 100);
            $table->string('linea_produccion', 150);
            $table->string('maquina_produccion', 150);
            $table->string('tipo_requerimiento', 150);
            $table->text('observaciones')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('mantenimiento_requerimiento_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requerimiento_id')->constrained('mantenimiento_requerimientos')->cascadeOnDelete();
            $table->string('producto', 200);
            $table->text('caracteristicas')->nullable();
            $table->unsignedInteger('cantidad');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mantenimiento_requerimiento_items');
        Schema::dropIfExists('mantenimiento_requerimientos');
    }
};
