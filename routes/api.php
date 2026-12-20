<?php
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

// Rutas públicas: cualquier visitante puede consultar los perfiles.
Route::get('/perfiles', [PerfilController::class, 'index']);
Route::get('/perfiles/{perfil}', [PerfilController::class, 'show']);

use App\Http\Controllers\SesionController;
use App\Http\Controllers\PanelController;
use App\Http\Middleware\VerificarJwt;

Route::post('/login', [SesionController::class, 'login'])->middleware('throttle:30,1');

Route::middleware(VerificarJwt::class)->group(function () {
    Route::get('/me', [SesionController::class, 'me']);
    Route::post('/logout', [SesionController::class, 'logout']);
    Route::put('/perfiles/{id}', [PanelController::class, 'perfil'])->whereNumber('id');

    $secciones = ['cursos', 'habilidades', 'experiencias', 'proyectos'];
    Route::get('/{seccion}', [PanelController::class, 'index'])->whereIn('seccion', $secciones);
    Route::post('/{seccion}', [PanelController::class, 'store'])->whereIn('seccion', $secciones);
    Route::put('/{seccion}/{id}', [PanelController::class, 'update'])->whereIn('seccion', $secciones)->whereNumber('id');
    Route::delete('/{seccion}/{id}', [PanelController::class, 'destroy'])->whereIn('seccion', $secciones)->whereNumber('id');
});
