<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'TorneosDeportivos') - Plataforma de Competencias</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <header class="navbar-principal">
        <div class="navbar-contenedor">
            <a href="{{ url('/') }}" class="marca-logo">
                🏆 Torneos<span>Deportivos</span>
            </a>

            <nav class="nav-enlaces">
                <a href="{{ url('/') }}">Inicio</a>

                @auth
                    @if(Auth::user()->tipo === 'organizador')
                        <a href="{{ route('organizador.dashboard') }}">Panel Organizador</a>
                        <a href="{{ route('organizador.torneos.tabla') }}">Gestión de Torneos</a>
                        <a href="{{ route('organizador.torneos.formulario') }}">Crear Torneo</a>
                    @elseif(Auth::user()->tipo === 'participante')
                        <a href="{{ route('participante.dashboard') }}">Mi Panel</a>
                        <a href="{{ route('participante.fixture.tabla') }}">Fixture y Posiciones</a>
                        <a href="{{ route('participante.inscripcion.formulario') }}">Inscribir Equipo</a>
                    @endif

                    <span class="badge-rol">{{ ucfirst(Auth::user()->tipo ?? 'Usuario') }}</span>
                    <span style="color: #E2E8F0; font-size: 0.9rem;">👤 {{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-salir">Cerrar Sesión</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn-acento" style="color: #FFFFFF;">Registrarse</a>
                @endguest
            </nav>
        </div>
    </header>

    <main class="contenedor-principal">
        @if(session('mensaje'))
            <div class="alerta-exito">
                <span>✅ {{ session('mensaje') }}</span>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="footer-principal">
        <p>TorneosDeportivos - Plataforma de Gestión de Fútbol Amateur, eSports y Tenis</p>
    </footer>

    <script src="{{ asset('js/app-ui.js') }}"></script>
</body>
</html>