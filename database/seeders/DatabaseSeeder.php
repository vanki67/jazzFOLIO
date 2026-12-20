<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Las credenciales son exclusivas de la demostración local.
        $integrantes = [
            ['Alexis Andres Castro Martinez', 'integrante1@example.test', 'Demo-Equipo1-2026!',
                'Curso el cuarto semestre en la Universidad de Playa Ancha. Me interesan las bases de datos porque reflejan mi forma de trabajar: me gusta organizar la información para que sea clara y fácil de consultar. Me gustaría formarme en un hospital y desarrollar herramientas que ayuden al personal de salud a registrar y visualizar mejor la información clínica.',
                "Ingeniería Civil Informática · 2025 – actualidad\nUniversidad de Playa Ancha · Cuarto semestre\n\nEnseñanza media · Egreso en 2024\nLiceo Eduardo de la Barra"],
            ['Mauricio Javier Jaure Sepúlveda', 'integrante2@example.test', 'Demo-Equipo2-2026!',
                'Curso el cuarto semestre de Ingeniería Civil Informática en la Universidad de Playa Ancha. Tengo conocimientos básicos de Python, C++, Java, JavaScript, HTML y PHP.',
                "Ingeniería Civil Informática · 2025 – actualidad\nUniversidad de Playa Ancha · Cuarto semestre\n\nEnseñanza media · Egreso en 2024\nLiceo Comercial Diego Portales"],
        ];

        foreach ($integrantes as [$nombre, $email, $password, $descripcion, $formacion]) {
            $usuario = User::firstOrCreate(['email' => $email], [
                'name' => $nombre,
                'password' => $password, // El modelo User aplica el hash.
            ]);

            $perfil = $usuario->perfil()->firstOrCreate([], [
                'nombre' => $nombre,
                'foto' => $email === 'integrante1@example.test' ? '/img/alexis.jpg' : '/img/mauricio.jpg',
                'descripcion' => $descripcion,
                'formacion' => $formacion,
            ]);

            if ($email === 'integrante1@example.test') {
                $habilidades = [
                    'Intermedio' => ['Python', 'SQL y bases de datos'],
                    'Básico' => ['HTML', 'CSS', 'JavaScript'],
                ];
                $cursos = [
                    'Programación Web',
                    'Análisis y Diseño de Software',
                    'Cálculo Multivariante',
                    'Electromagnetismo',
                    'Medio Ambiente y Sustentabilidad',
                    'Segunda Lengua (Nivel Intermedio 2)',
                    'Orientación a Objetos',
                    'Introducción a la Ingeniería',
                    'Cálculo Integral',
                    'Física General Mecánica',
                    'Segunda Lengua (Nivel Elemental)',
                    'Programación Avanzada',
                    'Programación Estructurada',
                    'Álgebra Lineal',
                    'Cálculo Diferencial',
                    'Taller de Cálculo Diferencial',
                    'Habilidades Comunicativas para la Expresión Oral y Escrita I',
                    'Segunda Lengua (Nivel Básico)',
                    'Programación Inicial',
                    'Tecnologías Web',
                    'Álgebra',
                    'Taller de Álgebra',
                    'Empleo de TIC para la Vida Académica',
                ];
            } else {
                $habilidades = [
                    'Básico' => ['Python', 'C++', 'Java', 'JavaScript', 'HTML', 'PHP'],
                ];
                $cursos = [
                    'Álgebra',
                    'Taller de Álgebra',
                    'Tecnologías Web',
                    'Álgebra Lineal',
                    'Taller de Cálculo Diferencial',
                    'Programación Estructurada',
                    'Física General Mecánica',
                    'Cálculo Integral',
                    'Orientación a Objetos',
                    'Introducción a la Ingeniería',
                    'Programación Inicial',
                    'Programación Avanzada',
                    'Empleo de TIC para la Vida Académica',
                    'Segunda Lengua (Nivel Elemental)',
                    'Habilidades Comunicativas (SEL 2120)',
                    'Segunda Lengua (Nivel Básico)',
                    'Habilidades Comunicativas (SEL 3120)',
                    'Segunda Lengua (Nivel Intermedio I)',
                ];
            }

            foreach ($habilidades as $nivel => $tecnologias) {
                foreach ($tecnologias as $tecnologia) {
                    $perfil->habilidades()->firstOrCreate(['nombre' => $tecnologia], ['nivel' => $nivel]);
                }
            }
            foreach ($cursos as $curso) {
                $perfil->cursos()->firstOrCreate(['nombre' => $curso], [
                    'institucion' => 'Universidad de Playa Ancha',
                ]);
            }
        }
    }
}
