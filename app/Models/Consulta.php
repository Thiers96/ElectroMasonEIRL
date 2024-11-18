<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Consulta extends Model
{
    use HasFactory;

    protected $table = 'consulta';
    protected $dates = ['fecha'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
  
    public function respuestas()
    {
        return $this->hasMany(Respuesta::class, 'consulta_id');
    }
}
