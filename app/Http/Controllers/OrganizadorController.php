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
    /**
     * Muestra el panel de control del organizador con métricas generales en tiempo real.
     *
     * @return View Vista principal del organizador con indicadores de torneos, equipos y partidos.
     */
    public function index(): View
    {
        $totalTorneos = Torneo::count();
        $totalEquipos = Equipo::count();
        $totalPartidos = Partido::count();
        $ultimosTorneos = Torneo::latest()->take(5)->get();

        return view('organizador.dashboard', compact(
            'totalTorneos',
            'totalEquipos',
            'totalPartidos',
            'ultimosTorneos'
        ));
    }

    /**
     * Lista todos los torneos registrados junto con el conteo de equipos inscritos en cada uno.
     *
     * @return View Vista de tabla administrativa de torneos.
     */
    public function tablaTorneos(): View
    {
        $torneos = Torneo::withCount('equipos')->orderByDesc('fecha_inicio')->get();

        return view('organizador.tabla', compact('torneos'));
    }

    /**
     * Muestra el formulario de creación de un nuevo torneo deportivo.
     *
     * @return View Vista con el formulario de registro de torneo.
     */
    public function formularioTorneo(): View
    {
        return view('organizador.formulario');
    }

    /**
     * Valida los datos del formulario y registra un nuevo torneo en la tabla torneos de MySQL.
     *
     * @param Request $request Datos del torneo (nombre, disciplina, formato, cupos, fecha_inicio).
     * @return RedirectResponse Redirección a la tabla de gestión de torneos con alerta de éxito.
     */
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
}
