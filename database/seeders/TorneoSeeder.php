<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;

class TorneoSeeder extends Seeder
{
    public function run(): void
    {
        $t1 = Torneo::create([
            'codigo' => 'TOR-01',
            'nombre' => 'Copa Fútbol Amateur Huánuco',
            'disciplina' => 'Fútbol Amateur',
            'formato' => 'Fase de Grupos',
            'cupos' => 16,
            'estado' => 'Abierto',
        ]);

        $t2 = Torneo::create([
            'codigo' => 'TOR-02',
            'nombre' => 'UDH Valorant Championship',
            'disciplina' => 'eSports',
            'formato' => 'Eliminación Directa',
            'cupos' => 8,
            'estado' => 'Abierto',
        ]);

        Equipo::create([
            'torneo_id' => $t1->id,
            'nombre_equipo' => 'Real Sistemas FC',
            'nombre_capitan' => 'Carlos Gómez',
            'correo_notificacion' => 'realsistemas@udh.edu.pe',
            'pj' => 3, 'pg' => 3, 'pe' => 0, 'pp' => 0, 'puntos' => 9,
        ]);

        Equipo::create([
            'torneo_id' => $t1->id,
            'nombre_equipo' => 'Ingeniería UDH',
            'nombre_capitan' => 'Luis Torres',
            'correo_notificacion' => 'ingenieria@udh.edu.pe',
            'pj' => 3, 'pg' => 2, 'pe' => 0, 'pp' => 1, 'puntos' => 6,
        ]);

        Equipo::create([
            'torneo_id' => $t1->id,
            'nombre_equipo' => 'Atlético Amarilis',
            'nombre_capitan' => 'Pedro Rojas',
            'correo_notificacion' => 'amarilis@udh.edu.pe',
            'pj' => 3, 'pg' => 1, 'pe' => 0, 'pp' => 2, 'puntos' => 3,
        ]);

        Partido::create([
            'torneo_id' => $t1->id,
            'jornada' => 'Fecha 1',
            'enfrentamiento' => 'Real Sistemas FC vs Ingeniería UDH',
            'horario' => '14/11/2026 15:00',
            'marcador' => '2 - 1',
        ]);

        Partido::create([
            'torneo_id' => $t1->id,
            'jornada' => 'Fecha 2',
            'enfrentamiento' => 'Atlético Amarilis vs Real Sistemas FC',
            'horario' => '15/11/2026 17:00',
            'marcador' => 'Pendiente',
        ]);
    }
}