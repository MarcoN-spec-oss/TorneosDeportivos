@extends('layouts.app')
@section('titulo', 'Panel del Participante')

@section('contenido')
<div class="panel">
    <h2>Panel de Notificaciones y Compromisos</h2>
    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Recordatorios para Participantes</th>
            </tr>
        </thead>
        <tbody>
            @foreach($notificaciones as $aviso)
            <tr>
                <td>🔔 {{ $aviso }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection