<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipanteController extends Controller
{
    /**
     * Muestra el panel principal del participante con el resumen de torneos y equipos activos.
     *
     * @return View Vista del dashboard del participante con contadores actualizados.
     */
    public function index(): View
    {
        $totalTorneos = Torneo::count();
        $misEquipos = Equipo::with('torneo')->latest()->take(5)->get();
        $proximosPartidos = Partido::with('torneo')->where('estado', 'Programado')->take(3)->get();

        return view('participante.dashboard', compact('totalTorneos', 'misEquipos', 'proximosPartidos'));
    }

    /**
     * Obtiene la tabla de posiciones ordenada por puntaje y el fixture de partidos desde MySQL.
     *
     * @return View Vista con el listado de posiciones y programación de encuentros.
     */
    public function tablaFixture(): View
    {
        $posiciones = Equipo::with('torneo')
            ->orderByDesc('puntos')
            ->orderByDesc('pg')
            ->get();

        $fixture = Partido::with('torneo')
            ->orderBy('id', 'asc')
            ->get();

        return view('participante.tabla', compact('posiciones', 'fixture'));
    }

    /**
     * Muestra el formulario para inscribir un nuevo equipo en los torneos con cupos abiertos.
     *
     * @return View Vista del formulario de inscripción con la colección de torneos disponibles.
     */
    public function formularioInscripcion(): View
    {
        $torneos = Torneo::orderBy('nombre')->get();

        return view('participante.formulario', compact('torneos'));
    }

    /**
     * Valida y almacena la inscripción de un nuevo equipo en la base de datos MySQL.
     *
     * @param Request $request Datos enviados desde el formulario (torneo_id, nombre, capitan, email_contacto).
     * @return RedirectResponse Redirección a la vista de fixture y posiciones con mensaje de confirmación.
     */
    public function guardarInscripcion(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'torneo_id'      => 'required|exists:torneos,id',
            'nombre'         => 'required|string|min:3|max:120',
            'capitan'        => 'required|string|min:3|max:120',
            'email_contacto' => 'required|email|max:150',
        ]);

        $existeEquipo = Equipo::where('torneo_id', $datos['torneo_id'])
            ->whereRaw('LOWER(nombre) = ?', [strtolower(trim($datos['nombre']))])
            ->exists();

        if ($existeEquipo) {
            return back()
                ->withErrors(['nombre' => 'Este equipo ya se encuentra inscrito en el torneo seleccionado.'])
                ->withInput();
        }

        Equipo::create([
            'torneo_id'      => $datos['torneo_id'],
            'nombre'         => trim($datos['nombre']),
            'capitan'        => trim($datos['capitan']),
            'email_contacto' => trim($datos['email_contacto']),
            'pj'             => 0,
            'pg'             => 0,
            'pe'             => 0,
            'pp'             => 0,
            'puntos'         => 0,
        ]);

        return redirect()
            ->route('participante.fixture.tabla')
            ->with('mensaje', 'Equipo inscrito exitosamente en el torneo.');
    }
}
