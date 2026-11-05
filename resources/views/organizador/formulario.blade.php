@extends('layouts.app')
@section('titulo', 'Crear Torneo')

@section('contenido')
<div class="panel">
    <h2>Configuración de Nuevo Torneo</h2>
    <form method="POST" action="{{ route('organizador.torneos.guardar') }}">
        @csrf

        <div class="campo-form">
            <label for="nombre_torneo">Nombre del Torneo</label>
            <input type="text" id="nombre_torneo" name="nombre_torneo" value="{{ old('nombre_torneo') }}" placeholder="Ej. Copa Relámpago Amarilis">
            @error('nombre_torneo') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <div class="campo-form">
            <label for="disciplina">Disciplina Deportiva</label>
            <select id="disciplina" name="disciplina">
                <option value="">-- Seleccione --</option>
                <option value="Fútbol Amateur">Fútbol Amateur</option>
                <option value="eSports">eSports</option>
                <option value="Tenis">Tenis</option>
            </select>
            @error('disciplina') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <div class="campo-form">
            <label for="formato">Formato de Competencia</label>
            <select id="formato" name="formato">
                <option value="">-- Seleccione formato --</option>
                <option value="Grupos">Fase de Grupos</option>
                <option value="Eliminación Directa">Eliminación Directa</option>
                <option value="Round-Robin">Round-Robin</option>
            </select>
            @error('formato') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <div class="campo-form">
            <label for="numero_equipos">Cantidad de Equipos</label>
            <input type="number" id="numero_equipos" name="numero_equipos" value="{{ old('numero_equipos', 16) }}">
            @error('numero_equipos') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn-acento">Guardar y Generar Fixture</button>
    </form>
</div>
@endsection