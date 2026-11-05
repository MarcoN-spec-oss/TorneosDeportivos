<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TorneosDeportivos - @yield('titulo')</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <header class="encabezado">
        <div>
            <a href="{{ route('bienvenida') }}" style="color: var(--color-blanco); text-decoration: none; font-size: 1.2rem;">
                🏆 <strong>TorneosDeportivos</strong>
            </a>
        </div>

        <nav class="menu-nav">
            @guest
                <a href="{{ route('bienvenida') }}">Inicio</a>
                <a href="{{ route('login') }}">Iniciar Sesión</a>
                <a href="{{ route('register') }}" class="btn-acento">Registrarse</a>
            @endguest

            @auth
                <a href="{{ route('bienvenida') }}">Inicio</a>

                @if(Auth::user()->tipo === 'organizador')
                    <a href="{{ route('organizador.dashboard') }}">Dashboard Organizador</a>
                    <a href="{{ route('organizador.torneos.tabla') }}">Gestión de Torneos</a>
                @endif

                @if(Auth::user()->tipo === 'participante')
                    <a href="{{ route('participante.dashboard') }}">Mi Panel</a>
                    <a href="{{ route('participante.fixture.tabla') }}">Fixture y Posiciones</a>
                @endif

                <span style="margin: 0 0.5rem; opacity: 0.85;">| 👤 {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->tipo) }})</span>

                <form method="POST" action="{{ route('logout') }}" style="display:inline; margin-left: 0.5rem;">
                    @csrf
                    <button type="submit" class="btn-secundario">Cerrar Sesión</button>
                </form>
            @endauth
        </nav>
    </header>

    <main class="contenedor">
        @if(session('mensaje'))
            <div class="panel" style="border-left: 4px solid var(--color-acento);">
                <strong>Aviso:</strong> {{ session('mensaje') }}
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="pie-pagina">
        <p>TorneosDeportivos - Fútbol Amateur, eSports y Tenis | Lenguaje de Programación III (UDH 2026)</p>
    </footer>

</body>
</html>