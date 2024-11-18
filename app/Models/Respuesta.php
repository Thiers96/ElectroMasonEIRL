<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    //
    protected $table = 'respuesta';
    protected $fillable = [
        'nombre_respuesta',
        'detalle',
        'fecha',
        'adjunto',
        'user_id',
        'consulta_id',
        'cotizacion_id',
    ];
    
}
