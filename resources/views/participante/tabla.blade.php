@extends('layouts.app')
@section('titulo', 'Fixture y Posiciones')

@section('contenido')
<div class="panel">
    <h2>📊 Tabla de Posiciones Actualizada</h2>
    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Puesto</th>
                <th>Equipo / Participante</th>
                <th>PJ</th>
                <th>PG</th>
                <th>PE</th>
                <th>PP</th>
                <th>Puntos</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tablaPosiciones as $fila)
            <tr>
                <td><strong>{{ $fila['puesto'] }}°</strong></td>
                <td>{{ $fila['equipo'] }}</td>
                <td>{{ $fila['pj'] }}</td>
                <td>{{ $fila['pg'] }}</td>
                <td>{{ $fila['pe'] }}</td>
                <td>{{ $fila['pp'] }}</td>
                <td><strong>{{ $fila['puntos'] }}</strong></td>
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
                <th>Jornada</th>
                <th>Enfrentamiento</th>
                <th>Fecha y Hora</th>
                <th>Resultado / Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($calendarioPartidos as $partido)
            <tr>
                <td>{{ $partido['jornada'] }}</td>
                <td>{{ $partido['enfrentamiento'] }}</td>
                <td>{{ $partido['horario'] }}</td>
                <td><strong>{{ $partido['marcador'] }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection