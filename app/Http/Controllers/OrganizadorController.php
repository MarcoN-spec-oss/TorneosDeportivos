<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Partido;
use App\Models\Torneo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizadorController extends Controller
{
    public function index(): View
    {
        $totalTorneos = Torneo::count();
        $totalEquipos = Equipo::count();
        $totalPartidos = Partido::count();
        $ultimosTorneos = Torneo::latest()->take(5)->get();

        $estadisticas = [
            ['indicador' => 'Torneos Registrados', 'valor' => $totalTorneos],
            ['indicador' => 'Equipos Inscritos', 'valor' => $totalEquipos],
            ['indicador' => 'Partidos Programados', 'valor' => $totalPartidos],
        ];

        return view('organizador.dashboard', compact(
            'totalTorneos',
            'totalEquipos',
            'totalPartidos',
            'ultimosTorneos',
            'estadisticas'
        ));
    }

    public function dashboard(): View
    {
        return $this->index();
    }

    public function tablaTorneos(): View
    {
        $torneos = Torneo::withCount('equipos')->orderByDesc('id')->get();

        return view('organizador.tabla', compact('torneos'));
    }

    public function formularioTorneo(): View
    {
        return view('organizador.formulario');
    }

    public function guardarTorneo(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre'       => 'required|string|min:4|max:150',
            'disciplina'   => 'required|string|max:80',
            'formato'      => 'required|string|max:80',
            'cupos'        => 'required|integer|min:2|max:64',
            'fecha_inicio' => 'required|date',
        ]);

        Torneo::create([
            'nombre'       => trim($datos['nombre']),
            'disciplina'   => $datos['disciplina'],
            'formato'      => $datos['formato'],
            'cupos'        => $datos['cupos'],
            'fecha_inicio' => $datos['fecha_inicio'],
            'estado'       => 'Inscripciones Abiertas',
        ]);

        return redirect()
            ->route('organizador.torneos.tabla')
            ->with('mensaje', 'Torneo creado y publicado correctamente.');
    }

    public function procesarFormulario(Request $request): RedirectResponse
    {
        return $this->guardarTorneo($request);
    }
}