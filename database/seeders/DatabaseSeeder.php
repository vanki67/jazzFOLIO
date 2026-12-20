<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Datos ficticios para probar la consulta y los permisos de cada perfil.
        $ejemplos = [
            1 => ['Integrante 1', 'Me interesa el diseño de bases de datos.', 'SQL', 'Bases de datos'],
            2 => ['Integrante 2', 'Me interesa crear interfaces web accesibles.', 'HTML', 'Programación web'],
        ];

        foreach ($ejemplos as $numero => [$nombre, $descripcion, $habilidad, $curso]) {
            $usuario = User::firstOrCreate(['email' => "integrante{$numero}@example.test"], [
                'name' => $nombre,
                'password' => "Demo-Equipo{$numero}-2026!",
            ]);
            $perfil = $usuario->perfil()->firstOrCreate([], [
                'nombre' => $nombre,
                'foto' => null,
                'descripcion' => $descripcion,
                'formacion' => 'Estudiante de Informática · Perfil de demostración',
            ]);
            $perfil->habilidades()->firstOrCreate(['nombre' => $habilidad], ['nivel' => 'Básico']);
            $perfil->cursos()->firstOrCreate(['nombre' => $curso], ['institucion' => 'Instituto de ejemplo']);
            $perfil->proyectos()->firstOrCreate(['nombre' => 'Portafolio web'], [
                'descripcion' => 'Ejemplo de currículum digital administrado mediante una API REST.',
            ]);
        }
    }
}
