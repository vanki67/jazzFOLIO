<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatiasSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $usuario = User::firstOrCreate(['email' => 'integrante3@example.test'], [
                'name' => 'Matías Mauricio Vallejos Valdivia',
                'password' => 'Demo-Equipo3-2026!',
            ]);

            $perfil = $usuario->perfil()->firstOrCreate([], [
                'nombre' => $usuario->name,
                'foto' => '/img/matias.jpg',
                'descripcion' => 'Ingresé en 2025 a Ingeniería Civil Informática en la Universidad de Playa Ancha. Estoy aprendiendo los fundamentos de la programación y el desarrollo web.',
                'formacion' => "Ingeniería Civil Informática · 2025 – actualidad\nUniversidad de Playa Ancha\n\nEnseñanza media · Egreso en 2024\nLimache College",
            ]);

            if ($perfil->wasRecentlyCreated) {
                foreach (['Programación', 'Desarrollo web', 'Bases de datos'] as $habilidad) {
                    $perfil->habilidades()->create(['nombre' => $habilidad, 'nivel' => 'Básico']);
                }
            }

            foreach (array_diff(DatabaseSeeder::CURSOS_ALEXIS, ['Estructura de Datos']) as $curso) {
                $perfil->cursos()->firstOrCreate(['nombre' => $curso], [
                    'institucion' => 'Universidad de Playa Ancha',
                ]);
            }
        });
    }
}
