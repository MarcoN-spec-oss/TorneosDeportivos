@extends('layouts.app')
@section('titulo', 'Gestión de Torneos')

@section('contenido')
<div class="panel">
    <h2>Listado de Torneos Deportivos (Datos Estáticos)</h2>
    <a href="{{ route('organizador.torneos.formulario') }}" class="btn-acento">+ Crear Nuevo Torneo</a>

    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre del Torneo</th>
                <th>Disciplina</th>
                <th>Formato</th>
                <th>Cupos</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($torneos as $torneo)
            <tr>
                <td>{{ $torneo['codigo'] }}</td>
                <td><strong>{{ $torneo['nombre'] }}</strong></td>
                <td>{{ $torneo['disciplina'] }}</td>
                <td>{{ $torneo['formato'] }}</td>
                <td>{{ $torneo['cupos'] }}</td>
                <td>{{ $torneo['estado'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection