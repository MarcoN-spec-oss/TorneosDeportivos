@extends('layouts.app')
@section('titulo', 'Bienvenida')

@section('contenido')
<div class="panel">
    <h1>Plataforma de Gestión de Torneos Deportivos</h1>
    <p>Organiza torneos de fútbol amateur, eSports o tenis, define formatos (grupos, eliminación directa, round-robin), consulta el calendario de partidos y sigue las tablas de posiciones actualizadas en tiempo real.</p>

    @guest
        <p>Estado actual: <strong>Visitante (Invitado)</strong>. Inicia sesión o regístrate para participar.</p>
        <a href="{{ route('login') }}" class="btn-acento">Iniciar Sesión</a>
        <a href="{{ route('register') }}" class="btn-secundario">Registrarse</a>
    @endguest

    @auth
        <p>Sesión activa como: <strong>{{ Auth::user()->name }}</strong> | Rol: <strong>{{ ucfirst(Auth::user()->tipo) }}</strong></p>
        @if(Auth::user()->tipo === 'organizador')
            <a href="{{ route('organizador.dashboard') }}" class="btn-acento">Ir a mi Dashboard de Organizador</a>
        @else
            <a href="{{ route('participante.dashboard') }}" class="btn-acento">Ir a mi Panel de Participante</a>
        @endif
    @endauth
</div>
@endsection
