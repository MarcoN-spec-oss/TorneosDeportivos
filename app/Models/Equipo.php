<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table = 'equipos';
    protected $fillable = [
        'torneo_id', 'user_id', 'nombre_equipo', 'nombre_capitan',
        'correo_notificacion', 'pj', 'pg', 'pe', 'pp', 'puntos'
    ];

    public function torneo()
    {
        return $this->belongsTo(Torneo::class);
    }
}