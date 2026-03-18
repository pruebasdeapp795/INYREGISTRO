<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('base_iny', function (Blueprint $table) {
            $table->id();

            $table->string('cod_del_molde')->index();
            $table->decimal('num_de_moldes', 10, 2)->nullable();
            $table->string('cod_ant')->nullable();
            $table->decimal('sap_cod', 10, 2)->nullable();
            $table->string('descripcion');
            $table->decimal('diametro', 10, 2)->nullable();
            
            $table->integer('num_cavidades')->default(0);
            $table->decimal('ciclo_desarrollo', 8, 2)->nullable();
            $table->decimal('ciclo_sugerido_fabricante', 8, 2)->nullable();
            $table->decimal('ciclo_real_seg', 8, 2)->nullable();
            $table->integer('ciclos_por_hora')->nullable();
            $table->integer('piezas_por_hora')->nullable();
            $table->integer('piezas_por_dia')->nullable();

            $table->decimal('peso_por_pieza_kg', 10, 4)->nullable();
            $table->decimal('peso_rama_kg', 10, 4)->nullable();
            $table->decimal('peso_total_piezas_kg', 10, 4)->nullable();
            $table->decimal('peso_total_inyeccion_kg', 10, 4)->nullable();
            $table->decimal('estimado_inicio_cuadre_kg', 10, 2)->nullable();
            $table->decimal('produccion_estimada_kgh', 10, 2)->nullable();

            $table->decimal('dato_sap_base_100', 10, 3)->nullable();
            $table->integer('ciclo_actual_año')->nullable();
            $table->decimal('por_participacion_sprue', 5, 2)->nullable();
            $table->decimal('ciclo_calculado_seg', 8, 2)->nullable();
            $table->decimal('ciclo_estandar_seg', 8, 2)->nullable();

            $table->string('familia')->nullable();
            $table->integer('dias_corrida_minima')->nullable();
            $table->decimal('cant_piezas_corrida', 10, 2)->nullable();
            $table->decimal('pzas_caja', 10, 2)->nullable();
            $table->string('codigo_caja')->nullable();
            $table->decimal('cajas_por_estiba', 10, 2)->nullable();
            $table->decimal('pzas_por_estiba', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base_iny');
    }
};
