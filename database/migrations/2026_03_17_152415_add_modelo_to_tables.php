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
        Schema::table('produccion_registros', function (Blueprint $table) {
            $table->string('modelo')->nullable()->after('inyectora');
        });

        Schema::table('listas', function (Blueprint $table) {
            $table->string('modelo')->nullable()->after('categoria_causal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produccion_registros', function (Blueprint $table) {
            $table->dropColumn('modelo');
        });

        Schema::table('listas', function (Blueprint $table) {
            $table->dropColumn('modelo');
        });
    }
};
