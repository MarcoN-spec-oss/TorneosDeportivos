@extends('layouts.app')
@section('titulo', 'Fixture y Posiciones')

@section('contenido')
<div class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>📊 Tabla de Posiciones en Tiempo Real</h2>
        <a href="{{ route('participante.inscripcion.formulario') }}" class="btn-acento">+ Inscribir Equipo</a>
    </div>

    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Puesto</th>
                <th>Equipo / Participante</th>
                <th>Torneo</th>
                <th>Capitán</th>
                <th>PJ</th>
                <th>PG</th>
                <th>PE</th>
                <th>PP</th>
                <th>Puntos</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tablaPosiciones as $index => $fila)
            <tr>
                <td><strong>{{ $index + 1 }}°</strong></td>
                <td><strong>{{ $fila->nombre_equipo }}</strong></td>
                <td>{{ $fila->torneo->nombre ?? 'General' }}</td>
                <td>{{ $fila->nombre_capitan }}</td>
                <td>{{ $fila->pj }}</td>
                <td>{{ $fila->pg }}</td>
                <td>{{ $fila->pe }}</td>
                <td>{{ $fila->pp }}</td>
                <td><strong>{{ $fila->puntos }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="panel">
    <h2>📅 Calendario de Partidos (Fixture)</h2>
    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Jornada</th>
                <th>Enfrentamiento</th>
                <th>Fecha y Hora</th>
                <th>Resultado / Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calendarioPartidos as $partido)
            <tr>
                <td>{{ $partido->torneo->nombre ?? '-' }}</td>
                <td>{{ $partido->jornada }}</td>
                <td>{{ $partido->enfrentamiento }}</td>
                <td>{{ $partido->horario }}</td>
                <td><strong>{{ $partido->marcador }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection