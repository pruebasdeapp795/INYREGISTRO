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
        Schema::create('produccion_registros', function (Blueprint $table) {
            $table->id();
            
            // Basic Form Info
            $table->date('fecha');
            $table->time('hora');
            $table->string('turno');
            $table->foreignId('supervisor_id')->constrained('users');
            $table->string('inyectora');
            $table->string('estatus_inyectora');
            
            // Product Info
            $table->foreignId('base_iny_id')->constrained('base_iny');
            $table->string('cod_molde');
            $table->string('producto')->nullable();
            $table->string('familia')->nullable();
            
            // Operational Data
            $table->integer('cav_operativas');
            $table->decimal('peso_real_pieza_kg', 10, 4);
            $table->decimal('ciclo_real_seg', 10, 2);
            $table->string('material');
            $table->text('observacion')->nullable();
            
            // Stored Constants/Standards for historical record
            $table->integer('cavidades_estandar')->nullable();
            $table->decimal('peso_estandar_kg', 10, 4)->nullable();
            $table->decimal('ciclo_estandar_seg', 10, 2)->nullable();
            
            // Calculated Fields (can be calculated on fly, but good to store)
            $table->decimal('porc_variacion_peso', 8, 2)->nullable();
            $table->decimal('porc_eficiencia_ciclo', 8, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produccion_registros');
    }
};
