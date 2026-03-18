<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lista extends Model
{
    protected $table = 'listas';

    protected $fillable = [
        'materiales',
        'inyectoras',
        'estatus',
        'turno',
        'dias',
        'categoria_causal',
        'modelo',
    ];
}
