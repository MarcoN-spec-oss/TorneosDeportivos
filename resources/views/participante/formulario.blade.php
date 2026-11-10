@extends('layouts.app')
@section('titulo', 'Inscribir Equipo')

@section('contenido')
<div class="panel">
    <h2>Formulario de Inscripción al Torneo</h2>
    <form method="POST" action="{{ route('participante.inscripcion.guardar') }}">
        @csrf

        <div class="campo-form">
            <label for="nombre_equipo">Nombre del Equipo o Participante</label>
            <input type="text" id="nombre_equipo" name="nombre_equipo" value="{{ old('nombre_equipo') }}" placeholder="Ej. Los Halcones de Huánuco">
            @error('nombre_equipo') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <div class="campo-form">
            <label for="torneo_id">Seleccionar Torneo Disponible</label>
            <select id="torneo_id" name="torneo_id">
                <option value="">-- Elige un torneo --</option>
                @foreach($torneosActivos as $torneo)
                    <option value="{{ $torneo->id }}" {{ old('torneo_id') == $torneo->id ? 'selected' : '' }}>
                        {{ $torneo->nombre }} ({{ $torneo->disciplina }} - {{ $torneo->formato }})
                    </option>
                @endforeach
            </select>
            @error('torneo_id') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <div class="campo-form">
            <label for="nombre_capitan">Nombre del Capitán / Responsable</label>
            <input type="text" id="nombre_capitan" name="nombre_capitan" value="{{ old('nombre_capitan', Auth::user()->name) }}">
            @error('nombre_capitan') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <div class="campo-form">
            <label for="correo_notificacion">Correo Electrónico de Notificaciones</label>
            <input type="email" id="correo_notificacion" name="correo_notificacion" value="{{ old('correo_notificacion', Auth::user()->email) }}">
            @error('correo_notificacion') <div class="texto-error">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn-acento">Registrar Equipo</button>
    </form>
</div>
@endsection