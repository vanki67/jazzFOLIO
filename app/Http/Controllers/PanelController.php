<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PanelController
{
    // Las cuatro secciones comparten operaciones, pero validan campos diferentes.
    private const CAMPOS = [
        'cursos' => [
            'nombre' => 'required|string|max:150', 'institucion' => 'nullable|string|max:150',
            'fecha' => 'nullable|date_format:Y-m-d',
        ],
        'habilidades' => [
            'nombre' => 'required|string|max:150', 'nivel' => 'nullable|string|max:80',
        ],
        'experiencias' => [
            'cargo' => 'required|string|max:150', 'organizacion' => 'required|string|max:150',
            'descripcion' => 'nullable|string|max:2000', 'inicio' => 'nullable|date_format:Y-m-d',
            'fin' => 'nullable|date_format:Y-m-d|after_or_equal:inicio',
        ],
        'proyectos' => [
            'nombre' => 'required|string|max:150', 'descripcion' => 'required|string|max:2000',
            'enlace' => 'nullable|url:http,https|max:255',
        ],
    ];

    public function perfil(Request $request, int $id)
    {
        $perfil = $request->user()->perfil;
        abort_unless((int) $perfil->id === $id, 403, 'Solo puedes editar tu perfil.');
        $foto = $request->input('foto');
        $reglaFoto = is_string($foto) && str_starts_with($foto, '/')
            ? 'in:/img/alexis.jpg,/img/mauricio.jpg,/img/matias.jpg'
            : 'url:https';
        $perfil->update($request->validate([
            'nombre' => 'required|string|max:150', 'foto' => ['nullable', 'string', 'max:255', $reglaFoto],
            'descripcion' => 'required|string|max:2000', 'formacion' => 'required|string|max:2000',
            'user_id' => 'prohibited',
        ]));
        return response()->json($perfil);
    }

    private function registros(Request $request, string $seccion)
    {
        abort_unless(isset(self::CAMPOS[$seccion]), 404);
        // Eloquent limita la consulta al perfil autenticado, incluso si alguien cambia la URL.
        return $request->user()->perfil->{$seccion}();
    }

    private function validar(Request $request, string $seccion): array
    {
        return $request->validate(self::CAMPOS[$seccion] + [
            'perfil_id' => 'prohibited', 'user_id' => 'prohibited',
        ]);
    }

    public function index(Request $request, string $seccion)
    {
        return response()->json($this->registros($request, $seccion)->get());
    }

    public function store(Request $request, string $seccion)
    {
        $registros = $this->registros($request, $seccion);
        return response()->json($registros->create($this->validar($request, $seccion)), 201);
    }

    public function update(Request $request, string $seccion, int $id)
    {
        $registro = $this->registros($request, $seccion)->findOrFail($id);
        $registro->update($this->validar($request, $seccion));
        return response()->json($registro);
    }

    public function destroy(Request $request, string $seccion, int $id)
    {
        $this->registros($request, $seccion)->findOrFail($id)->delete();
        return response()->noContent();
    }
}
