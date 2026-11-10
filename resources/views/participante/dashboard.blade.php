@extends('layouts.app')
@section('titulo', 'Panel del Participante')

@section('contenido')
<div class="panel">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Mis Equipos Inscritos</h2>
        <a href="{{ route('participante.inscripcion.formulario') }}" class="btn-acento">+ Inscribir Nuevo Equipo</a>
    </div>

    @if($misEquipos->isEmpty())
        <p>Aún no has inscrito ningún equipo en este usuario. Usa el botón superior para registrarte en un torneo.</p>
    @else
        <table class="tabla-datos">
            <thead>
                <tr>
                    <th>Equipo</th>
                    <th>Torneo</th>
                    <th>Capitán</th>
                    <th>Correo de Notificación</th>
                    <th>Puntos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($misEquipos as $eq)
                <tr>
                    <td><strong>{{ $eq->nombre_equipo }}</strong></td>
                    <td>{{ $eq->torneo->nombre ?? 'General' }}</td>
                    <td>{{ $eq->nombre_capitan }}</td>
                    <td>{{ $eq->correo_notificacion }}</td>
                    <td><strong>{{ $eq->puntos }} pts</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="panel">
    <h2>🔔 Próximos Partidos Programados</h2>
    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Torneo</th>
                <th>Jornada</th>
                <th>Enfrentamiento</th>
                <th>Horario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proximosPartidos as $partido)
            <tr>
                <td>{{ $partido->torneo->nombre ?? '-' }}</td>
                <td>{{ $partido->jornada }}</td>
                <td><strong>{{ $partido->enfrentamiento }}</strong></td>
                <td>{{ $partido->horario }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection