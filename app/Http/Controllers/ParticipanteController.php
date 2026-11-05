<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ParticipanteController extends Controller
{
    public function dashboard()
    {
        $notificaciones = [
            'Tu equipo tiene un partido programado para este sábado a las 15:00 hrs.',
            'Recuerda verificar el fixture actualizado en la tabla de posiciones.',
        ];

        return view('participante.dashboard', ['notificaciones' => $notificaciones]);
    }

    public function tablaFixture()
    {
        // Arreglos estáticos de posiciones y fixture (Sin base de datos)
        $tablaPosiciones = [
            ['puesto' => 1, 'equipo' => 'Real Sistemas FC', 'pj' => 3, 'pg' => 3, 'pe' => 0, 'pp' => 0, 'puntos' => 9],
            ['puesto' => 2, 'equipo' => 'Ingeniería UDH', 'pj' => 3, 'pg' => 2, 'pe' => 0, 'pp' => 1, 'puntos' => 6],
            ['puesto' => 3, 'equipo' => 'Atlético Amarilis', 'pj' => 3, 'pg' => 1, 'pe' => 0, 'pp' => 2, 'puntos' => 3],
        ];

        $calendarioPartidos = [
            ['jornada' => 'Fecha 1', 'enfrentamiento' => 'Real Sistemas FC vs Ingeniería UDH', 'horario' => '10/11/2026 15:00', 'marcador' => '2 - 1'],
            ['jornada' => 'Fecha 2', 'enfrentamiento' => 'Atlético Amarilis vs Deportivo Huallaga', 'horario' => '10/11/2026 17:00', 'marcador' => 'Pendiente'],
        ];

        return view('participante.tabla', [
            'tablaPosiciones' => $tablaPosiciones,
            'calendarioPartidos' => $calendarioPartidos,
        ]);
    }

    public function formularioInscripcion()
    {
        $torneosActivos = ['Copa Relámpago Fútbol Amarilis', 'UDH Valorant Championship'];
        return view('participante.formulario', ['torneosActivos' => $torneosActivos]);
    }

    public function procesarInscripcion(Request $request)
    {
        $request->validate([
            'nombre_equipo' => ['required', 'string', 'min:3'],
            'torneo_seleccionado' => ['required', 'string'],
            'nombre_capitan' => ['required', 'string'],
            'correo_notificacion' => ['required', 'email'],
        ]);

        return redirect()->route('participante.fixture.tabla')
            ->with('mensaje', 'Inscripción de equipo validada correctamente (Hito 1 sin BD).');
    }
}