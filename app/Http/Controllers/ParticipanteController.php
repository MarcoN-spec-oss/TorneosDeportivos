<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Torneo;
use App\Models\Equipo;
use App\Models\Partido;

class ParticipanteController extends Controller
{
    public function dashboard()
    {
        $misEquipos = Equipo::with('torneo')
            ->where('user_id', Auth::id())
            ->orWhere('correo_notificacion', Auth::user()->email)
            ->get();

        $proximosPartidos = Partido::with('torneo')
            ->where('marcador', 'Pendiente')
            ->get();

        return view('participante.dashboard', [
            'misEquipos' => $misEquipos,
            'proximosPartidos' => $proximosPartidos,
        ]);
    }

    public function tablaFixture()
    {
        $tablaPosiciones = Equipo::with('torneo')
            ->orderByDesc('puntos')
            ->orderByDesc('pg')
            ->get();

        $calendarioPartidos = Partido::with('torneo')
            ->orderBy('id', 'asc')
            ->get();

        return view('participante.tabla', [
            'tablaPosiciones' => $tablaPosiciones,
            'calendarioPartidos' => $calendarioPartidos,
        ]);
    }

    public function formularioInscripcion()
    {
        $torneosActivos = Torneo::where('estado', 'Abierto')->get();
        return view('participante.formulario', ['torneosActivos' => $torneosActivos]);
    }

    public function procesarInscripcion(Request $request)
    {
        $datosValidados = $request->validate([
            'nombre_equipo' => ['required', 'string', 'min:3', 'max:80', 'unique:equipos,nombre_equipo'],
            'torneo_id' => ['required', 'exists:torneos,id'],
            'nombre_capitan' => ['required', 'string', 'min:3', 'max:100'],
            'correo_notificacion' => ['required', 'email', 'max:100'],
        ]);

        Equipo::create([
            'torneo_id' => $datosValidados['torneo_id'],
            'user_id' => Auth::id(),
            'nombre_equipo' => $datosValidados['nombre_equipo'],
            'nombre_capitan' => $datosValidados['nombre_capitan'],
            'correo_notificacion' => $datosValidados['correo_notificacion'],
            'pj' => 0, 'pg' => 0, 'pe' => 0, 'pp' => 0, 'puntos' => 0,
        ]);

        return redirect()->route('participante.fixture.tabla')
            ->with('mensaje', '¡Inscripción exitosa! El equipo "' . $datosValidados['nombre_equipo'] . '" fue registrado en la base de datos MySQL.');
    }
}