@extends('layouts.app')
@section('titulo', 'Dashboard Organizador')

@section('contenido')
<div class="panel">
    <h2>Dashboard del Organizador</h2>
    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Métrica del Sistema</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estadisticas as $item)
            <tr>
                <td>{{ $item['indicador'] }}</td>
                <td><strong>{{ $item['valor'] }}</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection