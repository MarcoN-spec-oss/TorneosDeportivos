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
    public function index(): View
    {
        $totalTorneos = Torneo::count();
        $misEquipos = Equipo::with('torneo')->latest()->take(5)->get();
        $proximosPartidos = Partido::with('torneo')->take(3)->get();

        return view('participante.dashboard', compact('totalTorneos', 'misEquipos', 'proximosPartidos'));
    }

    public function tablaFixture(): View
    {
        $tablaPosiciones = Equipo::with('torneo')
            ->orderByDesc('puntos')
            ->orderByDesc('pg')
            ->get();

        $fixture = Partido::with('torneo')
            ->orderBy('id', 'asc')
            ->get();

        $calendarioPartidos = $fixture;

        return view('participante.tabla', compact('tablaPosiciones', 'fixture', 'calendarioPartidos'));
    }

    public function formularioInscripcion(): View
    {
        $torneos = Torneo::orderBy('nombre')->get();
        $torneosActivos = $torneos;

        return view('participante.formulario', compact('torneos', 'torneosActivos'));
    }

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