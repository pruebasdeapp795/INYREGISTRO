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
        Schema::table('base_iny', function (Blueprint $table) {
            $table->string('sap_cod')->change();
            $table->string('diametro')->change();
            $table->decimal('num_de_moldes', 15, 2)->change();
            $table->decimal('cant_piezas_corrida', 18, 2)->change();
            $table->decimal('piezas_por_dia', 18, 2)->change();
            $table->decimal('piezas_por_hora', 18, 2)->change();
            $table->decimal('pzas_por_estiba', 18, 2)->change();
            $table->decimal('peso_total_piezas_kg', 15, 4)->change();
            $table->decimal('peso_total_inyeccion_kg', 15, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('base_iny', function (Blueprint $table) {
            $table->decimal('sap_cod', 10, 2)->change();
            $table->decimal('num_de_moldes', 10, 2)->change();
            $table->decimal('cant_piezas_corrida', 10, 2)->change();
            $table->integer('piezas_por_dia')->change();
            $table->integer('piezas_por_hora')->change();
            $table->decimal('pzas_por_estiba', 10, 2)->change();
            $table->decimal('peso_total_piezas_kg', 10, 4)->change();
            $table->decimal('peso_total_inyeccion_kg', 10, 4)->change();
        });
    }
};
