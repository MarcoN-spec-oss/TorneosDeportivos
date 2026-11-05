<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class VerificarTipoUsuario
{
    public function handle(Request $request, Closure $next, string $tipoEsperado): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->tipo !== $tipoEsperado) {
            abort(403, 'Error 403: Acceso no autorizado para el rol ' . Auth::user()->tipo);
        }

        return $next($request);
    }
}