@extends('layouts.app')
@section('titulo', 'Bienvenido')

@section('contenido')
<section class="hero-banner">
    <h1>Organiza y Compite en <span>TorneosDeportivos</span></h1>
    <p>La plataforma integral para gestionar campeonatos de fútbol amateur, torneos de eSports y circuitos de tenis con tablas de posiciones y programación de partidos en tiempo real.</p>

    <div class="hero-acciones">
        @guest
            <a href="{{ route('register') }}" class="btn-acento">Inscribirme como Participante</a>
            <a href="{{ route('login') }}" class="btn-secundario-hero">Iniciar Sesión</a>
        @endguest

        @auth
            @if(Auth::user()->tipo === 'organizador')
                <a href="{{ route('organizador.dashboard') }}" class="btn-acento">Ir al Panel de Organizador</a>
                <a href="{{ route('organizador.torneos.formulario') }}" class="btn-secundario-hero">+ Crear Nuevo Torneo</a>
            @else
                <a href="{{ route('participante.fixture.tabla') }}" class="btn-acento">Ver Fixture y Tabla de Posiciones</a>
                <a href="{{ route('participante.inscripcion.formulario') }}" class="btn-secundario-hero">+ Inscribir mi Equipo</a>
            @endif
        @endauth
    </div>
</section>

<section class="grilla-deportes">
    <article class="tarjeta-deporte">
        <span class="icono-deporte">⚽</span>
        <h3>Fútbol Amateur</h3>
        <p>Control de fases de grupos, registro de planteles con capitán, seguimiento de goles y tabla de posiciones automatizada por puntos.</p>
        <span class="etiqueta-formato">Fase de Grupos / Liga</span>
    </article>

    <article class="tarjeta-deporte">
        <span class="icono-deporte">🎮</span>
        <h3>Torneos de eSports</h3>
        <p>Gestión de competencias competitivas por equipos e individuales con llaves rápidas, horarios programados y resultados al instante.</p>
        <span class="etiqueta-formato">Eliminación Directa</span>
    </article>

    <article class="tarjeta-deporte">
        <span class="icono-deporte">🎾</span>
        <h3>Circuitos de Tenis</h3>
        <p>Organización de cuadros principales, rondas clasificatorias, control de sets y notificaciones por correo para cada participante.</p>
        <span class="etiqueta-formato">Round-Robin / Llaves</span>
    </article>
</section>

<div class="panel">
    <h2>⚡ Funcionalidades de la Plataforma</h2>
    <table class="tabla-datos">
        <thead>
            <tr>
                <th>Módulo</th>
                <th>Acciones Principales</th>
                <th>Acceso</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Módulo del Participante (Cliente)</strong></td>
                <td>Inscripción de equipos en línea, consulta de calendario de partidos (Fixture) y tabla de posiciones en vivo desde MySQL.</td>
                <td><span class="etiqueta-formato">Participantes Registrados</span></td>
            </tr>
            <tr>
                <td><strong>Módulo del Organizador</strong></td>
                <td>Creación de torneos, definición de cupos y formatos de competencia, y supervisión general de inscritos.</td>
                <td><span class="etiqueta-formato">Administradores / Organizadores</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection