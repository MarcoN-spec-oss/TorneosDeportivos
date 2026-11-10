<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partido extends Model
{
    protected $table = 'partidos';
    protected $fillable = ['torneo_id', 'jornada', 'enfrentamiento', 'horario', 'marcador'];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
}