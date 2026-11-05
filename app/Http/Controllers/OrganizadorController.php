<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrganizadorController extends Controller
{
    public function dashboard()
    {
        $estadisticas = [
            ['indicador' => 'Torneos Creados', 'valor' => 3],
            ['indicador' => 'Equipos Inscritos', 'valor' => 24],
            ['indicador' => 'Partidos Programados', 'valor' => 12],
        ];

        return view('organizador.dashboard', ['estadisticas' => $estadisticas]);
    }

    public function tablaTorneos()
    {
        // Arreglo estático de torneos (Fútbol amateur, eSports, tenis) - Sin base de datos
        $torneos = [
            ['codigo' => 'TOR-01', 'nombre' => 'Copa Relámpago Fútbol Amarilis', 'disciplina' => 'Fútbol Amateur', 'formato' => 'Eliminación Directa', 'cupos' => 16, 'estado' => 'Abierto'],
            ['codigo' => 'TOR-02', 'nombre' => 'UDH Valorant Championship', 'disciplina' => 'eSports', 'formato' => 'Fase de Grupos', 'cupos' => 8, 'estado' => 'En curso'],
            ['codigo' => 'TOR-03', 'nombre' => 'Abierto de Tenis Huánuco', 'disciplina' => 'Tenis', 'formato' => 'Round-Robin', 'cupos' => 10, 'estado' => 'Finalizado'],
        ];

        return view('organizador.tabla', ['torneos' => $torneos]);
    }

    public function formularioTorneo()
    {
        return view('organizador.formulario');
    }

    public function procesarFormulario(Request $request)
    {
        $request->validate([
            'nombre_torneo' => ['required', 'string', 'min:5'],
            'disciplina' => ['required', 'string'],
            'formato' => ['required', 'string'],
            'numero_equipos' => ['required', 'integer', 'min:2'],
        ]);

        return redirect()->route('organizador.torneos.tabla')
            ->with('mensaje', 'Formulario de torneo validado correctamente (Simulación Hito 1 sin BD).');
    }
}