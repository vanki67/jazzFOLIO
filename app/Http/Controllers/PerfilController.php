<?php
namespace App\Http\Controllers;

use App\Models\Perfil;
use Illuminate\Http\JsonResponse;

class PerfilController
{
    public function index(): JsonResponse
    {
        // Devolvemos solamente los campos que necesita la portada.
        return response()->json(Perfil::orderBy('id')->get(['id', 'nombre', 'foto', 'descripcion']));
    }

    public function show(Perfil $perfil): JsonResponse
    {
        // Laravel encuentra el perfil por su ID y carga sus relaciones.
        return response()->json($perfil->load(['cursos', 'habilidades', 'experiencias', 'proyectos']));
    }
}
