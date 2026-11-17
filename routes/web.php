
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OrganizadorController;
use App\Http\Controllers\ParticipanteController;

Route::get('/', function () {
    return view('welcome');
})->name('bienvenida');

Route::get('/dashboard', function () {
    if (Auth::user()->tipo === 'organizador') {
        return redirect()->route('organizador.dashboard');
    }

    return redirect()->route('participante.dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'tipo:organizador'])
    ->prefix('organizador')
    ->name('organizador.')
    ->group(function () {
        Route::get('/dashboard', [OrganizadorController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/torneos', [OrganizadorController::class, 'tablaTorneos'])
            ->name('torneos.tabla');

        Route::get('/torneos/nuevo', [OrganizadorController::class, 'formularioTorneo'])
            ->name('torneos.formulario');

        Route::post('/torneos/nuevo', [OrganizadorController::class, 'procesarFormulario'])
            ->name('torneos.guardar');
    });

Route::middleware(['auth', 'tipo:participante'])
    ->prefix('participante')
    ->name('participante.')
    ->group(function () {
        Route::get('/dashboard', [ParticipanteController::class, 'index'])
            ->name('dashboard');

        Route::get('/fixture', [ParticipanteController::class, 'tablaFixture'])
            ->name('fixture.tabla');

        Route::get('/inscripcion', [ParticipanteController::class, 'formularioInscripcion'])
            ->name('inscripcion.formulario');

        Route::post('/inscripcion', [ParticipanteController::class, 'guardarInscripcion'])
            ->name('inscripcion.guardar');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';


