<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduccionRegistro extends Model
{
    protected $table = 'produccion_registros';

    protected $fillable = [
        'fecha',
        'hora',
        'turno',
        'supervisor_id',
        'inyectora',
        'modelo',
        'estatus_inyectora',
        'base_iny_id',
        'cod_molde',
        'producto',
        'familia',
        'cav_operativas',
        'peso_real_pieza_kg',
        'ciclo_real_seg',
        'material',
        'observacion',
        'cavidades_estandar',
        'peso_estandar_kg',
        'ciclo_estandar_seg',
        'porc_variacion_peso',
        'porc_eficiencia_ciclo',
    ];

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    public function baseIny()
    {
        return $this->belongsTo(BaseIny::class, 'base_iny_id');
    }

    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($model) {
            // Variation Peso: ((Real - Std) / Std) * 100
            // Focus on discrepancy relative to target
            if ($model->peso_estandar_kg > 0) {
                $model->porc_variacion_peso = (($model->peso_real_pieza_kg - $model->peso_estandar_kg) / $model->peso_estandar_kg) * 100;
            } else {
                $model->porc_variacion_peso = 0;
            }

            // Efficiency Cycle: (Std / Real) * 100
            if ($model->ciclo_real_seg > 0 && $model->ciclo_estandar_seg > 0) {
                $model->porc_eficiencia_ciclo = ($model->ciclo_estandar_seg / $model->ciclo_real_seg) * 100;
            } else {
                $model->porc_eficiencia_ciclo = 0;
            }
        });
    }
}
