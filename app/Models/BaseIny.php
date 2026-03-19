<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BaseIny extends Model
{
    use HasFactory;

    protected $table = 'base_iny';

    protected $fillable = [
        'cod_del_molde',
        'num_de_moldes',
        'cod_ant',
        'sap_cod',
        'descripcion',
        'diametro',
        'num_cavidades',
        'ciclo_desarrollo',
        'ciclo_sugerido_fabricante',
        'ciclo_real_seg',
        'ciclos_por_hora',
        'piezas_por_hora',
        'piezas_por_dia',
        'peso_por_pieza_kg',
        'peso_rama_kg',
        'peso_total_piezas_kg',
        'peso_total_inyeccion_kg',
        'estimado_inicio_cuadre_kg',
        'produccion_estimada_kgh',
        'dato_sap_base_100',
        'ciclo_actual_año',
        'por_participacion_sprue',
        'ciclo_calculado_seg',
        'ciclo_estandar_seg',
        'familia',
        'figura',
        'dias_corrida_minima',
        'cant_piezas_corrida',
        'pzas_caja',
        'codigo_caja',
        'cajas_por_estiba',
        'pzas_por_estiba',
    ];

    protected $casts = [
        'num_de_moldes' => 'double',
        'sap_cod' => 'string', // Keep as string for very long codes
        'diametro' => 'string',
        'num_cavidades' => 'integer',
        'ciclo_desarrollo' => 'double',
        'ciclo_sugerido_fabricante' => 'double',
        'ciclo_real_seg' => 'double',
        'ciclo_estandar_seg' => 'double',
        'peso_por_pieza_kg' => 'double',
        'peso_rama_kg' => 'double',
        'dias_corrida_minima' => 'double',
        'pzas_caja' => 'double',
        'cajas_por_estiba' => 'double',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $model->calculateCalculatedFields();
        });
    }

    /**
     * Calculate fields based on Excel formulas:
     * K (ciclos_por_hora) = 3600 / X (ciclo_estandar_seg)
     * L (piezas_por_hora) = K * G (num_cavidades)
     * M (piezas_por_dia) = L * 24
     * P (peso_total_piezas_kg) = G * N (peso_por_pieza_kg)
     * Q (peso_total_inyeccion_kg) = O (peso_rama_kg) + P
     * S (produccion_estimada_kgh) = L * N
     * T (dato_sap_base_100) = (100 * (J (ciclo_real_seg) / 3600)) / G
     * V (por_participacion_sprue) = O / Q
     * AA (cant_piezas_corrida) = Z (dias_corrida_minima) * M
     * AE (pzas_por_estiba) = AD (cajas_por_estiba) * AB (pzas_caja)
     */
    public function calculateCalculatedFields()
    {
        // K = 3600 / X
        if ($this->ciclo_estandar_seg > 0) {
            $this->ciclos_por_hora = 3600 / $this->ciclo_estandar_seg;
        }

        // L = K * G
        $this->piezas_por_hora = $this->ciclos_por_hora * $this->num_cavidades;

        // M = L * 24
        $this->piezas_por_dia = $this->piezas_por_hora * 24;

        // P = G * N
        $this->peso_total_piezas_kg = $this->num_cavidades * $this->peso_por_pieza_kg;

        // Q = O + P
        $this->peso_total_inyeccion_kg = $this->peso_rama_kg + $this->peso_total_piezas_kg;

        // S = L * N
        $this->produccion_estimada_kgh = $this->piezas_por_hora * $this->peso_por_pieza_kg;

        // T = (100 * (J / 3600)) / G
        if ($this->num_cavidades > 0) {
            $this->dato_sap_base_100 = (100 * ($this->ciclo_real_seg / 3600)) / $this->num_cavidades;
        }

        // V = O / Q
        if ($this->peso_total_inyeccion_kg > 0) {
            $this->por_participacion_sprue = $this->peso_rama_kg / $this->peso_total_inyeccion_kg;
        }

        // AA = Z * M
        $this->cant_piezas_corrida = $this->dias_corrida_minima * $this->piezas_por_dia;

        // AE = AD * AB
        $this->pzas_por_estiba = $this->cajas_por_estiba * $this->pzas_caja;
    }
}
