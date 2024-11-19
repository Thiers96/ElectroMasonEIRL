<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
    use HasFactory;

    protected $table = 'proyecto';

    // Permitir la asignación masiva de estos campos
    protected $fillable = [
        'nombre_proyecto',
        'detalle',
        'fecha_ini',
        'fecha_fin',
        'user_id',
        'ciudad_id',
        'cotizacion_id',
        'fase_id',
        'observaciones',
    ];

    // Para que Laravel convierta a un objeto DateTime automáticamente
    protected $casts = [
        'fecha_ini' => 'date',
        'fecha_fin' => 'date',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function fase()
    {
        return $this->belongsTo(Fase::class, 'fase_id');
    }
    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class);
    }
    public function cotizacion()
    {
        return $this->belongsTo(Cotizacion::class, 'cotizacion_id');
    }
}
