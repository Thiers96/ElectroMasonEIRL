<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cotizacion';

    /**
     * Relación con el modelo User.
     * Cada cotización pertenece a un usuario.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cliente()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
     // Para que Laravel lo convierta a un objeto DateTime automáticamente
    protected $casts = [
        'fecha' => 'date',
    ];
}